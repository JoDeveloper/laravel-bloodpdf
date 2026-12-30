<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Spatie;

use InvalidArgumentException;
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
        $options->tagged = $pdf->tagged;
        if ($pdf->pageRanges !== null || $pdf->waitForReady !== null) {
            throw new InvalidArgumentException('BloodPDF Native does not support page ranges or JavaScript readiness.');
        }

        // Spatie performs metadata and encryption post-processing on the returned PDF.
        return $this->factory->html($html, $options);
    }
}
