<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Charts\ChartImage;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use PHPUnit\Framework\Attributes\DataProvider;

final class ChartImageRenderTest extends TestCase
{
    // Two columns of blue and orange pixels.
    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAIAAAACCAIAAAD91JpzAAAAEklEQVR42mMQDJ38PlWVAUIBACFaBOUBF1CyAAAAAElFTkSuQmCC';

    protected function setUp(): void
    {
        parent::setUp();
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No native worker is bundled for this platform.');
        }
        config(['bloodpdf.binary' => null]);
    }

    public function test_the_report_reuses_one_tile_and_keeps_plugin_text_searchable(): void
    {
        require __DIR__.'/../examples/chart-plugins.php';
        app('view')->addNamespace('samples', __DIR__.'/../examples');
        $pdf = Pdf::view('samples::chart-plugins')->paperSize('1100px 800px')->margin(0)->tagged()->output();
        self::assertSame(1, preg_match_all('~/Type\s*/Page\b~', $pdf));
        self::assertSame(1, substr_count($pdf, '/Subtype /Image'));
        self::assertStringNotContainsString('/JavaScript', $pdf);
        $text = $this->extractText($pdf);
        foreach (['2160', '10,000', '52%', 'Goal 90%', '28%'] as $label) {
            self::assertStringContainsString($label, $text);
        }
        $pixels = $this->rasterize($pdf, 1100, 800);
        self::assertSame("\xde\xf4\xed", $this->pixel($pixels, 200, 525, 1100));
        self::assertSame("\x08\x7d\x74", $this->pixel($pixels, 800, 520, 1100));
        $tile = [];
        for ($y = 280; $y < 312; $y++) {
            $tile[] = $this->pixel($pixels, 470, $y, 1100);
        }
        self::assertGreaterThan(1, count(array_unique($tile)));
    }

    public static function repeatModes(): array
    {
        return [
            ['repeat', true, true],
            ['repeat-x', true, false],
            ['repeat-y', false, true],
            ['no-repeat', false, false],
        ];
    }

    #[DataProvider('repeatModes')]
    public function test_only_the_requested_directions_are_tiled(string $repeat, bool $across, bool $down): void
    {
        $pdf = $this->patternPdf(ChartImage::pattern(base64_decode(self::PNG), 40, 40, $repeat));
        $pixels = $this->rasterize($pdf);
        $blue = "\x11\x55\x93";
        $orange = "\xef\x65\x25";
        $white = "\xff\xff\xff";
        self::assertSame($blue, $this->pixel($pixels, 10, 10));
        self::assertSame($orange, $this->pixel($pixels, 30, 10));
        self::assertSame($across ? $blue : $white, $this->pixel($pixels, 50, 10));
        self::assertSame($down ? $blue : $white, $this->pixel($pixels, 10, 50));
        self::assertSame($across && $down ? $orange : $white, $this->pixel($pixels, 70, 50));
    }

    public function test_a_jpeg_tile_is_embedded_once_without_reencoding(): void
    {
        $bytes = base64_decode(ChartImageTest::JPEG);
        $pdf = $this->patternPdf(ChartImage::pattern($bytes, 32));
        self::assertStringContainsString('/DCTDecode', $pdf);
        self::assertStringContainsString($bytes, $pdf);
        $pixels = $this->rasterize($pdf);
        self::assertNotSame("\xff\xff\xff", $this->pixel($pixels, 12, 18));
        self::assertSame($this->pixel($pixels, 12, 18), $this->pixel($pixels, 44, 66));
    }

    private function patternPdf(array $pattern): string
    {
        Pdf::registerChartController('tile', static fn (array $chart, int $width, int $height) => [
            'drawing' => [['type' => 'rect', 'x' => 0, 'y' => 0, 'width' => $width, 'height' => $height, 'fill' => $chart['paint']]],
        ]);
        $svg = Pdf::chart(['type' => 'tile', 'paint' => $pattern], 320, 160)->toHtml();
        self::assertSame(1, substr_count($svg, '<image '));
        self::assertStringContainsString('href="'.$pattern['image'].'"', $svg);
        $pdf = Pdf::html('<html><body style="margin:0">'.$svg.'</body></html>')->paperSize('320px 160px')->margin(0)->output();
        self::assertSame(1, substr_count($pdf, '/Subtype /Image'));

        return $pdf;
    }
}
