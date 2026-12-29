<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Renderers;

use JoDeveloper\LaravelPdf\RenderException;
use JoDeveloper\LaravelPdf\RenderOptions;
use Spatie\Browsershot\Browsershot;
use Throwable;

final class BrowserRenderer
{
    private readonly int $timeout;

    /**
     * @param  array{chrome_path?: string, node_binary?: string, node_modules_path?: string, timeout?: int}  $config
     */
    public function __construct(private readonly array $config = [])
    {
        $timeout = $config['timeout'] ?? 60;

        if (! is_int($timeout) || $timeout < 1) {
            throw new RenderException('Browser timeout must be a positive number of seconds.');
        }

        foreach (['chrome_path', 'node_binary', 'node_modules_path'] as $key) {
            if (isset($config[$key]) && ! is_string($config[$key])) {
                throw new RenderException('Browser configuration paths must be strings.');
            }
        }

        $this->timeout = $timeout;
    }

    public function render(string $source, bool $isUrl, RenderOptions $options): string
    {
        try {
            $browser = $this->newBrowser($source, $isUrl, $options);
            $this->applyPdfOptions($browser, $options);

            $pdf = $browser->pdf();
        } catch (Throwable $exception) {
            throw new RenderException($this->failureMessage('PDF rendering', $exception));
        }

        if (! str_starts_with($pdf, '%PDF-') || ! str_contains($pdf, '%%EOF')) {
            throw new RenderException('Chromium returned an incomplete PDF.');
        }

        return $pdf;
    }

    public function screenshot(string $source, bool $isUrl, RenderOptions $options): string
    {
        try {
            $browser = $this->newBrowser($source, $isUrl, $options);
            $browser->deviceScaleFactor(1)
                ->setScreenshotType('png');

            if ($options->fullPage) {
                $browser->fullPage();
            }

            return $browser->screenshot();
        } catch (Throwable $exception) {
            throw new RenderException($this->failureMessage('screenshot rendering', $exception));
        }
    }

    private function newBrowser(string $source, bool $isUrl, RenderOptions $options): Browsershot
    {
        if ($options->width < 1 || $options->height < 1) {
            throw new RenderException('Browser viewport dimensions must be positive.');
        }

        $browser = $isUrl ? Browsershot::url($source) : Browsershot::html($source);
        $browser->windowSize($options->width, $options->height)
            ->timeout($this->timeout)
            ->emulateMedia('screen')
            ->showBackground()
            ->addChromiumArguments(['force-color-profile' => 'srgb']);

        if ($isUrl) {
            $browser->preventUnsuccessfulResponse();
        }

        if (isset($this->config['chrome_path']) && $this->config['chrome_path'] !== '') {
            $browser->setChromePath($this->config['chrome_path']);
        }

        if (isset($this->config['node_binary']) && $this->config['node_binary'] !== '') {
            $browser->setNodeBinary($this->config['node_binary']);
        }

        if (isset($this->config['node_modules_path']) && $this->config['node_modules_path'] !== '') {
            $browser->setNodeModulePath($this->config['node_modules_path']);
        }

        $ready = 'document.fonts.status === "loaded"';

        if ($options->waitForReady !== null && trim($options->waitForReady) !== '') {
            $ready .= ' && ('.$options->waitForReady.')';
        }

        $browser->waitForFunction($ready, null, max(1, $options->waitTimeout));

        return $browser;
    }

    private function failureMessage(string $operation, Throwable $exception): string
    {
        // Browser exception messages can include submitted HTML, URL credentials,
        // or request details. The class name keeps a useful diagnostic without them.
        $exceptionClass = (new \ReflectionClass($exception))->getShortName();

        return "Browser {$operation} failed ({$exceptionClass}). Check the browser configuration and input page.";
    }

    private function applyPdfOptions(Browsershot $browser, RenderOptions $options): void
    {
        if ($options->headerHtml !== null || $options->footerHtml !== null) {
            $browser->showBrowserHeaderAndFooter();

            if ($options->headerHtml !== null) {
                $browser->headerHtml($options->headerHtml);
            } else {
                $browser->hideHeader();
            }

            if ($options->footerHtml !== null) {
                $browser->footerHtml($options->footerHtml);
            } else {
                $browser->hideFooter();
            }
        }

        if ($options->margins !== null) {
            $browser->margins(...$options->margins);
        }

        if ($options->paperSize !== null) {
            $browser->paperSize(...$options->paperSize);
        } else {
            $browser->format($options->format ?? 'A4');
        }

        if ($options->landscape) {
            $browser->landscape();
        }

        if ($options->scale !== null) {
            $browser->scale($options->scale);
        }

        if ($options->pageRanges !== null) {
            $browser->pages($options->pageRanges);
        }

        if ($options->tagged) {
            $browser->taggedPdf();
        }

        if ($options->documentOutline) {
            $browser->setOption('outline', true);
        }
    }
}
