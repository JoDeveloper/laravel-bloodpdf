<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Renderers;

use Closure;
use Generator;
use Illuminate\Contracts\Events\Dispatcher;
use InvalidArgumentException;
use JoDeveloper\LaravelPdf\Assets\InlineImages;
use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Css\NativeColors;
use JoDeveloper\LaravelPdf\Events\NativeImageWarning;
use JoDeveloper\LaravelPdf\NativeRuntime;
use JoDeveloper\LaravelPdf\Renderers\Prepared\NumericTemplate;
use JoDeveloper\LaravelPdf\Renderers\Table\TableRenderer;
use JoDeveloper\LaravelPdf\RenderException;
use JoDeveloper\LaravelPdf\RenderOptions;
use Symfony\Component\Process\Process;
use Throwable;

final class NativeRenderer
{
    private ?bool $bundled = null;

    /**
     * @param  list<array{family: string, path: string}>  $fonts
     * @param  (Closure(): ?NativeWorker)|null  $worker
     */
    public function __construct(
        private readonly ?string $binary = null,
        private readonly int $timeout = 60,
        private readonly array $fonts = [],
        private readonly ?Dispatcher $events = null,
        private readonly ?Closure $worker = null,
    ) {
        if ($binary === '') {
            throw new InvalidArgumentException('The BloodPDF binary path cannot be empty.');
        }
        if ($timeout < 1) {
            throw new InvalidArgumentException('The BloodPDF process timeout must be at least one second.');
        }

        $this->validateFonts($fonts);
    }

    public function render(string $html, RenderOptions $options): string
    {
        $options->validateDimensions();
        $options->validateMetadata();
        $this->validateFonts($options->fonts);
        InlineImages::check($html, $options->headerHtml, $options->footerHtml);

        $binary = $this->nativeBinary();

        return $binary === null
            ? $this->renderPhp($html, $options, 0, null)
            : $this->renderHtml($html, $options, $binary);
    }

    /**
     * @param  iterable<array-key, string>  $documents
     * @return Generator<array-key, string>
     */
    public function renderBatch(iterable $documents, RenderOptions $options, bool $prepare = false): Generator
    {
        $options->validateDimensions();
        $options->validateMetadata();
        $this->validateFonts($options->fonts);

        if ($this->nativeBinary() === null) {
            $offset = 0;
            $template = null;
            $prepare = $prepare && $this->directOptions($options)
                && $options->fonts === [] && $this->fonts === [];
            $render = fn (string $input): array => $this->phpOutput($input, $options);
            foreach ($documents as $key => $html) {
                if (! is_string($html)) {
                    throw new InvalidArgumentException('Each native batch document must be an HTML string.');
                }
                InlineImages::check($html, $options->headerHtml, $options->footerHtml);
                $pdf = $template?->tryRender($html, $render, $this->timeout);
                $warnings = [];
                if ($pdf === null) {
                    [$pdf, $warnings] = $render($html);
                }
                $pdf = $this->completeDocument($pdf, $warnings, $offset, $key);
                if ($prepare && $offset === 0 && $warnings === []) {
                    $template = NumericTemplate::fromFirst($html, $pdf);
                }
                $offset++;
                yield $key => $pdf;
                unset($pdf);
            }

            return;
        }

        $batch = $this->usesBundledBinary();
        $documentOffset = 0;
        foreach ($this->groups($documents) as $group) {
            if ($batch && count($group) > 1) {
                $output = $this->renderGroup($group, $options);
                if ($output !== null) {
                    $warnings = $this->imageWarnings($output->error());
                    foreach ($output->frames(count($group)) as $index => $pdf) {
                        $key = $group[$index][0];
                        yield $key => $this->completeDocument($pdf, $warnings[$index] ?? [], $documentOffset, $key);
                        $documentOffset++;
                    }

                    continue;
                }
                $batch = false;
            }

            foreach ($group as [$key, $html]) {
                InlineImages::check($html, $options->headerHtml, $options->footerHtml);
                yield $key => $this->renderHtml($html, $options, $this->batchBinary(), $documentOffset, $key, reuseWorker: false);
                $documentOffset++;
            }
        }
    }

