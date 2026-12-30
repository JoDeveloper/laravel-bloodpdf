<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use InvalidArgumentException;
use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Charts\ChartJs;
use JoDeveloper\LaravelPdf\Facades\Pdf;

/** Regression coverage for static Chart.js features that need native geometry. */
final class AdvancedChartTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }
        config(['bloodpdf.binary' => null]);
    }

    public function test_logarithmic_y_scale_maps_each_decade_to_equal_distance(): void
    {
        $svg = $this->chart([
            'type' => 'line',
            'data' => [
                'labels' => ['1', '10', '100', '1000'],
                'datasets' => [[
                    'data' => [1, 10, 100, 1000],
                    'pointRadius' => 4,
                    'borderColor' => '#123456',
                ]],
            ],
            'options' => [
                'plugins' => ['legend' => false],
                'scales' => ['y' => ['type' => 'logarithmic', 'min' => 1, 'max' => 1000]],
            ],
        ]);

        $points = $this->circles($svg);
        self::assertCount(4, $points);
        $y = array_map(static fn (\DOMElement $point): float => (float) $point->getAttribute('cy'), $points);
        $first = abs($y[1] - $y[0]);
        $second = abs($y[2] - $y[1]);
        $third = abs($y[3] - $y[2]);
        self::assertEqualsWithDelta($first, $second, 1.5);
        self::assertEqualsWithDelta($second, $third, 1.5);
        self::assertStringContainsString('1000', $svg);
    }

    public function test_advanced_gallery_renders_as_one_searchable_vector_page(): void
    {
        app('view')->addNamespace('samples', __DIR__.'/../examples');
        $pdf = Pdf::view('samples::advanced-charts')->paperSize('1100px 1112px')->margin(0)->tagged()->output();
        self::assertSame(1, preg_match_all('~/Type\s*/Page\b~', $pdf));
        self::assertStringNotContainsString('/Subtype /Image', $pdf);
        self::assertStringNotContainsString('/JavaScript', $pdf);
        $text = $this->extractText($pdf);
        foreach (['Logarithmic', 'Time series', 'Revenue', 'Online', 'Retail', 'Target'] as $label) {
            self::assertStringContainsString($label, $text);
        }
        $pixels = $this->rasterize($pdf, 1100, 1112);
        self::assertSame("\x75\xbf\xba", $this->pixel($pixels, 657, 630, 1100));
        self::assertSame("\x93\xd4\xcc", $this->pixel($pixels, 240, 935, 1100));
        self::assertSame("\xb2\xc3\xf2", $this->pixel($pixels, 244, 875, 1100));
    }

    public function test_positive_and_negative_stacks_are_independent_per_group(): void
    {
        $chart = ChartJs::normalize([
            'type' => 'line', 'data' => ['labels' => ['Jan', 'Jan', 'Mar'], 'datasets' => [
                ['stack' => 'one', 'data' => [2, -2, 3]],
                ['stack' => 'one', 'data' => [3, -4, -2], 'fill' => 'stack'],
                ['stack' => 'two', 'data' => [1, -1, 2]],
            ]],
            'options' => ['scales' => ['y' => ['stacked' => true, 'min' => -10, 'max' => 10]]],
        ], 480, 260);
        $top = $chart['series'][1]['data'];
        self::assertEquals([0, 0.5, 1], array_column($top, 'x'));
        self::assertEquals([0.75, 0.2, 0.4], array_column($top, 'y'));
        self::assertEquals([0.6, 0.4, 0.5], array_column($top, 'base'));
        self::assertEquals([0.55, 0.45, 0.6], array_column($chart['series'][2]['data'], 'y'));
    }

    public function test_date_labels_supply_ticks_independently_of_observation_dates(): void
    {
        $svg = $this->chart([
            'type' => 'line',
            'data' => ['labels' => ['2026-01-03', '2026-01-09'], 'datasets' => [[
                'data' => [['x' => '2026-01-01', 'y' => 3], ['x' => '2026-01-10', 'y' => 4]],
                'xAxisID' => 'calendar',
            ]]],
            'options' => ['scales' => ['calendar' => [
                'type' => 'time', 'position' => 'top', 'time' => ['unit' => 'day'], 'ticks' => ['source' => 'labels'],
            ]]],
        ]);
        self::assertStringContainsString('>Jan 3<', $svg);
        self::assertStringContainsString('>Jan 9<', $svg);
        self::assertStringNotContainsString('>Jan 1<', $svg);
    }

    public function test_logarithmic_scale_rejects_zero_and_negative_values(): void
    {
        config(['bloodpdf.binary' => '/missing']);

        foreach ([0, -1] as $value) {
            try {
                Pdf::chart([
                    'type' => 'line',
                    'data' => ['labels' => ['A'], 'datasets' => [['data' => [$value]]]],
                    'options' => ['scales' => ['y' => ['type' => 'logarithmic']]],
                ], 320, 180);
                self::fail('Expected an invalid logarithmic datum to be rejected.');
            } catch (InvalidArgumentException $exception) {
                self::assertStringContainsString('log', strtolower($exception->getMessage()));
            }
        }
    }

    public function test_time_scale_uses_elapsed_time_and_timeseries_uses_equal_spacing(): void
    {
        $data = [
            ['x' => '2024-01-01T00:00:00Z', 'y' => 2],
            ['x' => '2024-01-02T00:00:00Z', 'y' => 4],
            ['x' => '2024-01-10T00:00:00Z', 'y' => 6],
        ];
        $base = [
            'data' => ['datasets' => [['data' => $data, 'pointRadius' => 4]]],
            'options' => [
                'plugins' => ['legend' => false],
                'scales' => ['x' => ['type' => 'time', 'time' => ['unit' => 'day']], 'y' => ['min' => 0, 'max' => 8]],
            ],
        ];
        $time = $this->chart(['type' => 'line'] + $base);
        $timeX = $this->coordinates($time, 'cx');
        self::assertCount(3, $timeX);
        self::assertEqualsWithDelta(1 / 9, ($timeX[1] - $timeX[0]) / ($timeX[2] - $timeX[0]), 0.0001);
        self::assertStringContainsString('Jan', $time);

        $base['options']['scales']['x']['type'] = 'timeseries';
        $series = $this->chart(['type' => 'line'] + $base);
        $seriesX = $this->coordinates($series, 'cx');
        self::assertCount(3, $seriesX);
        self::assertEqualsWithDelta($seriesX[1] - $seriesX[0], $seriesX[2] - $seriesX[1], 1.5);
    }

    public function test_time_scale_rejects_invalid_dates_before_starting_the_worker(): void
    {
        config(['bloodpdf.binary' => '/missing']);
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('date');
        Pdf::chart([
            'type' => 'line',
            'data' => ['datasets' => [['data' => [['x' => '2024-02-30', 'y' => 2]]]]],
            'options' => ['scales' => ['x' => ['type' => 'time']]],
        ], 320, 180);
    }

    public function test_an_unlabelled_gap_does_not_extend_the_time_domain_to_1970(): void
    {
        $chart = ChartJs::normalize([
            'type' => 'line',
            'data' => ['datasets' => [['data' => [
                ['x' => '2026-01-01', 'y' => 3], null, ['x' => '2026-01-10', 'y' => 4],
            ]]]],
            'options' => ['scales' => ['x' => ['type' => 'time', 'reverse' => true]]],
        ], 480, 260);
        $data = $chart['series'][0]['data'];
        self::assertEquals(1, $data[0]['x']);
        self::assertNull($data[1]);
        self::assertEquals(0, $data[2]['x']);
    }

    public function test_auto_skip_keeps_nearby_points_even_when_the_date_labels_overlap(): void
    {
        $config = [
            'type' => 'line',
            'data' => ['labels' => ['2026-01-01', '2026-01-02', '2026-01-31'], 'datasets' => [['data' => [2, 3, 5]]]],
            'options' => ['scales' => ['x' => ['type' => 'time', 'time' => ['unit' => 'day'], 'ticks' => ['source' => 'data']]]],
        ];
        $auto = $this->chart($config);
        self::assertCount(3, $this->circles($auto));
        self::assertStringNotContainsString('>Jan 2<', $auto);
        $config['options']['scales']['x']['ticks']['autoSkip'] = false;
        self::assertStringContainsString('>Jan 2<', $this->chart($config));
    }

    public function test_two_y_axes_keep_independent_domains_and_labels(): void
    {
        $svg = $this->chart([
            'type' => 'line',
            'data' => [
                'labels' => ['Jan', 'Feb', 'Mar'],
                'datasets' => [
                    ['label' => 'Units', 'data' => [10, 12, 15], 'borderColor' => '#1261a0', 'yAxisID' => 'y'],
                    ['label' => 'Revenue', 'data' => [1000, 1250, 1400], 'borderColor' => '#d45233', 'yAxisID' => 'y1'],
                ],
            ],
            'options' => [
                'plugins' => ['legend' => ['display' => true]],
                'scales' => [
                    'y' => ['type' => 'linear', 'min' => 0, 'max' => 20, 'position' => 'left', 'title' => ['display' => true, 'text' => 'Units']],
                    'y1' => ['type' => 'linear', 'min' => 0, 'max' => 2000, 'position' => 'right', 'grid' => ['drawOnChartArea' => false], 'title' => ['display' => true, 'text' => 'Revenue']],
                ],
            ],
        ]);

        self::assertStringContainsString('Units', $svg);
        self::assertStringContainsString('Revenue', $svg);
        self::assertStringContainsString('stroke="#1261a0"', $svg);
        self::assertStringContainsString('stroke="#d45233"', $svg);
        self::assertGreaterThanOrEqual(2, substr_count($svg, '<path '));
        $y = $this->coordinates($svg, 'cy');
        self::assertCount(6, $y);
        self::assertEqualsWithDelta($y[0], $y[3], 0.01);
        self::assertGreaterThan($y[2], $y[5]);
    }

    public function test_stacked_lines_accumulate_values_and_keep_null_gaps(): void
    {
        $svg = $this->chart([
            'type' => 'line',
            'data' => [
                'labels' => ['A', 'B', 'C'],
                'datasets' => [
                    ['label' => 'Base', 'data' => [2, 2, 2], 'borderColor' => '#1261a0'],
                    ['label' => 'Stack', 'data' => [3, null, 3], 'borderColor' => '#d45233'],
                ],
            ],
            'options' => [
                'plugins' => ['legend' => false],
                'scales' => ['y' => ['stacked' => true, 'beginAtZero' => true]],
            ],
        ]);

        $points = $this->circles($svg);
        self::assertCount(5, $points);
        $y = array_map(static fn (\DOMElement $point): float => (float) $point->getAttribute('cy'), $points);
        self::assertLessThan($y[0], $y[3]);
        self::assertLessThan($y[2], $y[4]);
        // One continuous base line. The two isolated upper points must not be joined.
        self::assertSame(1, substr_count($svg, 'stroke="#1261a0"'));
        self::assertSame(0, substr_count($svg, 'stroke="#d45233"'));
    }

    public function test_advanced_line_styling_is_preserved_in_svg(): void
    {
        $svg = $this->chart([
            'type' => 'line',
            'data' => ['labels' => ['A', 'B', 'C'], 'datasets' => [[
                'data' => [1, 3, 2],
                'borderColor' => '#123456',
                'borderWidth' => 4,
                'borderDash' => [7, 3],
                'borderDashOffset' => 4,
                'borderCapStyle' => 'round',
                'borderJoinStyle' => 'bevel',
                'pointRadius' => 0,
            ]]],
            'options' => ['plugins' => ['legend' => false]],
        ]);

        self::assertStringContainsString('stroke="#123456"', $svg);
        self::assertStringContainsString('stroke-width="4"', $svg);
        self::assertStringContainsString('stroke-dasharray="7 3"', $svg);
        self::assertStringContainsString('stroke-dashoffset="4"', $svg);
        self::assertStringContainsString('stroke-linecap="round"', $svg);
        self::assertStringContainsString('stroke-linejoin="bevel"', $svg);
    }

    public function test_numeric_span_gaps_breaks_the_path_at_long_time_intervals(): void
    {
        $svg = $this->chart([
            'type' => 'line',
            'data' => ['datasets' => [[
                'spanGaps' => 2 * 86400000, 'borderColor' => '#157696',
                'data' => [
                    ['x' => '2026-01-01', 'y' => 2], ['x' => '2026-01-02', 'y' => null],
                    ['x' => '2026-01-03', 'y' => 3], ['x' => '2026-01-10', 'y' => 8],
                    ['x' => '2026-01-11', 'y' => 7],
                ],
            ]]],
            'options' => ['plugins' => false, 'scales' => ['x' => ['type' => 'time']]],
        ]);
        self::assertCount(4, $this->circles($svg));
        self::assertSame(2, substr_count($svg, 'stroke="#157696"'));
    }

    public function test_monotone_and_stepped_lines_keep_individual_marker_styles(): void
    {
        $svg = $this->chart([
            'type' => 'line',
            'data' => ['labels' => ['A', 'B', 'C'], 'datasets' => [
                ['data' => [2, 3, 1], 'cubicInterpolationMode' => 'monotone', 'borderColor' => '#13579b',
                    'pointStyle' => ['circle', 'rectRot'], 'pointRadius' => [3, 4, 5],
                    'pointBorderWidth' => [1, 2, 3], 'pointBorderColor' => '#123456'],
                ['data' => [1, 4, 4], 'stepped' => 'middle', 'pointRadius' => 0, 'borderColor' => '#abcdef'],
            ]],
            'options' => ['plugins' => false],
        ]);
        self::assertMatchesRegularExpression('/<path d="M[^"]+ C[^"]+ C[^"]+"[^>]+stroke="#13579b"/', $svg);
        self::assertMatchesRegularExpression('/<path d="M[^"]+( L[^"]+){6}"[^>]+stroke="#abcdef"/', $svg);
        $circles = $this->circles($svg);
        self::assertCount(2, $circles);
        self::assertSame('3', $circles[0]->getAttribute('r'));
        self::assertSame('5', $circles[1]->getAttribute('r'));
        self::assertSame('3', $circles[1]->getAttribute('stroke-width'));
    }

    public function test_floating_bars_keep_asymmetric_corners_and_nulls(): void
    {
        $svg = $this->chart([
            'type' => 'bar',
            'data' => ['labels' => ['A', 'B', 'C'], 'datasets' => [[
                'data' => [null, [2, 7], [4, 9]], 'backgroundColor' => '#468ace',
                'borderRadius' => ['topLeft' => 4, 'bottomRight' => 6], 'maxBarThickness' => 40,
            ]]],
            'options' => ['plugins' => false, 'indexAxis' => 'y', 'scales' => ['x' => ['min' => 0, 'max' => 10]]],
        ]);
        self::assertSame(2, substr_count($svg, 'fill="#468ace"'));
        self::assertSame(8, substr_count($svg, ' Q'));
    }

    private function chart(array $config, int $width = 480, int $height = 260): string
    {
        return Pdf::chart($config, $width, $height)->toHtml();
    }

    /** @return list<\DOMElement> */
    private function circles(string $svg): array
    {
        $document = new \DOMDocument;
        self::assertTrue($document->loadXML($svg));
        $circles = [];
        foreach ($document->getElementsByTagName('circle') as $circle) {
            if ($circle->hasAttribute('cx') && $circle->hasAttribute('cy')) {
                $circles[] = $circle;
            }
        }

        return $circles;
    }

    /** @return list<float> */
    private function coordinates(string $svg, string $attribute): array
    {
        return array_map(static fn (\DOMElement $circle): float => (float) $circle->getAttribute($attribute), $this->circles($svg));
    }
}
