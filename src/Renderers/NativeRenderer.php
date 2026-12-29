<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Renderers;

use InvalidArgumentException;
use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Css\NativeColors;
use JoDeveloper\LaravelPdf\RenderException;
use JoDeveloper\LaravelPdf\RenderOptions;
use Symfony\Component\Process\Process;
use Throwable;

final class NativeRenderer
{
    /**
     * @param  list<array{family: string, path: string}>  $fonts
     */
    public function __construct(
        private readonly ?string $binary = null,
        private readonly int $timeout = 60,
        private readonly array $fonts = [],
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

        $html = $this->usesBundledBinary() ? $html : NativeColors::convert($html);

        return $this->renderHtml($html, $options, true);
    }

    private function renderHtml(string $html, RenderOptions $options, bool $includeConfiguredFonts): string
    {
        $arguments = [$this->resolveBinary(), '--stdin', '--output', '-'];
        $html = $this->applyPageSize($html, $options, $arguments);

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

        return $this->run($arguments, $html);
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
        $pdf = $this->renderHtml($html, $options, false);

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
    private function run(array $arguments, string $input): string
    {
        try {
            $process = new Process($arguments);
            $process->setInput($input);
            $process->setTimeout($this->timeout);
            $process->run();
        } catch (Throwable $exception) {
            throw new RenderException('Unable to start the BloodPDF process: '.$exception->getMessage(), 0, $exception);
        }

        if (! $process->isSuccessful()) {
            $details = trim($process->getErrorOutput());
            if ($details === '') {
                $details = 'process exited with code '.($process->getExitCode() ?? 'unknown');
            }

            throw new RenderException('BloodPDF rendering failed: '.$details);
        }

        $pdf = $process->getOutput();
        if (! str_starts_with($pdf, '%PDF-') || ! str_contains($pdf, '%%EOF')) {
            throw new RenderException('BloodPDF returned an invalid or incomplete PDF document.');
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
    private function applyPageSize(string $html, RenderOptions $options, array &$arguments): string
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

            return $this->injectCss($html, '@page{size:'.$this->formatNumber($width).$unit.' '.$this->formatNumber($height).$unit.'}');
        }

        if ($options->format !== null) {
            $format = strtoupper(trim($options->format));
            $supported = ['A4', 'LETTER', 'LEGAL', 'A3', 'A5'];
            if (! in_array($format, $supported, true)) {
                throw new InvalidArgumentException('Unsupported BloodPDF page format: '.$options->format);
            }
            $arguments[] = '--page-size';
            $arguments[] = $format;
        }

        return $html;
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
