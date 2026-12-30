<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use InvalidArgumentException;
use JoDeveloper\LaravelPdf\Charts\ChartJs;
use PHPUnit\Framework\TestCase;

final class ChartJsTest extends TestCase
{
    public function test_fill_targets_resolve_against_original_dataset_indices_and_values(): void
    {
        $option = ChartJs::normalize([
            'type' => 'line', 'data' => ['labels' => ['A', 'B'], 'datasets' => [
                ['data' => [2, 4], 'fill' => ['value' => 1]],
                ['data' => [3, 7], 'hidden' => true],
                ['data' => [5, 9], 'fill' => '-2'],
                ['data' => [6, 8], 'fill' => '0'],
            ]], 'options' => ['scales' => ['y' => ['min' => 0, 'max' => 10]]],
        ], 480, 260);
        self::assertEquals([0.1, 0.1], array_column($option['series'][0]['data'], 'base'));
        self::assertEquals([0.2, 0.4], array_column($option['series'][1]['data'], 'base'));
        self::assertEquals([0.2, 0.4], array_column($option['series'][2]['data'], 'base'));
    }

    public function test_linear_axis_grace_and_tick_precision_apply_to_the_bound_dataset(): void
    {
        $option = ChartJs::normalize([
            'type' => 'line', 'data' => ['datasets' => [['data' => [3, 4]]]],
            'options' => [
                'datasets' => ['line' => ['yAxisID' => 'value']],
                'scales' => ['value' => ['type' => 'linear', 'grace' => '20%', 'ticks' => ['precision' => 0]]],
            ],
        ], 480, 320);
        self::assertSame(['2', '3', '4', '5'], array_column($option['axes'][0]['ticks'], 'label'));
        self::assertEquals([1 / 3, 2 / 3], array_column($option['series'][0]['data'], 'y'));
    }

    public function test_normalizes_chartjs_bar_and_line_datasets(): void
    {
        $option = ChartJs::normalize([
            'type' => 'bar',
            'data' => [
                'labels' => ['Jan', 'Feb'],
                'datasets' => [
                    ['label' => 'Completed', 'data' => [9, 14], 'backgroundColor' => ['#087c71', '#9bcfc1'], 'borderWidth' => 1],
                    ['type' => 'line', 'label' => 'Planned', 'data' => [10, null], 'borderColor' => '#e77a46', 'tension' => 0.3, 'fill' => true],
                ],
            ],
            'options' => [
                'indexAxis' => 'x',
                'scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['stepSize' => 5]]],
                'plugins' => ['title' => ['display' => true, 'text' => 'Monthly completions']],
            ],
        ], 530, 226);

        self::assertSame(['Jan', 'Feb'], $option['xAxis']['data']);
        self::assertSame(0, $option['yAxis']['min']);
        self::assertSame(5, $option['yAxis']['interval']);
        self::assertSame('bar', $option['series'][0]['type']);
        self::assertSame('line', $option['series'][1]['type']);
        self::assertSame(0.3, $option['series'][1]['smooth']);
        self::assertSame(['opacity' => 0.22, 'color' => '#e77a46'], $option['series'][1]['areaStyle']);
        self::assertSame('Monthly completions', $option['title']['text']);
    }

    public function test_normalizes_chartjs_doughnut_cutout_and_item_colors(): void
    {
        $option = ChartJs::normalize([
            'type' => 'doughnut',
            'data' => [
                'labels' => ['Completed', 'In progress', 'Blocked'],
                'datasets' => [[
                    'data' => [128, 24, 7],
                    'backgroundColor' => ['#077c71', '#9bcfc1', '#e77a46'],
                    'cutout' => '68%',
                ]],
            ],
            'options' => ['plugins' => ['legend' => ['display' => false]]],
        ], 234, 158);

        self::assertSame('pie', $option['series'][0]['type']);
        self::assertEqualsWithDelta(53.72, $option['series'][0]['radius'][0], 0.001);
        self::assertEquals(79, $option['series'][0]['radius'][1]);
        self::assertSame('#e77a46', $option['series'][0]['data'][2]['itemStyle']['color']);
        self::assertFalse($option['legend']['show']);
    }

    public function test_normalizes_horizontal_and_stacked_bars(): void
    {
        $option = ChartJs::normalize([
            'type' => 'bar',
            'data' => [
                'labels' => ['East', 'West'],
                'datasets' => [
                    ['label' => 'Open', 'data' => [4, 7]],
                    ['label' => 'Closed', 'data' => [3, 5]],
                ],
            ],
            'options' => [
                'indexAxis' => 'y',
                'scales' => ['x' => ['stacked' => true, 'max' => 20], 'y' => ['stacked' => true]],
            ],
        ], 480, 240);

        self::assertSame('value', $option['xAxis']['type']);
        self::assertSame('category', $option['yAxis']['type']);
        self::assertSame(20, $option['xAxis']['max']);
        self::assertSame('x', $option['series'][0]['stack']);
        self::assertArrayNotHasKey('horizontal', $option['series'][0]);
        self::assertArrayNotHasKey('coordinateSystem', $option['series'][0]);
    }