    /**
     * @param  iterable<array-key, string>  $documents
     * @return Generator<int, list<array{array-key, string}>>
     */
    private function groups(iterable $documents): Generator
    {
        $pending = [];
        $bytes = 0;
        foreach ($documents as $key => $html) {
            if (! is_string($html)) {
                throw new InvalidArgumentException('Each native batch document must be an HTML string.');
            }
            if ($pending !== [] && $bytes + strlen($html) > NativeWorker::MAX_BYTES) {
                yield $pending;
                $pending = [];
                $bytes = 0;
            }
            $pending[] = [$key, $html];
            $bytes += strlen($html);
            if (count($pending) === NativeWorker::MAX_DOCUMENTS || $bytes >= NativeWorker::MAX_BYTES) {
                yield $pending;
                $pending = [];
                $bytes = 0;
            }
        }
        if ($pending !== []) {
            yield $pending;
        }
    }

    /** @param list<array{array-key, string}> $documents */
    private function renderGroup(array $documents, RenderOptions $options): ?NativeBatchOutput
    {
        [$arguments, $css, $input] = $this->command($options, $this->batchBinary());
        foreach ($documents as $index => [, $html]) {
            InlineImages::check($html, $options->headerHtml, $options->footerHtml);
            if ($css !== null) {
                $html = $this->injectCss($html, $css);
            }
            $this->selectLayout($arguments, $html, $index);
            $input .= pack('N', strlen($html)).$html;
        }

        $output = new NativeBatchOutput(count($documents));
        $process = $this->run([...$arguments, '--batch', '1'], $input, $output);
        // Older bundled workers only accept one HTML document per process.
        if ($process->getExitCode() === 2 && $output->error() === 'unsupported render option --batch') {
            return null;
        }
        $this->checkExit($process, $output->error());

        return $output;
    }

    private function nativeBinary(): ?string
    {
        return NativeRuntime::allowsProcesses() ? $this->resolveBinary() : null;
    }

    private function renderPhp(string $html, RenderOptions $options, int $index, int|string|null $key): string
    {
        [$pdf, $warnings] = $this->phpOutput($html, $options);

        return $this->completeDocument($pdf, $warnings, $index, $key);
    }

    /** Options that the direct PHP table renderer and numeric templates support. */
    private function directOptions(RenderOptions $options): bool
    {
        return ! $options->tagged && $options->headerHtml === null && $options->footerHtml === null
            && $options->pdfStandard === null && $options->lang === null && $options->title === null
            && $options->author === null && $options->creationDate === null && $options->attachments === [];
    }

    /** @return array{string, list<string>} */
    private function phpOutput(string $html, RenderOptions $options): array
    {
        $paper = $this->pageSize($options);
        $margin = $this->marginArgument($options);
        if (PHP_INT_SIZE >= 8 && ($paper === null || $paper === 'A4') && ! $options->landscape
            && $options->preferCssPageSize !== false && ! $options->precisePaperSize && $options->scale === null
            && $this->directOptions($options)
            && $this->fonts === [] && $options->fonts === [] && str_contains($html, '<table>')) {
            $pdf = TableRenderer::render($html, hrtime(true) + $this->timeout * 1_000_000_000);
            if ($pdf !== null) {
                return [$pdf, []];
            }
        }

        return NativeRuntime::renderPdf(
            $html, $options, $paper, $margin,
            [...$this->fonts, ...$options->fonts], $this->timeout,
        );
    }

