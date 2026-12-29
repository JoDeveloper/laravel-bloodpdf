<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Spatie;

use JoDeveloper\LaravelPdf\Mode;
use JoDeveloper\LaravelPdf\PdfDocument;
use JoDeveloper\LaravelPdf\PdfFactory;
use JoDeveloper\LaravelPdf\RenderOptions;
use Spatie\LaravelPdf\Drivers\PdfDriver;
use Spatie\LaravelPdf\Enums\Orientation;
use Spatie\LaravelPdf\PdfOptions;

class BloodPdfDriver implements PdfDriver
{
    public function __construct(
        private readonly PdfFactory $factory,
        private readonly Mode $mode = Mode::Native,
    ) {}

    public function generatePdf(string $html, ?string $headerHtml, ?string $footerHtml, PdfOptions $options): string
    {
        return $this->document($html, $headerHtml, $footerHtml, $options)->output();
    }

    public function savePdf(string $html, ?string $headerHtml, ?string $footerHtml, PdfOptions $options, string $path): void
    {
        $this->document($html, $headerHtml, $footerHtml, $options)->save($path);
    }

    private function document(string $html, ?string $header, ?string $footer, PdfOptions $pdf): PdfDocument
    {
        $options = new RenderOptions;
        $options->headerHtml = $header;
        $options->footerHtml = $footer;
        $options->format = $pdf->paperSize === null ? $pdf->format : null;
        $options->paperSize = $pdf->paperSize;
        $options->margins = $pdf->margins;
        $options->landscape = $pdf->orientation === Orientation::Landscape->value;
        $options->scale = $pdf->scale;
        $options->pageRanges = $pdf->pageRanges;
        $options->tagged = $pdf->tagged;
        $options->documentOutline = $pdf->documentOutline;
        $options->waitForReady = $pdf->waitForReady;
        $options->waitTimeout = $pdf->waitForReadyTimeout ?? 30000;

        // Spatie performs metadata and encryption post-processing on the returned PDF.
        return $this->factory->html($html, $options)->mode($this->mode);
    }
}
