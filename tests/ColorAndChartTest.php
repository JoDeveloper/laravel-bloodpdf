<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use Spatie\LaravelPdf\Facades\Pdf as SpatiePdf;

final class ColorAndChartTest extends TestCase
{
    // oklch(58% 0.19 35) in sRGB
    private const ORANGE = "\xd2\x3f\x18";

    public function test_dashboard_keeps_six_vector_bars_and_searchable_labels_on_one_page(): void
    {
        app('view')->addNamespace('samples', __DIR__.'/../examples');
        $pdf = Pdf::view('samples::dashboard')->paperSize('960px 600px')->margin(0)->tagged()->output();
        self::assertSame(1, preg_match_all('~/Type\s*/Page\b~', $pdf));
        // The cards use image masks for blurred shadows. Check the six bar
        // paths in the page content independently of those masks.
        self::assertSame(1, preg_match('~/Contents (\d+) 0 R~', $pdf, $page));
        $stream = '~\n'.$page[1].' 0 obj\s*<< /Filter /FlateDecode /Length (\d+) >>\s*stream\r?\n~';
        self::assertSame(1, preg_match($stream, $pdf, $match, PREG_OFFSET_CAPTURE));
        $content = gzuncompress(substr($pdf, $match[0][1] + strlen($match[0][0]), (int) $match[1][0]));
        self::assertIsString($content);
        self::assertSame(5, preg_match_all('~0\.624 0\.859 0\.804 rg\s+[\d.]+ [\d.]+ m\s+[\d.]+ [\d.]+ l~', $content));
        self::assertSame(1, preg_match_all('~0\.043 0\.51 0\.455 rg\s+[\d.]+ [\d.]+ m\s+[\d.]+ [\d.]+ l~', $content));
        $text = $this->extractText($pdf);
        $pixels = $this->rasterize($pdf, 960, 600);
        foreach (['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'] as $i => $month) {
            self::assertStringContainsString($month, $text);
            // Sample inside each bar near its baseline, below the value label.
            self::assertSame($i === 5 ? "\x0b\x82\x74" : "\x9f\xdb\xcd",
                $this->pixel($pixels, 162 + $i * 133, 490, 960), $month);
        }
    }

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

    public function test_native_and_spatie_draw_the_same_doughnut_from_blade(): void
    {
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }

        config(['bloodpdf.binary' => null]);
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
}
