<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use InvalidArgumentException;
use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Mode;
use JoDeveloper\LaravelPdf\Renderer;
use JoDeveloper\LaravelPdf\RenderOptions;
use JoDeveloper\LaravelPdf\Spatie\BloodPdfDriver;
use Spatie\LaravelPdf\Drivers\ChromeDriver;
use Spatie\LaravelPdf\Drivers\PdfDriver;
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
        config(['laravel-pdf.driver' => 'chrome']);
        self::assertInstanceOf(ChromeDriver::class, app(PdfDriver::class));
        self::assertInstanceOf(BloodPdfDriver::class, app('laravel-pdf.driver.bloodpdf'));
        self::assertNotInstanceOf(SupportsReadiness::class, app('laravel-pdf.driver.bloodpdf'));
        self::assertInstanceOf(SupportsReadiness::class, app('laravel-pdf.driver.bloodpdf-browser'));
        self::assertInstanceOf(SupportsReadiness::class, app('laravel-pdf.driver.bloodpdf-exact'));
    }

    public function test_spatie_maps_browser_options_and_readiness(): void
    {
        $renderer = $this->createMock(Renderer::class);
        $renderer->expects(self::once())->method('render')
            ->with('<h1>Test</h1>', false, Mode::Browser, self::callback(function (RenderOptions $options) {
                self::assertSame('header', $options->headerHtml);
                self::assertSame('footer', $options->footerHtml);
                self::assertSame('A4', $options->format);
                self::assertSame(2.0, $options->margins['right']);
                self::assertTrue($options->landscape);
                self::assertTrue($options->tagged);
                self::assertTrue($options->documentOutline);
                self::assertSame(0.8, $options->scale);
                self::assertSame('1-3', $options->pageRanges);
                self::assertSame('window.done', $options->waitForReady);
                self::assertSame(5000, $options->waitTimeout);

                return true;
            }))->willReturn('%PDF-test');
        $this->app->instance(Renderer::class, $renderer);

        $pdf = Pdf::html('<h1>Test</h1>')->driver('bloodpdf-browser')
            ->headerHtml('header')->footerHtml('footer')->format('A4')
            ->margins(1, 2, 3, 4)->landscape()->scale(0.8)->pageRanges('1-3')
            ->tagged()->documentOutline()->waitUntilReady('window.done', 5000)
            ->generatePdfContent();

        self::assertSame('%PDF-test', $pdf);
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

    public function test_unsupported_print_features_are_not_silently_ignored(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Pdf::html('test')->driver('bloodpdf-exact')->footerHtml('footer')->generatePdfContent();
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

    public function test_spatie_can_run_both_chromium_modes_with_a_delayed_chart(): void
    {
        if (! getenv('BLOODPDF_CHROME_PATH')) {
            self::markTestSkipped('Set BLOODPDF_CHROME_PATH to run browser integration tests.');
        }

        $html = <<<'HTML'
        <style>body{margin:0}</style><canvas width="320" height="160"></canvas>
        <script>
          setTimeout(() => {
              const ctx = document.querySelector('canvas').getContext('2d');
              ctx.fillStyle = 'oklch(58% 0.19 35)';
              ctx.fillRect(10, 10, 120, 50);
              window.pdfReady = true;
          }, 100);
        </script>
        HTML;

        foreach (['bloodpdf-browser', 'bloodpdf-exact'] as $driver) {
            $pdf = Pdf::html($html)->driver($driver)->waitUntilReady()->paperSize(320, 160, 'px')->generatePdfContent();
            self::assertStringStartsWith('%PDF-', $pdf);
            self::assertStringContainsString('/MediaBox [0 0 240 120]', $pdf);
            self::assertStringContainsString('/Subtype /Image', $pdf);
        }
    }
}
