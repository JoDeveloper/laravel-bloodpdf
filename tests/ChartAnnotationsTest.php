<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use InvalidArgumentException;
use JoDeveloper\LaravelPdf\Charts\ChartAnnotations;
use JoDeveloper\LaravelPdf\Charts\ChartScale;
use PHPUnit\Framework\TestCase;

final class ChartAnnotationsTest extends TestCase
{
    public function test_horizontal_line_annotation_maps_y_value_and_stroke_style(): void
    {
        $result = ChartAnnotations::normalize([
            'annotations' => [
                'goal' => [
                    'type' => 'line', 'yMin' => 5, 'yMax' => 5,
                    'borderColor' => '#d14b35', 'borderWidth' => 3, 'borderDash' => [6, 2],
                ],
            ],
        ], $this->axes(), ['x' => 'x', 'y' => 'y']);

        self::assertSame([0.0, 0.5, 1.0, 0.5], array_values(array_intersect_key($result[0], array_flip(['x1', 'y1', 'x2', 'y2']))));
        self::assertSame('line', $result[0]['type']);
        self::assertSame('#d14b35', $result[0]['stroke']);
        self::assertSame(3, $result[0]['strokeWidth']);
        self::assertSame([6, 2], $result[0]['dash']);
        self::assertSame(0, $result[0]['dashOffset']);
        self::assertFalse($result[0]['before']);
    }

    public function test_scale_id_line_uses_the_selected_axis_and_end_value(): void
    {
        $result = ChartAnnotations::normalize([
            'annotations' => [['type' => 'line', 'scaleID' => 'x', 'value' => 2, 'endValue' => 8, 'drawTime' => 'beforeDatasetsDraw']],
        ], $this->axes(), ['x' => 'x', 'y' => 'y']);

        self::assertSame([0.2, 0.0, 0.8, 1.0], array_values(array_intersect_key($result[0], array_flip(['x1', 'y1', 'x2', 'y2']))));
        self::assertTrue($result[0]['before']);
    }

    public function test_box_point_and_label_support_paints_and_static_label_styles(): void
    {
        $gradient = [
            'type' => 'linear', 'x1' => 0, 'y1' => 0, 'x2' => 1, 'y2' => 1,
            'stops' => [['offset' => 0, 'color' => '#123456'], ['offset' => 1, 'color' => '#abcdef']],
        ];
        $result = ChartAnnotations::normalize([
            'annotations' => [
                'range' => ['type' => 'box', 'xMin' => 2, 'xMax' => 8, 'yMin' => 1, 'yMax' => 9, 'backgroundColor' => $gradient, 'borderRadius' => 4],
                'mark' => ['type' => 'point', 'xValue' => 4, 'yValue' => 7, 'radius' => 5, 'backgroundColor' => ['type' => 'pattern', 'motif' => 'dots', 'color' => '#234567'], 'rotation' => 45],
                'note' => [
                    'type' => 'label', 'xValue' => 5, 'yValue' => 6,
                    'content' => 'Target', 'position' => 'end', 'color' => '#ffffff',
                    'font' => ['size' => 14, 'weight' => 'bold', 'style' => 'italic'], 'backgroundColor' => '#111111', 'padding' => 4,
                ],
            ],
        ], $this->axes(), ['x' => 'x', 'y' => 'y']);

        self::assertSame('box', $result[0]['type']);
        self::assertSame($gradient, $result[0]['fill']);
        self::assertSame(4, $result[0]['borderRadius']);
        self::assertSame([0.2, 0.1, 0.8, 0.9], array_values(array_intersect_key($result[0], array_flip(['x1', 'y1', 'x2', 'y2']))));
        self::assertSame('pattern', $result[1]['fill']['type']);
        self::assertSame(45, $result[1]['rotation']);
        self::assertSame(5, $result[1]['radius']);
        self::assertSame('Target', $result[2]['label']['text']);
        self::assertSame(1.0, $result[2]['label']['position']);
        self::assertSame(14, $result[2]['label']['fontSize']);
        self::assertSame('bold', $result[2]['label']['fontWeight']);
        self::assertSame('italic', $result[2]['label']['fontStyle']);
    }