    public function test_horizontal_points_use_the_y_category_and_keep_negative_values(): void
    {
        $config = [
            'type' => 'bar',
            'options' => ['indexAxis' => 'y', 'scales' => ['x' => ['beginAtZero' => true]], 'plugins' => ['legend' => false]],
            'data' => ['datasets' => [['data' => [['y' => 'East', 'x' => -8], ['y' => 'West', 'x' => 10]]]]],
        ];
        $option = ChartJs::normalize($config, 300, 160);
        self::assertSame(['East', 'West'], $option['yAxis']['data']);
        self::assertSame([-8, 10], $option['series'][0]['data']);
        self::assertArrayNotHasKey('min', $option['xAxis']);
        self::assertFalse($option['legend']['show']);

        $config['data']['labels'] = ['West', 'East'];
        $this->expectExceptionMessage('Mismatched category');
        ChartJs::normalize($config, 300, 160);
    }

    public function test_rejects_unknown_chart_types(): void
    {
        $config = ['type' => 'custom', 'data' => ['datasets' => [['data' => [1, 3]]]]];
        $this->expectException(InvalidArgumentException::class);
        ChartJs::normalize($config, 320, 160);
    }

    public function test_radar_respects_scale_settings_and_dataset_overrides(): void
    {
        $option = ChartJs::normalize([
            'type' => 'radar',
            'data' => [
                'labels' => ['Speed', 'Service', 'Value'],
                'datasets' => [['data' => [1, 3, 4]], ['data' => [2, 4, 1], 'pointRadius' => 7]],
            ],
            'options' => [
                'scales' => ['r' => ['startAngle' => 45, 'grid' => ['circular' => true], 'ticks' => ['stepSize' => 1]]],
                'elements' => ['point' => ['pointStyle' => 'triangle', 'radius' => 3]],
                'datasets' => ['radar' => ['pointRadius' => 5]],
            ],
        ], 400, 240);
        self::assertSame(45, $option['rAxis']['startAngle']);
        self::assertTrue($option['rAxis']['splitLine']['circular']);
        self::assertSame(1, $option['rAxis']['interval']);
        self::assertSame('triangle', $option['series'][0]['symbol']);
        self::assertSame(10, $option['series'][0]['symbolSize']);
        self::assertSame(14, $option['series'][1]['symbolSize']);
    }

    public function test_doughnut_rings_share_the_available_space_by_weight(): void
    {
        $option = ChartJs::normalize([
            'type' => 'doughnut',
            'data' => ['datasets' => [['data' => [1, 2], 'weight' => 2], ['data' => [2, 3]]]],
            'options' => ['cutout' => '40%', 'plugins' => false],
        ], 200, 200);
        self::assertEquals([60, 100], $option['series'][0]['radius']);
        self::assertEquals([40, 60], $option['series'][1]['radius']);
    }

    public function test_rejects_static_callback_options(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ChartJs::normalize([
            'type' => 'line',
            'data' => ['labels' => ['A'], 'datasets' => [['data' => [1]]]],
            'options' => ['scales' => ['y' => ['ticks' => ['callback' => 'formatValue']]]],
        ], 320, 160);
    }

    public function test_rejects_unknown_settings_with_a_path(): void
    {
        try {
            ChartJs::normalize([
                'type' => 'line',
                'data' => ['labels' => ['A'], 'datasets' => [['data' => [1], 'mystery' => true]]],
            ], 320, 160);
            self::fail('Unknown dataset setting was accepted.');
        } catch (InvalidArgumentException $exception) {
            self::assertStringContainsString('data.datasets[0].mystery', $exception->getMessage());
        }

        $this->expectException(InvalidArgumentException::class);
        ChartJs::normalize([
            'type' => 'line',
            'data' => ['labels' => ['A'], 'datasets' => [['data' => [1]]]],
            'options' => ['scales' => ['y' => ['unknown' => true]]],
        ], 320, 160);
    }

    public function test_uses_chartjs_rotation_and_pixel_cutout_semantics(): void
    {
        $option = ChartJs::normalize([
            'type' => 'doughnut',
            'data' => [
                'labels' => ['A', 'B'],
                'datasets' => [[
                    'data' => [1, 2], 'radius' => 80, 'cutout' => 20,
                    'rotation' => 30, 'circumference' => 270,
                ]],
            ],
        ], 200, 200);

        self::assertSame([20, 80], $option['series'][0]['radius']);
        self::assertSame(60, $option['series'][0]['startAngle']);
        self::assertSame(-210, $option['series'][0]['endAngle']);
    }

    public function test_reserves_space_for_a_pie_title_and_default_top_legend(): void
    {
        $option = ChartJs::normalize([
            'type' => 'pie',
            'data' => ['labels' => ['A', 'B'], 'datasets' => [['data' => [1, 2]]]],
            'options' => ['plugins' => ['title' => ['display' => true, 'text' => 'Status']]],
        ], 200, 200);

        self::assertEquals([100, 127], $option['series'][0]['center']);
        self::assertEquals([0, 73], $option['series'][0]['radius']);
        self::assertSame('top', $option['legend']['top']);
        self::assertSame('center', $option['legend']['left']);
    }
}
