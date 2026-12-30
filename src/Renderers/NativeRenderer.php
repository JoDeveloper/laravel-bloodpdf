<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Renderers;

use Generator;
use Illuminate\Contracts\Events\Dispatcher;
use InvalidArgumentException;
use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Css\NativeColors;
use JoDeveloper\LaravelPdf\Events\NativeImageWarning;
use JoDeveloper\LaravelPdf\RenderException;
use JoDeveloper\LaravelPdf\RenderOptions;
use Symfony\Component\Process\Process;
use Throwable;

final class NativeRenderer
{
    private const BATCH_DOCUMENTS = 32;

    private const BATCH_BYTES = 2_097_152;

    /**
     * @param  list<array{family: string, path: string}>  $fonts
     */
    public function __construct(
        private readonly ?string $binary = null,
        private readonly int $timeout = 60,
        private readonly array $fonts = [],
        private readonly ?Dispatcher $events = null,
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
        $this->validateFonts($options->fonts);

        return $this->renderHtml($html, $options);
    }

    /**
     * @param  iterable<array-key, string>  $documents
     * @return Generator<array-key, string>
     */
    public function renderBatch(iterable $documents, RenderOptions $options): Generator
    {
        $options->validateDimensions();
        $this->validateFonts($options->fonts);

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
                yield $key => $this->renderHtml($html, $options, $documentOffset, $key);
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
            if ($pending !== [] && $bytes + strlen($html) > self::BATCH_BYTES) {
                yield $pending;
                $pending = [];
                $bytes = 0;
            }
            $pending[] = [$key, $html];
            $bytes += strlen($html);
            if (count($pending) === self::BATCH_DOCUMENTS || $bytes >= self::BATCH_BYTES) {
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
        [$arguments, $css, $input] = $this->command($options, true);
        foreach ($documents as [, $html]) {
            if ($css !== null) {
                $html = $this->injectCss($html, $css);
            }
            $input .= pack('N', strlen($html)).$html;
        }

        $output = new NativeBatchOutput;
        $process = $this->run([...$arguments, '--batch', '1'], $input, $output);
        // Older bundled workers only accept one HTML document per process.
        if ($process->getExitCode() === 2 && $output->error() === 'unsupported render option --batch') {
            return null;
        }
        $this->checkExit($process, $output->error());

        return $output;
    }

    private function renderHtml(
        string $html,
        RenderOptions $options,
        int $documentIndex = 0,
        int|string|null $documentKey = null,
        bool $screenshot = false,
    ): string {
        if (! $screenshot && ! $this->usesBundledBinary()) {
            $html = NativeColors::convert($html);
        }
        [$arguments, $css, $prefix] = $this->command($options, ! $screenshot);
        if ($screenshot && $this->usesBundledBinary()) {
            $arguments[] = '--exact-page-size';
        }
        if ($css !== null) {
            $html = $this->injectCss($html, $css);
        }
        $process = $this->run($arguments, $prefix === '' ? $html : $prefix.$html);
        $this->checkExit($process);

        $warnings = $screenshot ? [] : $this->imageWarnings($process->getErrorOutput());

        return $this->completeDocument($process->getOutput(), $warnings[0] ?? [], $documentIndex, $documentKey);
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
    private function command(RenderOptions $options, bool $includeConfiguredFonts): array
    {
        $arguments = [$this->resolveBinary(), '--stdin', '--output', '-'];
        $css = $this->pageSizeCss($options, $arguments);

        if ($options->preferCssPageSize === false) {
            $arguments[] = '--no-prefer-css-page-size';
        }

        if ($options->landscape && $options->paperSize === null) {
            $arguments[] = '--landscape';
        }

        $margin = $this->marginArgument($options);
        if ($margin !== null) {
            $arguments[] = '--margin';
            $arguments[] = $margin;
        }

        $fonts = [...($includeConfiguredFonts ? $this->fonts : []), ...$options->fonts];
        foreach ($fonts as $font) {
            $arguments[] = '--font';
            $arguments[] = $font['family'].'='.$font['path'];
        }

        // Send templates once per process. Keep private HTML out of command lines.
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

        return [$arguments, $css, $prefix];
    }

    public function renderScreenshot(string $png): string
    {
        [$width, $height] = $this->pngDimensions($png);
        if ($width < 96 || $height < 96) {
            throw new InvalidArgumentException('BloodPDF screenshot dimensions must be at least 96 pixels in each direction.');
        }
        $dataUri = 'data:image/png;base64,'.base64_encode($png);
        $html = '<!doctype html><html><head><meta charset="utf-8"><style>'
            .'@page{size:'.$width.'px '.$height.'px;margin:0}'
            .'html,body{width:'.$width.'px;height:'.$height.'px;margin:0;padding:0;line-height:0;overflow:hidden}'
            .'img{display:block;width:'.$width.'px;height:'.$height.'px;margin:0;padding:0}'
            .'</style></head><body><img width="'.$width.'" height="'.$height.'" src="'.$dataUri.'"></body></html>';

        $options = new RenderOptions;
        $options->margins = ['top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px'];
        $pdf = $this->renderHtml($html, $options, screenshot: true);

        if (! str_contains($pdf, '/Subtype /Image')) {
            throw new RenderException('BloodPDF completed screenshot rendering without embedding a PNG image.');
        }

        $pageCount = preg_match_all('~/Type\s*/Page\b~', $pdf);
        if ($pageCount !== 1) {
            throw new RenderException('BloodPDF screenshot rendering must produce exactly one PDF page.');
        }

        return $pdf;
    }

    /**
     * @param  list<string>  $arguments
     */
    private function run(array $arguments, string $input, ?NativeBatchOutput $batch = null): Process
    {
        try {
            $process = new Process($arguments);
            $process->setInput($input);
            $process->setTimeout($this->timeout);
            if ($batch !== null) {
                $process->disableOutput();
            }
            $process->run($batch);
        } catch (RenderException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            throw new RenderException('Unable to start the BloodPDF process: '.$exception->getMessage(), 0, $exception);
        }

        return $process;
    }

    private function checkExit(Process $process, ?string $error = null): void
    {
        if (! $process->isSuccessful()) {
            $details = $error ?? trim($process->getErrorOutput());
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
        if (! str_starts_with($pdf, '%PDF-') || ! str_contains($pdf, '%%EOF')) {
            throw new RenderException('BloodPDF returned an invalid or incomplete PDF document.');
        }

        foreach ($warnings as $reason) {
            $this->events?->dispatch(new NativeImageWarning($documentIndex, $reason, $documentKey));
        }

        return $pdf;
    }

    private function usesBundledBinary(): bool
    {
        // Published config files from 1.0 and 1.1 default to the bare command name.
        return $this->binary === null || $this->binary === 'bloodpdf';
    }

    private function resolveBinary(): string
    {
        $binary = $this->binary;
        if ($this->usesBundledBinary()) {
            $binary = BundledBinaries::bloodpdf();
            if ($binary === null || ! is_executable($binary)) {
                throw new RenderException('The bundled BloodPDF renderer is missing or not executable for this platform. Reinstall the package or set BLOODPDF_BINARY to a compatible executable.');
            }
        }

        return $binary;
    }

    /**
     * @param  list<string>  $arguments
     */
    private function pageSizeCss(RenderOptions $options, array &$arguments): ?string
    {
        if ($options->paperSize !== null) {
            ['width' => $width, 'height' => $height, 'unit' => $unit] = $options->paperSize;
            $pointsPerUnit = ['px' => 0.75, 'mm' => 72 / 25.4, 'cm' => 72 / 2.54, 'in' => 72][$unit];
            if ($width * $pointsPerUnit < 72 || $height * $pointsPerUnit < 72) {
                throw new InvalidArgumentException('Paper dimensions must be at least 72 PDF points in each direction.');
            }
            if ($options->landscape) {
                [$width, $height] = [$height, $width];
            }

            if ($this->usesBundledBinary() || $options->preferCssPageSize === false) {
                $arguments[] = '--page-size';
                $arguments[] = $this->formatNumber($width).$unit.','.$this->formatNumber($height).$unit;

                return null;
            }

            return '@page{size:'.$this->formatNumber($width).$unit.' '.$this->formatNumber($height).$unit.'}';
        }

        if ($options->format !== null) {
            $format = strtoupper(trim($options->format));
            $supported = ['A4', 'LETTER', 'LEGAL', 'A3', 'A5', 'TABLOID', 'LEDGER', 'A0', 'A1', 'A2', 'A6'];
            if (! in_array($format, $supported, true)) {
                throw new InvalidArgumentException('Unsupported BloodPDF page format: '.$options->format);
            }

            $arguments[] = '--page-size';
            $arguments[] = $format;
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

    /** @return array{int, int} */
    private function pngDimensions(string $png): array
    {
        $image = @getimagesizefromstring($png);
        if ($image === false || ($image['mime'] ?? null) !== 'image/png' ||
            ! str_ends_with($png, "\0\0\0\0IEND\xaeB`\x82")) {
            throw new InvalidArgumentException('Screenshot input must be a complete PNG image.');
        }

        $width = $image[0];
        $height = $image[1];
        if ($width < 1 || $height < 1) {
            throw new InvalidArgumentException('Screenshot PNG dimensions must be greater than zero.');
        }

        return [$width, $height];
    }
}