    private function renderHtml(
        string $html,
        RenderOptions $options,
        string $binary,
        int $documentIndex = 0,
        int|string|null $documentKey = null,
        bool $reuseWorker = true,
    ): string {
        if (! $this->usesBundledBinary()) {
            $html = NativeColors::convert($html);
        }
        [$arguments, $css, $prefix] = $this->command($options, $binary);
        if ($css !== null) {
            $html = $this->injectCss($html, $css);
        }
        if ($this->usesBundledBinary()) {
            $reuse = $reuseWorker && $this->worker !== null;
            $this->selectLayout($arguments, $html, 0, $reuse);
            if ($reuse && NativeWorker::supports($arguments, $html, $prefix)) {
                $response = ($this->worker)()?->render($arguments, $html, $this->timeout, $prefix);
                if ($response !== null) {
                    [$pdf, $stderr, $index] = $response;

                    return $this->completeDocument($pdf, $this->imageWarnings($stderr)[$index] ?? [], $documentIndex, $documentKey);
                }
            }
        }
        $pdf = '';
        $stderr = '';
        $collect = static function (string $type, string $data) use (&$pdf, &$stderr): void {
            if ($type === Process::ERR) {
                $remaining = RenderLimits::MAX_DIAGNOSTIC_BYTES - strlen($stderr);
                if ($remaining > 0) {
                    $stderr .= substr($data, 0, $remaining);
                }

                return;
            }
            if (strlen($data) > RenderLimits::MAX_PDF_BYTES - strlen($pdf)) {
                throw new RenderException('BloodPDF exceeded the allowed PDF output of 16 MiB.');
            }
            $pdf .= $data;
        };
        $process = $this->run($arguments, $prefix === '' ? $html : $prefix.$html, $collect);
        $this->checkExit($process, $stderr);

        $warnings = $this->imageWarnings($stderr);

        return $this->completeDocument($pdf, $warnings[0] ?? [], $documentIndex, $documentKey);
    }

    /**
     * Match BloodPDF's whole-document preflight before the worker streams table rows.
     * An inline footnote or a reference may occur after the first chunk.
     *
     * @param  list<string>  $arguments
     */
    private function selectLayout(array &$arguments, string $html, int $index, bool $allDocuments = false): void
    {
        // Independent literal patterns let PCRE skip long stretches of table
        // markup. Confirm potential hits (and any PCRE errors) with the same
        // ASCII comparison used for layout selection on earlier versions.
        foreach (['footnote', 'running(', 'target-counter', 'target-text'] as $keyword) {
            if (preg_match('~'.preg_quote($keyword, '~').'~i', $html) !== 0 && stripos($html, $keyword) !== false) {
                if ($allDocuments) {
                    // A reused worker needs every frame index marked; its parser
                    // resets the requirement after each document.
                    for ($frame = 0; $frame < NativeWorker::MAX_DOCUMENTS; $frame++) {
                        $arguments[] = '--full-layout';
                        $arguments[] = (string) $frame;
                    }
                } else {
                    $arguments[] = '--full-layout';
                    $arguments[] = (string) $index;
                }

                return;
            }
        }
    }

    /** @return array<int, list<string>> */
    private function imageWarnings(string $stderr): array
    {
        if ($stderr === '' || $this->events === null) {
            return [];
        }

        $warnings = [];
        foreach (explode("\n", $stderr) as $line) {
            if (preg_match('/^bloodpdf: warning: ([0-9]+) (image-unresolved|background-unresolved|image-decode)\r?$/D', $line, $match)) {
                $warnings[(int) $match[1]][] = $match[2];
            }
        }

        return $warnings;
    }

