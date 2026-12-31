<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use InvalidArgumentException;
use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Facades\Pdf as NativePdf;
use JoDeveloper\LaravelPdf\Spatie\BloodPdfDriver;
use PHPUnit\Framework\Attributes\TestWith;
use Spatie\LaravelPdf\Drivers\SupportsReadiness;
use Spatie\LaravelPdf\Exceptions\CouldNotGeneratePdf;
use Spatie\LaravelPdf\Facades\Pdf;
use Spatie\LaravelPdf\Jobs\GeneratePdfJob;
use Spatie\LaravelPdf\PdfOptions;

final class SpatieTest extends TestCase
{
    public function test_spatie_still_owns_the_default_driver(): void
    {
        self::assertSame('browsershot', config('laravel-pdf.driver'));
        self::assertInstanceOf(BloodPdfDriver::class, app('laravel-pdf.driver.bloodpdf'));
        self::assertNotInstanceOf(SupportsReadiness::class, app('laravel-pdf.driver.bloodpdf'));
        self::assertFalse(app()->bound('laravel-pdf.driver.bloodpdf-browser'));
        self::assertFalse(app()->bound('laravel-pdf.driver.bloodpdf-exact'));
    }

    #[TestWith(['auto'])]
    #[TestWith(['php'])]
    public function test_spatie_and_the_native_facade_produce_the_same_scaled_tagged_document(string $runtime): void
    {
        if ($runtime === 'php') {
            config(['bloodpdf.runtime' => 'php', 'bloodpdf.binary' => __DIR__.'/missing-binary']);
        } elseif (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }

        $html = '<h1>Order 1042</h1><p>Dispatch</p>';
        $pdf = Pdf::html($html)->driver('bloodpdf')->format('A4')->margins(1, 2, 3, 4)
            ->landscape()->scale(0.8)->tagged()->documentOutline()->generatePdfContent();
        self::assertStringContainsString('/StructTreeRoot', $pdf);
        self::assertStringContainsString('/Outlines', $pdf);
        self::assertSame(NativePdf::html($html)->format('A4')->margins(1, 2, 3, 4)
            ->landscape()->scale(0.8)->tagged()->output(), $pdf);
    }

    public function test_spatie_header_and_footer_views_reach_the_native_driver(): void
    {
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }

        $pdf = Pdf::html('<p>First</p><p style="break-before:page">Second</p>')->driver('bloodpdf')
            ->headerView('pdf-header', ['title' => 'Spatie'])
            ->footerView('pdf-footer')
            ->generatePdfContent();

        self::assertSame([
            'Report Spatie First Page 1 of 2',
            'Report Spatie Second Page 2 of 2',
        ], $this->pageTexts($pdf));
    }

    public function test_spatie_rejects_readiness_in_native_mode(): void
    {
        $this->expectException(CouldNotGeneratePdf::class);
        Pdf::html('test')->driver('bloodpdf')->waitUntilReady()->generatePdfContent();
    }

    public function test_driver_rejects_readiness_when_called_directly(): void
    {
        $options = new PdfOptions;
        $options->waitForReady = 'window.ready';

        $this->expectException(InvalidArgumentException::class);
        app('laravel-pdf.driver.bloodpdf')->generatePdf('test', null, null, $options);
    }

    public function test_unsupported_print_features_are_not_silently_ignored(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Pdf::html('test')->driver('bloodpdf')->pageRanges('2')->generatePdfContent();
    }

    public function test_spatie_generates_native_blade_pdf_and_resolves_the_driver_in_a_queue_job(): void
    {
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }
        config(['bloodpdf.binary' => null]);

        $pdf = Pdf::view('invoice', ['number' => 42])->driver('bloodpdf')
            ->paperSize(960, 600, 'px')->margins()->generatePdfContent();

        self::assertStringStartsWith('%PDF-', $pdf);
        self::assertStringContainsString('/MediaBox [0 0 720 450]', $pdf);

        $path = tempnam(sys_get_temp_dir(), 'bloodpdf-');
        try {
            $job = new GeneratePdfJob('<p>Queued</p>', null, null, new PdfOptions, $path, driverName: 'bloodpdf');
            $job->handle();
            self::assertStringStartsWith('%PDF-', file_get_contents($path));
        } finally {
            unlink($path);
        }
    }
}
