<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Renderers;

use HeadlessChromium\Browser\BrowserProcess;
use HeadlessChromium\Communication\Message;
use HeadlessChromium\Communication\Response;
use HeadlessChromium\Page;
use JoDeveloper\LaravelPdf\Browser\BrowserRuntime;
use JoDeveloper\LaravelPdf\Browser\ChromiumPdf;
use JoDeveloper\LaravelPdf\RenderException;
use JoDeveloper\LaravelPdf\RenderOptions;
use RuntimeException;
use Throwable;

final class BrowserRenderer
{
    private const MAX_TRAILING_SPACE_PX = 24;

    private readonly int $timeout;

    /** @param array{chrome_path?: ?string, timeout?: int, cache_path?: ?string, auto_download?: bool, download_timeout?: int} $config */
    public function __construct(
        private readonly array $config = [],
        private readonly ?BrowserRuntime $runtime = null,
    ) {
        $timeout = $config['timeout'] ?? 60;
        if (! is_int($timeout) || $timeout < 1) {
            throw new RenderException('Browser timeout must be a positive number of seconds.');
        }

        if (isset($config['chrome_path']) && ! is_string($config['chrome_path'])) {
            throw new RenderException('Browser configuration paths must be strings.');
        }

        $this->timeout = $timeout;
    }

    public function render(string $source, bool $isUrl, RenderOptions $options): string
    {
        $pdf = $this->capture($source, $isUrl, $options, false);
        if (! str_starts_with($pdf, '%PDF-') || ! str_contains($pdf, '%%EOF')) {
            throw new RenderException('Chromium returned an incomplete PDF.');
        }

        return $pdf;
    }

    public function screenshot(string $source, bool $isUrl, RenderOptions $options): string
    {
        $png = $this->capture($source, $isUrl, $options, true);
        if (! str_starts_with($png, "\x89PNG\r\n\x1a\n")) {
            throw new RenderException('Chromium returned an invalid screenshot.');
        }

        return $png;
    }

    private function capture(string $source, bool $isUrl, RenderOptions $options, bool $screenshot): string
    {
        try {
            if ($isUrl) {
                RenderOptions::validateUrl($source);
            }
            if ($options->width < 1 || $options->height < 1) {
                throw new RuntimeException('Browser viewport dimensions must be positive.');
            }

            $command = $screenshot
                ? new Message('Page.captureScreenshot', ['format' => 'png', 'captureBeyondViewport' => $options->fullPage])
                : new Message('Page.printToPDF', $this->printOptions($options));

            // A first-use download has its own timeout, separate from page rendering.
            $runtime = $this->runtime ?? new BrowserRuntime(
                $this->config['cache_path'] ?? null,
                downloadTimeout: $this->config['download_timeout'] ?? 180,
            );
            $binary = $runtime->resolve($this->config['chrome_path'] ?? null, $this->config['auto_download'] ?? true);

            return $this->capturePage($source, $isUrl, $options, $command, $binary);
        } catch (RenderException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            // Driver messages and previous exceptions may include submitted HTML or private URLs.
            $operation = $screenshot ? 'screenshot' : 'PDF';
            $type = (new \ReflectionClass($exception))->getShortName();

            throw new RenderException("Browser {$operation} rendering failed ({$type}). Check BLOODPDF_CHROME_PATH and the input page.");
        }
    }

    private function capturePage(string $source, bool $isUrl, RenderOptions $options, Message $command, string $binary): string
    {
        $deadline = hrtime(true) + $this->timeout * 1_000_000_000;

        // Own the process lifetime so queue workers do not retain one shutdown handler per render.
        $process = new BrowserProcess;
        try {
            $process->start($binary, [
                'windowSize' => [$options->width, $options->height],
                'customFlags' => ['--force-color-profile=srgb', '--force-device-scale-factor=1'],
                'excludedSwitches' => ['--disable-gpu', '--font-render-hinting=none'],
                'startupTimeout' => $this->timeout,
                'sendSyncDefaultTimeout' => $this->timeout * 1000,
            ]);
            $page = $process->getBrowser()->createPage();
            $this->send($page, new Message('Emulation.setEmulatedMedia', ['media' => 'screen']), $deadline);

            if ($isUrl) {
                $this->navigate($page, $source, $deadline);
            } else {
                // Avoid the browser theme on about:blank. Keep the actual HTML out of the URL.
                $page->navigate('data:text/html;charset=utf-8,')->waitForNavigation(Page::LOAD, $this->remaining($deadline));
                $page->setHtml($source, $this->remaining($deadline));
            }

            $this->waitUntilReady($page, $options, $deadline);
            $bytes = $this->captureBytes($page, $command, $deadline);
            if ($command->getMethod() !== 'Page.printToPDF' || $options->paperSize === null
                || $options->pageRanges !== null || $options->headerHtml !== null || $options->footerHtml !== null) {
                return $bytes;
            }

            $keep = (new ChromiumPdf($bytes))->pagesBeforeBlankTail();
            if ($keep === null || ! $this->hasSmallOverflow($page, $command, $keep, $deadline)) {
                return $bytes;
            }

            // Let Chromium rebuild the tagged PDF at the original size without the empty sheet.
            $print = new Message('Page.printToPDF', ['pageRanges' => "1-$keep"] + $command->getParams());

            return $this->captureBytes($page, $print, $deadline);
        } finally {
            $process->kill();
        }
    }