    public function test_category_reverse_coordinates_and_unknown_values_are_checked(): void
    {
        $x = new ChartScale('x', 'x', ['type' => 'category'], 'category', ['Jan', 'Feb', 'Mar']);
        $y = new ChartScale('y', 'y', ['type' => 'linear', 'min' => 0, 'max' => 10, 'reverse' => true], 'linear', []);
        $x->resolve(360);
        $y->resolve(220);
        $result = ChartAnnotations::normalize([
            'annotations' => [['type' => 'point', 'xValue' => 'Feb', 'yValue' => 2]],
        ], ['x' => $x, 'y' => $y], ['x' => 'x', 'y' => 'y']);

        self::assertEqualsWithDelta(0.5, $result[0]['x1'], 0.0001);
        self::assertEqualsWithDelta(0.8, $result[0]['y1'], 0.0001);
        $this->expectExceptionMessage('Unknown category value');
        ChartAnnotations::normalize(['annotations' => [['type' => 'point', 'xValue' => 'April', 'yValue' => 2]]], ['x' => $x, 'y' => $y], ['x' => 'x', 'y' => 'y']);
    }

    public function test_time_scale_annotations_parse_dates_before_mapping_fractions(): void
    {
        $x = new ChartScale('x', 'x', [
            'type' => 'time', 'min' => '2024-01-01', 'max' => '2024-01-11', 'time' => ['unit' => 'day'],
        ], 'time', []);
        $y = new ChartScale('y', 'y', ['type' => 'linear', 'min' => 0, 'max' => 10], 'linear', []);
        $x->resolve(360);
        $y->resolve(220);
        $result = ChartAnnotations::normalize([
            'annotations' => [['type' => 'line', 'xMin' => '2024-01-03', 'xMax' => '2024-01-08', 'yMin' => 0, 'yMax' => 10]],
        ], ['x' => $x, 'y' => $y], ['x' => 'x', 'y' => 'y']);

        self::assertEqualsWithDelta(0.2, $result[0]['x1'], 0.0001);
        self::assertEqualsWithDelta(0.7, $result[0]['x2'], 0.0001);
        self::assertSame([0.2, 0.0, 0.7, 1.0], array_values(array_intersect_key($result[0], array_flip(['x1', 'y1', 'x2', 'y2']))));
    }

    public function test_hidden_annotations_are_skipped_and_z_order_is_stable(): void
    {
        $result = ChartAnnotations::normalize([
            'annotations' => [
                'last' => ['type' => 'line', 'yMin' => 8, 'z' => 2],
                'hidden' => ['type' => 'box', 'display' => false],
                'first' => ['type' => 'line', 'yMin' => 2, 'z' => -1],
                'same' => ['type' => 'line', 'yMin' => 4, 'z' => -1],
            ],
        ], $this->axes(), ['x' => 'x', 'y' => 'y']);

        self::assertCount(3, $result);
        self::assertSame(-1, $result[0]['z']);
        self::assertSame(0.2, $result[0]['y1']);
        self::assertSame(0.4, $result[1]['y1']);
        self::assertSame(2, $result[2]['z']);
    }

    public function test_unknown_options_and_unsupported_draw_times_report_paths(): void
    {
        try {
            ChartAnnotations::normalize(['annotations' => ['goal' => ['type' => 'line', 'scriptable' => true]]], $this->axes(), ['x' => 'x', 'y' => 'y']);
            self::fail('Unknown annotation option was accepted.');
        } catch (InvalidArgumentException $exception) {
            self::assertStringContainsString('plugins.annotation.annotations[goal].scriptable', $exception->getMessage());
        }
        $this->expectExceptionMessage('drawTime');
        ChartAnnotations::normalize(['annotations' => [['type' => 'line', 'drawTime' => 'beforeDraw']]], $this->axes(), ['x' => 'x', 'y' => 'y']);
    }

    /** @return array<string,ChartScale> */
    private function axes(): array
    {
        $x = new ChartScale('x', 'x', ['type' => 'linear', 'min' => 0, 'max' => 10], 'linear', []);
        $y = new ChartScale('y', 'y', ['type' => 'linear', 'min' => 0, 'max' => 10], 'linear', []);
        $x->resolve(360);
        $y->resolve(220);

        return ['x' => $x, 'y' => $y];
    }
}