    /** @return array{list<string>, ?string, string} */
    private function command(RenderOptions $options, string $binary): array
    {
        $arguments = [$binary, '--stdin', '--output', '-'];
        $css = null;
        $size = $this->pageSize($options);
        if ($size !== null) {
            if ($options->paperSize !== null && ! $this->usesBundledBinary()
                && $options->preferCssPageSize !== false && ! $options->precisePaperSize) {
                $css = '@page{size:'.str_replace(',', ' ', $size).'}';
            } else {
                $arguments[] = '--page-size';
                $arguments[] = $size;
            }
        }

        if ($options->tagged) {
            $arguments[] = '--tagged';
        }

        foreach ([
            'pdfStandard' => '--pdf-standard',
            'lang' => '--lang',
            'title' => '--title',
            'author' => '--author',
            'creationDate' => '--creation-date',
        ] as $option => $flag) {
            if ($options->{$option} !== null) {
                $arguments[] = $flag;
                $arguments[] = $options->{$option};
            }
        }

        if ($options->scale !== null) {
            $arguments[] = '--scale';
            $arguments[] = $this->formatNumber($options->scale);
        }

        if ($options->preferCssPageSize === false) {
            $arguments[] = '--no-prefer-css-page-size';
        }

        if ($options->precisePaperSize) {
            $arguments[] = '--exact-page-size';
        }

        if ($options->landscape && $options->paperSize === null) {
            $arguments[] = '--landscape';
        }

        $margin = $this->marginArgument($options);
        if ($margin !== null) {
            $arguments[] = '--margin';
            $arguments[] = $margin;
        }

        $fonts = [...$this->fonts, ...$options->fonts];
        foreach ($fonts as $font) {
            $arguments[] = '--font';
            $arguments[] = $font['family'].'='.$font['path'];
        }

        // Send templates and attachments once per process. Keep private HTML out of command lines.
        $prefix = '';
        if ($options->headerHtml !== null || $options->footerHtml !== null) {
            $arguments[] = '--templates';
            $arguments[] = '1';
            foreach ([$options->headerHtml ?? '', $options->footerHtml ?? ''] as $template) {
                if (strlen($template) > 0xFFFFFFFF) {
                    throw new InvalidArgumentException('Native headers and footers must each be smaller than 4 GiB.');
                }
                $prefix .= pack('N', strlen($template)).$template;
            }
        }

        if ($options->attachments !== []) {
            $arguments[] = '--attachments';
            $arguments[] = (string) count($options->attachments);
            foreach ($options->attachments as $attachment) {
                foreach ([$attachment['name'], $attachment['mime'], $attachment['relationship'], $attachment['description']] as $field) {
                    if (strlen($field) > 0xFFFFFFFF) {
                        throw new InvalidArgumentException('Attachment fields must be smaller than 4 GiB.');
                    }
                    $prefix .= pack('N', strlen($field)).$field;
                }
                if (strlen($attachment['bytes']) > 0xFFFFFFFF) {
                    throw new InvalidArgumentException('Attachments must be smaller than 4 GiB.');
                }
                $prefix .= pack('N', strlen($attachment['bytes'])).$attachment['bytes'];
            }
        }

        return [$arguments, $css, $prefix];
    }

    /**
     * @param  list<string>  $arguments
     */
    private function run(array $arguments, string $input, callable $collect): Process
    {
        try {
            $process = new Process($arguments);
            $process->setInput($input);
            $process->setTimeout($this->timeout);
            $process->disableOutput();
            $process->run(static function (string $type, string $data) use (&$collect): void {
                if ($collect !== null) {
                    $collect($type, $data);
                }
            });
        } catch (Throwable $exception) {
            // stop() can drain pending data. Avoid re-entering a collector
            // that already rejected a frame or appending to an oversized PDF.
            $collect = null;
            if (isset($process) && $process->isStarted()) {
                $process->stop(0);
            }
            if ($exception instanceof RenderException) {
                throw $exception;
            }
            throw new RenderException('Unable to start the BloodPDF process: '.$exception->getMessage(), 0, $exception);
        }

        return $process;
    }

    private function checkExit(Process $process, string $error): void
    {
        if (! $process->isSuccessful()) {
            $details = trim($error);
            if ($details === 'unsupported render option --templates') {
                throw new RenderException('Native headers and footers require the bundled renderer from Laravel BloodPDF 1.8 or later. Check BLOODPDF_BINARY.');
            }
            if ($details === '') {
                $details = 'process exited with code '.($process->getExitCode() ?? 'unknown');
            }

            throw new RenderException('BloodPDF rendering failed: '.$details);
        }
    }

    /** @param list<string> $warnings */
    private function completeDocument(string $pdf, array $warnings, int $documentIndex, int|string|null $documentKey): string
    {
        if (strlen($pdf) > RenderLimits::MAX_PDF_BYTES
            || ! str_starts_with($pdf, '%PDF-') || ! str_contains($pdf, '%%EOF')) {
            throw new RenderException('BloodPDF returned an invalid or incomplete PDF document.');
        }

        foreach ($warnings as $reason) {
            $this->events?->dispatch(new NativeImageWarning($documentIndex, $reason, $documentKey));
        }

        return $pdf;
    }

