<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use Spatie\LaravelPdf\Facades\Pdf as SpatiePdf;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

final class ColorAndChartTest extends TestCase
{
    // oklch(58% 0.19 35) in sRGB
    private const ORANGE = "\xd2\x3f\x18";

    public function test_bundled_native_engine_renders_oklch_in_css(): void
    {
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }
        config(['bloodpdf.binary' => null]);

        $html = '<style>body{margin:0}div{height:80px;background:oklch(58% 0.19 35)}</style><div></div>';
        $pdf = Pdf::html($html)->native()->paperSize(320, 160, 'px')->margin(0)->output();
        self::assertSame(self::ORANGE, $this->pixel($this->rasterize($pdf), 60, 30));
    }

    public function test_native_and_spatie_render_blade_colors_like_their_hex_equivalents(): void
    {
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }
        config(['bloodpdf.binary' => null]);

        $colors = ['brand' => 'oklch(58% .19 35)', 'shade' => 'oklch(.5 0 none / 50%)'];
        $reference = Pdf::view('colors', ['brand' => '#d23f18', 'shade' => '#63636380'])
            ->native()->paperSize(320, 160, 'px')->margin(0)->output();
        $expected = $this->rasterize($reference);

        // Check every swatch so an unsupported declaration cannot pass as a blank page.
        self::assertSame(self::ORANGE, $this->pixel($expected, 40, 40));
        self::assertNotSame("\xff\xff\xff", $this->pixel($expected, 120, 40));
        self::assertSame(self::ORANGE, $this->pixel($expected, 200, 40));
        self::assertSame(self::ORANGE, $this->pixel($expected, 280, 40));

        $native = Pdf::view('colors', $colors)->native()->paperSize(320, 160, 'px')->margin(0)->output();
        $spatie = SpatiePdf::view('colors', $colors)->driver('bloodpdf')
            ->paperSize(320, 160, 'px')->margins()->generatePdfContent();
        foreach ([$native, $spatie] as $pdf) {
            self::assertSame(hash('sha256', $expected), hash('sha256', $this->rasterize($pdf)));
        }
    }

    public function test_native_and_spatie_draw_echarts_from_blade_without_a_browser(): void
    {
        if (BundledBinaries::bloodpdf() === null || BundledBinaries::charts() === null) {
            self::markTestSkipped('No BloodPDF or ECharts binary is bundled for this platform.');
        }

        config(['bloodpdf.binary' => null, 'bloodpdf.charts.binary' => null,
            'bloodpdf.browser.node_binary' => '/missing/node', 'bloodpdf.browser.chrome_path' => '/missing/chrome']);
        $data = ['option' => [
            'color' => ['#d23f18', '#077c71'],
            'series' => [[
                'type' => 'pie', 'radius' => ['40%', '90%'],
                'label' => ['show' => false], 'data' => [1, 1],
            ]],
        ]];
        $native = Pdf::view('chart', $data)->native()->paperSize(320, 160, 'px')->margin(0)->output();
        $spatie = SpatiePdf::view('chart', $data)->driver('bloodpdf')
            ->paperSize(320, 160, 'px')->margins()->generatePdfContent();
        foreach ([$native, $spatie] as $pdf) {
            self::assertStringNotContainsString('/Subtype /Image', $pdf);
            $pixels = $this->rasterize($pdf);
            self::assertSame(self::ORANGE, $this->pixel($pixels, 210, 80));
            self::assertSame("\x07\x7c\x71", $this->pixel($pixels, 110, 80));
            self::assertSame("\xff\xff\xff", $this->pixel($pixels, 160, 80));
        }
    }

    public function test_browser_and_exact_wait_for_the_last_chart_frame(): void
    {
        if (! getenv('BLOODPDF_CHROME_PATH')) {
            self::markTestSkipped('Set BLOODPDF_CHROME_PATH to run browser integration tests.');
        }

        $html = <<<'HTML'
        <!doctype html>
        <style>body{margin:0}canvas{display:block}</style>
        <canvas width="320" height="160"></canvas>
        <script>
            const ctx = document.querySelector('canvas').getContext('2d');
            ctx.fillStyle = 'black';
            ctx.fillRect(0, 0, 320, 160);
            setTimeout(() => {
                ctx.clearRect(0, 0, 320, 160);
                ctx.fillStyle = 'oklch(58% 0.19 35)';
                ctx.fillRect(10, 10, 120, 50);
                window.pdfReady = true;
            }, 100);
        </script>
        HTML;

        $doc = Pdf::html($html)->viewport(320, 160)->paperSize(320, 160, 'px')->margin(0)->waitUntilReady();
        $browser = $this->rasterize($doc->browser()->output());
        self::assertSame(self::ORANGE, $this->pixel($browser, 60, 30));
        self::assertSame("\xff\xff\xff", $this->pixel($browser, 200, 30));

        // Check every pixel in the captured page including the chart edges.
        $blank = str_repeat("\xff", 320 * 3);
        $bar = str_repeat("\xff", 10 * 3).str_repeat(self::ORANGE, 120).str_repeat("\xff", 190 * 3);
        $expected = str_repeat($blank, 10).str_repeat($bar, 50).str_repeat($blank, 100);
        $exact = $this->rasterize($doc->exact()->output());
        self::assertSame(hash('sha256', $expected), hash('sha256', $exact));
    }

    private function rasterize(string $pdf): string
    {
        $binary = (new ExecutableFinder)->find('pdftoppm');
        if (! $binary) {
            self::markTestSkipped('Install Poppler to compare rendered pixels.');
        }

        $process = new Process([$binary, '-r', '96', '-singlefile', '-']);
        $ppm = $process->setInput($pdf)->mustRun()->getOutput();
        $header = "P6\n320 160\n255\n";
        self::assertStringStartsWith($header, $ppm);

        return substr($ppm, strlen($header));
    }

    private function pixel(string $rgb, int $x, int $y): string
    {
        return substr($rgb, ($y * 320 + $x) * 3, 3);
    }
}