    private function captureBytes(Page $page, Message $command, int $deadline): string
    {
        $data = $this->send($page, $command, $deadline)->getResultData('data');
        if (! is_string($data) || ($bytes = base64_decode($data, true)) === false) {
            throw new RuntimeException('Invalid Chromium response.');
        }

        return $bytes;
    }

    private function hasSmallOverflow(Page $page, Message $command, int $pages, int $deadline): bool
    {
        $params = $command->getParams();
        $height = $params['landscape'] ? $params['paperWidth'] : $params['paperHeight'];
        $printable = ($height - $params['marginTop'] - $params['marginBottom']) * 96 / $params['scale'];
        $bottom = $page->evaluate(<<<'JS'
            (() => {
                if (!document.body || window.onbeforeprint || window.onafterprint) return null;
                const forced = new Set(['page', 'always', 'left', 'right', 'recto', 'verso']);
                for (const element of document.body.getElementsByTagName('*')) {
                    const style = getComputedStyle(element);
                    if (forced.has(style.breakBefore) || forced.has(style.breakAfter)) return null;
                }
                const box = document.body.getBoundingClientRect();
                return Math.max(box.bottom, box.top + document.body.scrollHeight) + window.scrollY;
            })()
            JS)->getReturnValue($this->remaining($deadline));

        // Limit the correction to small layout spills, leaving full blank sheets alone.
        $overflow = is_numeric($bottom) ? $bottom - $pages * $printable : 0;

        return $overflow > 0 && $overflow <= self::MAX_TRAILING_SPACE_PX;
    }

    private function send(Page $page, Message $message, int $deadline): Response
    {
        $result = $page->getSession()->sendMessageSync($message, $this->remaining($deadline));
        if (! $result->isSuccessful()) {
            throw new RuntimeException('Chromium rejected the command.');
        }

        return $result;
    }

    private function navigate(Page $page, string $url, int $deadline): void
    {
        $frame = $page->getFrameManager()->getMainFrame()->getFrameId();
        $status = null;
        $page->getSession()->on('method:Network.responseReceived', static function (array $event) use ($frame, &$status): void {
            if (($event['type'] ?? '') === 'Document' && ($event['frameId'] ?? '') === $frame) {
                $status = $event['response']['status'] ?? null;
            }
        });

        $page->navigate($url)->waitForNavigation(Page::LOAD, $this->remaining($deadline));
        if ($status === null || $status < 200 || $status >= 300) {
            throw new RuntimeException('Unsuccessful HTTP response.');
        }
    }

    private function waitUntilReady(Page $page, RenderOptions $options, int $deadline): void
    {
        $ready = $options->waitForReady ?? 'true';
        $script = <<<JS
            (async () => {
                while (!await ($ready)) {
                    await new Promise(resolve => requestAnimationFrame(resolve));
                }
                await document.fonts.ready;
                return true;
            })()
            JS;

        $timeout = min($this->remaining($deadline), max(1, $options->waitTimeout));
        if ($page->evaluate($script)->getReturnValue($timeout) !== true) {
            throw new RuntimeException('The page was not ready.');
        }
    }

    private function remaining(int $deadline): int
    {
        $milliseconds = intdiv($deadline - hrtime(true), 1_000_000);
        if ($milliseconds < 1) {
            throw new RuntimeException('Browser timeout exceeded.');
        }

        return $milliseconds;
    }

    /** @return array<string, bool|float|string> */
    private function printOptions(RenderOptions $options): array
    {
        $options->validateDimensions();
        $unitsPerInch = ['px' => 96, 'mm' => 25.4, 'cm' => 2.54, 'in' => 1];
        if ($paper = $options->paperSize) {
            $width = $paper['width'] / $unitsPerInch[$paper['unit']];
            $height = $paper['height'] / $unitsPerInch[$paper['unit']];
        } else {
            [$width, $height] = match (strtolower(trim($options->format ?? 'A4'))) {
                'letter' => [8.5, 11],
                'legal' => [8.5, 14],
                'tabloid' => [11, 17],
                'ledger' => [17, 11],
                'a0' => [841 / 25.4, 1189 / 25.4],
                'a1' => [594 / 25.4, 841 / 25.4],
                'a2' => [420 / 25.4, 594 / 25.4],
                'a3' => [297 / 25.4, 420 / 25.4],
                'a4' => [210 / 25.4, 297 / 25.4],
                'a5' => [148 / 25.4, 210 / 25.4],
                'a6' => [105 / 25.4, 148 / 25.4],
                default => throw new RenderException('Unsupported browser paper format.'),
            };
        }

        $margins = $options->margins;
        $unit = $unitsPerInch[$margins['unit'] ?? 'in'];

        return [
            'printBackground' => true,
            'paperWidth' => $width,
            'paperHeight' => $height,
            'preferCSSPageSize' => $options->preferCssPageSize ?? false,
            'landscape' => $options->landscape,
            'scale' => $options->scale ?? 1,
            'pageRanges' => $options->pageRanges ?? '',
            'marginTop' => ($margins['top'] ?? 0) / $unit,
            'marginRight' => ($margins['right'] ?? 0) / $unit,
            'marginBottom' => ($margins['bottom'] ?? 0) / $unit,
            'marginLeft' => ($margins['left'] ?? 0) / $unit,
            'displayHeaderFooter' => $options->headerHtml !== null || $options->footerHtml !== null,
            'headerTemplate' => $options->headerHtml ?? '<span></span>',
            'footerTemplate' => $options->footerHtml ?? '<span></span>',
            // Preserve the previous browser driver's tagged output by default.
            'generateTaggedPDF' => true,
            'generateDocumentOutline' => $options->documentOutline,
        ];
    }
}
