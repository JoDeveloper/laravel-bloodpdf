<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use InvalidArgumentException;
use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use PHPUnit\Framework\Attributes\DataProvider;

final class NativeChartTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }
        config(['bloodpdf.binary' => null]);
    }

    public function test_both_blade_examples_render_searchable_vector_charts(): void
    {
        self::assertSame(BundledBinaries::bloodpdf(), BundledBinaries::charts());
        app('view')->addNamespace('samples', __DIR__.'/../examples');
        foreach (['chartjs' => ['North', 'West', '814', '62%'], 'charts' => ['Jan', 'Jun', '26', '76%']] as $sample => $labels) {
            $pdf = Pdf::view('samples::'.$sample)->paperSize('1000px 600px')->margin(0)->tagged()->output();
            self::assertSame(1, preg_match_all('~/Type\s*/Page\b~', $pdf));
            self::assertStringNotContainsString('/Subtype /Image', $pdf);
            self::assertStringNotContainsString('/JavaScript', $pdf);
            $text = $this->extractText($pdf);
            foreach ($labels as $label) {
                self::assertStringContainsString($label, $text);
            }
        }
    }

    public function test_all_eight_chart_types_draw_vector_shapes_and_text_in_one_pdf(): void
    {
        app('view')->addNamespace('samples', __DIR__.'/../examples');
        $pdf = Pdf::view('samples::chart-types')->paperSize('1000px 1336px')->margin(0)->tagged()->output();
        self::assertSame(1, preg_match_all('~/Type\s*/Page\b~', $pdf));
        self::assertStringNotContainsString('/Subtype /Image', $pdf);
        self::assertStringNotContainsString('/JavaScript', $pdf);
        $text = $this->extractText($pdf);
        foreach (['bar', 'line', 'scatter', 'bubble', 'pie', 'doughnut', 'radar', 'polarArea', 'Quality', 'Service', 'Partner'] as $label) {
            self::assertStringContainsString($label, $text);
        }
        $pixels = $this->rasterize($pdf, 1000, 1336);
        // Sample interiors of shapes away from their outlines and grid lines.
        foreach ([[138, 310], [362, 506], [757, 528], [310, 804], [790, 792], [767, 1100]] as [$x, $y]) {
            self::assertSame("\x06\x79\x6d", $this->pixel($pixels, $x, $y, 1000), "$x,$y");
        }
        self::assertSame("\x42\x64\xbd", $this->pixel($pixels, 657, 556, 1000));
        self::assertSame("\xe9\x7b\x45", $this->pixel($pixels, 860, 518, 1000));
        self::assertSame("\xff\xff\xff", $this->pixel($pixels, 732, 838, 1000));
    }

    public function test_horizontal_stacks_keep_negative_and_positive_segments_on_each_side_of_zero(): void
    {
        $option = [
            'type' => 'bar',
            'data' => [
                'labels' => ['North', 'South'],
                'datasets' => [
                    ['data' => [3, -3], 'backgroundColor' => ['#125ab9', '#177453']],
                    ['data' => [3, -3], 'backgroundColor' => '#ff9922'],
                    ['data' => [-2, 2], 'backgroundColor' => '#ff0000'],
                ],
            ],
            'options' => [
                'indexAxis' => 'y',
                'scales' => ['x' => ['type' => 'linear', 'min' => -10, 'max' => 10, 'stacked' => true, 'beginAtZero' => true]],
                'plugins' => ['legend' => ['display' => false]],
            ],
        ];
        $pdf = Pdf::view('chart', compact('option'))->paperSize('320px 160px')->margin(0)->output();
        $pixels = $this->rasterize($pdf);
        // The zero line is at x = 186.5. Each unit spans 11.15 pixels.
        self::assertSame("\xff\x00\x00", $this->pixel($pixels, 175, 45));
        self::assertSame("\x12\x5a\xb9", $this->pixel($pixels, 200, 45));
        self::assertSame("\xff\x99\x22", $this->pixel($pixels, 236, 45));
        self::assertSame("\xff\x99\x22", $this->pixel($pixels, 136, 100));
        self::assertSame("\x17\x74\x53", $this->pixel($pixels, 170, 100));
        self::assertSame("\xff\x00\x00", $this->pixel($pixels, 200, 100));
    }

    public function test_mixed_chart_keeps_gaps_and_escapes_labels(): void
    {
        $config = [
            'type' => 'bar',
            'data' => [
                'labels' => ['A & B', 'C', 'D', 'E', 'F'],
                'datasets' => [
                    ['label' => 'Actual', 'data' => [5, 7, 8, 3, 4], 'backgroundColor' => '#334477'],
                    ['label' => 'Plan', 'data' => [1, 3, null, 2, 4], 'type' => 'line', 'tension' => 0.3, 'borderColor' => '#dc5533'],
                ],
            ],
            'options' => ['plugins' => ['title' => ['display' => true, 'text' => 'Café <2026>']]],
        ];
        $svg = Pdf::chart($config, 480, 260)->toHtml();
        self::assertStringContainsString('Café &lt;2026&gt;', $svg);
        self::assertStringContainsString('A &amp; B', $svg);
        self::assertStringContainsString('>Actual</text>', $svg);
        self::assertSame(4, substr_count($svg, '<circle '));
        self::assertSame(2, substr_count($svg, '<path '));
        self::assertSame(2, substr_count($svg, 'stroke="#dc5533"'));
        $config['data']['datasets'][1]['spanGaps'] = true;
        self::assertSame(1, substr_count(Pdf::chart($config, 480, 260)->toHtml(), '<path '));
    }

    public function test_chartjs_pie_and_doughnut_draw_different_centers(): void
    {
        foreach (['pie' => "\x07\x7c\x71", 'doughnut' => "\xff\xff\xff"] as $type => $center) {
            $option = [
                'type' => $type,
                'data' => ['labels' => ['A', 'B'], 'datasets' => [['data' => [1, 1], 'backgroundColor' => ['#ef5500', '#077c71']]]],
                'options' => ['plugins' => ['legend' => ['display' => false]]],
            ];
            $pdf = Pdf::view('chart', compact('option'))->paperSize('320px 160px')->margin(0)->output();
            $pixels = $this->rasterize($pdf);
            self::assertSame($center, $this->pixel($pixels, 150, 80));
            self::assertSame("\xef\x55\x00", $this->pixel($pixels, 216, 80));
            self::assertSame("\x07\x7c\x71", $this->pixel($pixels, 104, 80));
        }
    }

    public function test_numeric_axes_keep_uneven_spacing_and_do_not_clamp_hidden_points_onto_the_edge(): void
    {
        $config = [
            'type' => 'scatter',
            'data' => ['datasets' => [[
                'data' => [[-5, 0], [-4, 0], [5, 0], [10, 0]], 'pointRadius' => [3, 4, 5, 6],
            ]]],
            'options' => [
                'plugins' => false,
                'scales' => ['x' => ['min' => -5, 'max' => 5, 'reverse' => true], 'y' => ['min' => -1, 'max' => 1]],
            ],
        ];
        $svg = Pdf::chart($config, 320, 200)->toHtml();
        self::assertStringNotContainsString('<path ', $svg);
        $xml = new \DOMDocument;
        self::assertTrue($xml->loadXML($svg));
        $points = $xml->getElementsByTagName('circle');
        self::assertCount(3, $points);
        $x = [];
        foreach ($points as $index => $point) {
            $x[] = (float) $point->getAttribute('cx');
            self::assertSame((string) (3 + $index), $point->getAttribute('r'));
        }
        self::assertGreaterThan($x[1], $x[0]);
        self::assertEqualsWithDelta(9, ($x[1] - $x[2]) / ($x[0] - $x[1]), 0.001);
    }

    public function test_bubble_radii_stay_in_pixels_through_a_scale_change(): void
    {
        foreach ([10, 100] as $max) {
            $svg = Pdf::chart([
                'type' => 'bubble',
                'data' => ['datasets' => [['data' => [['x' => 3, 'y' => 4, 'r' => 12], ['x' => 5, 'y' => 8, 'r' => 0]]]]],
                'options' => ['scales' => ['x' => ['max' => $max], 'y' => ['max' => $max]]],
            ], 360, 220)->toHtml();
            self::assertSame(1, substr_count($svg, '<circle '));
            self::assertStringContainsString(' r="12"', $svg);
        }
    }

    #[DataProvider('unsupported')]
    public function test_unsupported_options_fail_before_starting_the_worker(array $input, string $message): void
    {
        config(['bloodpdf.binary' => '/missing']);
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage($message);
        Pdf::chart($input, 320, 160);
    }

    public static function unsupported(): array
    {
        return [
            [['type' => 'bubble', 'data' => ['datasets' => [['data' => [['x' => 2, 'y' => 4, 'r' => -1]]]]]], 'data[0].r'],
            [['type' => 'scatter', 'data' => ['datasets' => [['data' => [['x' => 5]]]]]], 'data[0]'],
            [['type' => 'radar', 'data' => ['datasets' => [['data' => [1, 2, 3]]]], 'options' => ['scales' => ['r' => ['min' => 9, 'max' => 2]]]], 'rAxis.max'],
            [['type' => 'bar', 'data' => ['datasets' => [['data' => [1], 'backgroundColor' => []]]]], 'datasets[0].backgroundColor'],
            [['type' => 'line', 'options' => ['plugins' => ['annotation' => 'invalid']]], 'plugins.annotation'],
            [['type' => 'line', 'options' => ['scales' => ['x' => ['ticks' => ['callback' => fn () => 'x']]]]], 'JSON data'],
            [['series' => [['type' => 'bar', 'markLine' => []]]], 'series[0].markLine'],
            [['series' => [['type' => 'line', 'data' => ['missing']]]], 'series[0].data[0]'],
            [['series' => [['type' => 'pie', 'data' => [['value' => 1, 'itemStyle' => ['color' => 'url(https://example.test)']]]]]], 'itemStyle.color'],
        ];
    }
}
