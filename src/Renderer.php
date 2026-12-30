<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf;

use InvalidArgumentException;
use JoDeveloper\LaravelPdf\Renderers\BrowserRenderer;
use JoDeveloper\LaravelPdf\Renderers\NativeRenderer;

class Renderer
{
    public function __construct(
        private readonly NativeRenderer $native,
        private readonly BrowserRenderer $browser,
    ) {}

    public function render(string $source, bool $isUrl, Mode $mode, RenderOptions $options): string
    {
        $options = clone $options;
        $this->validate($mode, $isUrl, $options);

        return match ($mode) {
            Mode::Native => $this->native->render($source, $options),
            Mode::Browser => $this->browser->render($source, $isUrl, $options),
            Mode::Exact => $this->native->renderScreenshot(
                $this->browser->screenshot($source, $isUrl, $options),
            ),
        };
    }

    /** @param iterable<array-key, string> $documents */
    public function nativeBatch(iterable $documents, RenderOptions $options): \Generator
    {
        $options = clone $options;
        $this->validate(Mode::Native, false, $options);

        return $this->native->renderBatch($documents, $options);
    }

    private function validate(Mode $mode, bool $isUrl, RenderOptions $options): void
    {
        if ($mode !== Mode::Native) {
            $options->validateDimensions();
        }

        if ($mode === Mode::Native && ($isUrl || $options->waitForReady !== null)) {
            throw new InvalidArgumentException('URLs and JavaScript readiness require browser or exact mode.');
        }

        if ($mode !== Mode::Native && $options->fonts !== []) {
            throw new InvalidArgumentException('Use CSS @font-face in browser and exact modes.');
        }

        if ($mode === Mode::Exact && ($options->headerHtml !== null || $options->footerHtml !== null)) {
            throw new InvalidArgumentException('Headers and footers require native or browser mode.');
        }

        if ($mode === Mode::Exact && $options->preferCssPageSize !== null) {
            throw new InvalidArgumentException('CSS page-size preference requires native or browser mode.');
        }

        if ($mode !== Mode::Browser && ($options->scale !== null || $options->pageRanges !== null || $options->tagged || $options->documentOutline)) {
            throw new InvalidArgumentException('Scale, page ranges, tags and outlines require browser mode.');
        }

        if ($mode === Mode::Exact) {
            $margins = $options->margins ?? [];
            unset($margins['unit']);
            if ($options->format !== null || $options->landscape || array_sum($margins) > 0) {
                throw new InvalidArgumentException('Exact mode uses the screen size and zero margins. Set the viewport instead.');
            }

            // Spatie passes custom dimensions via paperSize(). A pixel size
            // describes a fixed screenshot, even when the document is taller.
            if ($paper = $options->paperSize) {
                if ($paper['unit'] !== 'px' || floor($paper['width']) != $paper['width'] || floor($paper['height']) != $paper['height']) {
                    throw new InvalidArgumentException('Exact mode requires whole pixels for paperSize().');
                }

                $options->width = (int) $paper['width'];
                $options->height = (int) $paper['height'];
                $options->fullPage = false;
            }

            if ($options->width < 96 || $options->height < 96) {
                throw new InvalidArgumentException('Exact mode requires a viewport of at least 96 × 96 pixels.');
            }
        }

        if ($options->width < 1 || $options->height < 1 || $options->waitTimeout <= 0
            || ($options->waitForReady !== null && trim($options->waitForReady) === '')) {
            throw new InvalidArgumentException('Check the viewport, readiness expression and timeout.');
        }
    }
}