    private function usesBundledBinary(): bool
    {
        if ($this->bundled !== null) {
            return $this->bundled;
        }
        // Published config files from 1.0 and 1.1 default to the bare command name.
        if ($this->binary === null || $this->binary === 'bloodpdf') {
            return $this->bundled = true;
        }
        $bundled = BundledBinaries::bloodpdf();
        $path = realpath($this->binary);

        return $this->bundled = $bundled !== null && $path !== false && $path === realpath($bundled);
    }

    private function resolveBinary(): ?string
    {
        if (! $this->usesBundledBinary()) {
            // Let the process report an invalid explicit command instead of silently falling back.
            return $this->binary;
        }

        $binary = BundledBinaries::bloodpdf();

        return $binary !== null && is_executable($binary) ? $binary : null;
    }

    private function batchBinary(): string
    {
        // A lazy input can yield control between groups. Recheck the file without switching runtimes.
        return $this->resolveBinary() ?? throw new RenderException('The bundled BloodPDF renderer is missing or not executable for this platform. Reinstall the package or set BLOODPDF_BINARY to a compatible executable.');
    }

    private function pageSize(RenderOptions $options): ?string
    {
        if ($options->paperSize !== null) {
            ['width' => $width, 'height' => $height, 'unit' => $unit] = $options->paperSize;
            if (min($width, $height) < RenderOptions::UNITS_PER_INCH[$unit]) {
                throw new InvalidArgumentException('Paper dimensions must be at least 72 PDF points in each direction.');
            }
            if ($options->landscape) {
                [$width, $height] = [$height, $width];
            }

            return $this->formatNumber($width).$unit.','.$this->formatNumber($height).$unit;
        }

        if ($options->format !== null) {
            $format = strtoupper(trim($options->format));
            $supported = ['A4', 'LETTER', 'LEGAL', 'A3', 'A5', 'TABLOID', 'LEDGER', 'A0', 'A1', 'A2', 'A6'];
            if (! in_array($format, $supported, true)) {
                throw new InvalidArgumentException('Unsupported BloodPDF page format: '.$options->format);
            }

            return $format;
        }

        return null;
    }

    private function marginArgument(RenderOptions $options): ?string
    {
        if ($options->margins === null) {
            return null;
        }

        $unit = $options->margins['unit'];
        $values = [];
        foreach (['top', 'right', 'bottom', 'left'] as $side) {
            $values[] = $this->formatNumber($options->margins[$side]).$unit;
        }

        return implode(',', $values);
    }

    private function injectCss(string $html, string $css): string
    {
        $style = '<style>'.$css.'</style>';
        if (preg_match('/<\/head\s*>/i', $html, $match, PREG_OFFSET_CAPTURE) === 1) {
            $start = $match[0][1];

            return substr($html, 0, $start).$style.substr($html, $start);
        }
        if (preg_match('/<head\b[^>]*>/i', $html, $match, PREG_OFFSET_CAPTURE) === 1) {
            $end = $match[0][1] + strlen($match[0][0]);

            return substr($html, 0, $end).$style.substr($html, $end);
        }

        // A second body would discard the original element's classes and inline styles.
        if (preg_match('/<body(?:\s|>)/i', $html, $match, PREG_OFFSET_CAPTURE) === 1) {
            $start = $match[0][1];

            return substr($html, 0, $start).$style.substr($html, $start);
        }

        return '<!doctype html><html><head>'.$style.'</head><body>'.$html.'</body></html>';
    }

    /**
     * @param  list<array{family: string, path: string}>  $fonts
     */
    private function validateFonts(array $fonts): void
    {
        foreach ($fonts as $font) {
            if (! is_array($font) || ! isset($font['family'], $font['path']) ||
                ! is_string($font['family']) || trim($font['family']) === '' ||
                ! is_string($font['path']) || trim($font['path']) === '') {
                throw new InvalidArgumentException('Each BloodPDF font must provide a non-empty family and path.');
            }
        }
    }

    private function formatNumber(float $number): string
    {
        return rtrim(rtrim(sprintf('%.8F', $number), '0'), '.');
    }
}
