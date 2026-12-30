<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Charts;

use InvalidArgumentException;

/** Validate the static drawing options that the Blood worker understands. */
final class ChartOptions
{
    public const SYMBOLS = ['circle', 'cross', 'crossRot', 'dash', 'line', 'rect', 'rectRounded', 'rectRot', 'star', 'triangle'];

    private const TEXT = [
        'fontFamily' => 'text', 'fontSize' => 'positive', 'fontStyle' => ['normal', 'italic', 'oblique'],
        'fontWeight' => 'weight', 'color' => 'color', 'lineHeight' => 'positive', 'rotate' => 'number',
    ];

    private const STROKE = ['color' => 'color', 'width' => 'length', 'dash' => 'lengths', 'dashOffset' => 'number'];

    private const RULE = ['show' => 'bool', 'lineStyle' => self::STROKE];

    private const AXIS = [
        'show' => 'bool', 'inverse' => 'bool', 'name' => 'text',
        'axisLabel' => self::TEXT + ['show' => 'bool', 'formatter' => 'text', 'margin' => 'length'],
    ];

    private const CATEGORY = [
        'type' => ['category'], 'data' => 'labels', 'boundaryGap' => 'bool',
        'axisLine' => self::RULE, 'axisTick' => self::RULE + ['length' => 'length'],
        'axisLabel' => self::AXIS['axisLabel'] + ['interval' => 'count'],
    ] + self::AXIS;

    private const VALUE = [
        'type' => ['value'], 'min' => 'number', 'max' => 'number', 'interval' => 'positive',
        'splitNumber' => 'positive', 'splitLine' => self::RULE,
        'beginAtZero' => 'bool', 'suggestedMin' => 'number', 'suggestedMax' => 'number',
    ] + self::AXIS;

    private const RADIAL = [
        'data' => 'labels', 'startAngle' => 'number', 'axisLine' => self::RULE,
        'splitLine' => self::RULE + ['circular' => 'bool'],
        'pointLabels' => self::TEXT + ['show' => 'bool', 'padding' => 'length'],
    ] + self::VALUE;

    private const ROOT = [
        'series' => 'list', 'color' => 'colors', 'backgroundColor' => 'ink', 'animation' => 'bool',
        'textStyle' => self::TEXT,
        'padding' => ['left' => 'length', 'right' => 'length', 'top' => 'length', 'bottom' => 'length'],
        'grid' => ['left' => 'size', 'right' => 'size', 'top' => 'size', 'bottom' => 'size'],
        'title' => [
            'text' => 'text', 'subtext' => 'text', 'show' => 'bool', 'left' => 'left', 'top' => 'top',
            'textStyle' => self::TEXT, 'subtextStyle' => self::TEXT,
        ],
        'legend' => [
            'show' => 'bool', 'data' => 'labels', 'orient' => ['horizontal', 'vertical'], 'textStyle' => self::TEXT,
            'left' => 'left', 'top' => 'top', 'bottom' => 'size', 'itemWidth' => 'length', 'itemHeight' => 'length', 'itemGap' => 'length',
        ],
    ];

    private const MARKERS = ['symbol' => [...self::SYMBOLS, 'none'], 'symbolSize' => 'length', 'symbolRotate' => 'number'];

    private const LINE = self::MARKERS + [
        'smooth' => 'smooth', 'connectNulls' => 'bool', 'showLine' => 'bool',
        'areaStyle' => ['color' => 'ink', 'opacity' => 'fraction'],
        'lineStyle' => ['color' => 'stroke'] + self::STROKE + [
            'type' => ['solid', 'dashed', 'dotted'], 'opacity' => 'fraction',
            'cap' => ['round', 'butt', 'square'], 'join' => ['round', 'bevel', 'miter'],
        ],
    ];

    private const SERIES = [
        'bar' => ['barWidth' => 'size', 'stack' => 'text'],
        'line' => self::LINE, 'radar' => self::LINE, 'scatter' => self::LINE,
        'bubble' => self::MARKERS, 'polarArea' => [],
        'pie' => [
            'center' => 'pair', 'radius' => 'radius', 'clockwise' => 'bool', 'startAngle' => 'number',
            'endAngle' => 'number', 'padAngle' => 'length', 'selectedOffset' => 'length',
            'labelLine' => ['show' => 'bool', 'length' => 'length', 'length2' => 'length', 'lineStyle' => self::STROKE],
        ],
    ];

    public static function validate(array $option): void
    {
        $horizontal = ($option['yAxis']['type'] ?? null) === 'category';
        $category = $horizontal ? 'yAxis' : 'xAxis';
        $value = $horizontal ? 'xAxis' : 'yAxis';
        $numeric = ($option['xAxis']['type'] ?? null) === 'value' && ($option['yAxis']['type'] ?? null) === 'value';
        $radial = isset($option['rAxis']);
        $plot = isset($option['axes']);
        $axes = $radial ? ['rAxis' => self::RADIAL] : [$category => $numeric ? self::VALUE : self::CATEGORY, $value => self::VALUE];
        if ($plot) {
            self::check($option['axes'], 'list', '$.axes');
            foreach ($option['axes'] as $i => $axis) {
                self::check($axis, [
                    'position' => ['left', 'right', 'top', 'bottom'], 'show' => 'bool', 'name' => 'text',
                    'nameStyle' => self::TEXT, 'axisLabel' => self::AXIS['axisLabel'] + ['autoSkip' => 'bool'], 'axisLine' => self::RULE,
                    'axisTick' => self::RULE + ['length' => 'length'], 'splitLine' => self::RULE, 'ticks' => 'list',
                ], "$.axes[$i]");
                foreach ($axis['ticks'] ?? [] as $j => $tick) {
                    self::check($tick, ['at' => 'fraction', 'label' => 'text'], "$.axes[$i].ticks[$j]");
                }
            }
            self::check($option['annotations'] ?? [], 'list', '$.annotations');
            foreach ($option['annotations'] ?? [] as $i => $annotation) {
                self::check($annotation, [
                    'type' => ['line', 'box', 'point', 'label'], 'before' => 'bool', 'display' => 'bool',
                    'id' => 'text', 'z' => 'number', 'rotation' => 'number',
                    'x1' => 'fraction', 'y1' => 'fraction', 'x2' => 'fraction', 'y2' => 'fraction',
                    'stroke' => 'color', 'strokeWidth' => 'length', 'dash' => 'lengths', 'dashOffset' => 'number',
                    'fill' => 'ink', 'radius' => 'length', 'borderRadius' => 'length',
                    'label' => self::TEXT + [
                        'display' => 'bool', 'text' => 'text', 'position' => 'fraction', 'padding' => 'padding',
                        'backgroundColor' => 'ink', 'borderColor' => 'color', 'borderWidth' => 'length', 'borderRadius' => 'length',
                    ],
                ], "$.annotations[$i]");
            }
            $axes = ['axes' => 'list', 'pointMargin' => 'length', 'annotations' => 'list'];
            $numeric = true;
        }
        self::check($option, self::ROOT + $axes, '$');
        foreach (array_keys($axes) as $axis) {
            if (isset($option[$axis]['min'], $option[$axis]['max']) && $option[$axis]['min'] >= $option[$axis]['max']) {
                throw new InvalidArgumentException("Chart $axis.max must exceed $axis.min.");
            }
        }
        if (empty($option['series'])) {
            throw new InvalidArgumentException('Chart options must include a non-empty series list.');
        }
        foreach ($option['series'] as $index => $series) {
            $path = "$.series[$index]";
            $type = $series['type'] ?? null;
            if ($type === 'custom') {
                self::check($series, ['type' => ['custom'], 'drawing' => 'list'], $path);
                ChartDrawing::validate($series['drawing'] ?? [], "$path.drawing");

                continue;
            }
            $supported = $radial ? ['radar', 'polarArea'] : ($numeric ? ['line', 'scatter', 'bubble'] : ['bar', 'line', 'pie']);
            if ($plot) {
                $supported = ['bar', 'line', 'scatter', 'bubble'];
            }
            if (! in_array($type, $supported, true)) {
                throw new InvalidArgumentException("Unsupported $path.type for the selected axes.");
            }

            $style = ['color' => 'ink', 'borderColor' => 'stroke', 'borderWidth' => 'length', 'opacity' => 'fraction'];
            if ($type === 'bar') {
                $style['borderRadius'] = 'corners';
            }
            $label = self::TEXT + ['show' => 'bool', 'formatter' => 'text'];
            if ($type === 'pie') {
                $label['position'] = ['inside', 'center', 'outside'];
            } else {
                $label['position'] = ['top', 'bottom', 'left', 'right', 'center', 'inside', 'insideTop', 'insideBottom', 'insideLeft', 'insideRight'];
                $label['distance'] = 'length';
            }
            $common = ['name' => 'text', 'itemStyle' => $style];
            if ($plot || $radial || $type === 'pie') {
                $common['dataLabels'] = self::TEXT + ChartDataLabels::STYLE + ['show' => 'bool'];
                $common['dataLabelText'] = 'texts';
            }
            if (! $numeric && ! $radial) {
                $common['label'] = $label;
            }
            $rules = $common + self::SERIES[$type] + ['type' => [$type], 'data' => 'list'];
            if ($plot) {
                if (isset($rules['areaStyle'])) {
                    $rules['areaStyle'] += [
                        'id' => 'fillId', 'shape' => 'bool', 'target' => 'count', 'above' => 'ink', 'below' => 'ink', 'reverse' => 'bool',
                    ];
                }
                $rules += [
                    'horizontal' => 'bool', 'stepped' => ['before', 'middle', 'after'], 'monotone' => 'bool',
                    'group' => 'count', 'groups' => 'count', 'slot' => 'length', 'categoryPercentage' => 'fraction',
                    'barPercentage' => 'fraction', 'minBarLength' => 'length', 'maxBarThickness' => 'length',
                ];
            }
            self::check($series, $rules, $path);
            $point = $common + ($numeric ? ['x' => 'number', 'y' => 'value'] : ['value' => 'value']);
            if ($plot) {
                $point += self::MARKERS + ['base' => 'fraction'];
            }
            if (isset(self::SERIES[$type]['symbol'])) {
                $point['symbolSize'] = 'length';
            }
            if ($type === 'bubble') {
                $point['r'] = 'length';
            }
            if ($type === 'pie') {
                $point += ['selected' => 'bool', 'selectedOffset' => 'length'];
            }
            foreach ($series['data'] ?? [] as $i => $item) {
                if ($numeric && $item !== null) {
                    if (! is_array($item) || ! isset($item['x']) || ! array_key_exists('y', $item)) {
                        throw new InvalidArgumentException("Missing coordinates at $path.data[$i].");
                    }
                } elseif (is_array($item) && ! array_key_exists('value', $item)) {
                    throw new InvalidArgumentException("Missing $path.data[$i].value.");
                }
                self::check($item, is_array($item) ? $point : 'value', "$path.data[$i]");
            }
        }
    }

    /** Nested maps describe settings, lists enumerate choices. Report only the path on failure. */
    public static function check(mixed $value, array|string $rule, string $path): void
    {
        if (is_array($rule)) {
            if ($rule === [] && $value === []) {
                return;
            }
            if (array_is_list($rule)) {
                if (! in_array($value, $rule, true)) {
                    throw new InvalidArgumentException("Unsupported chart value at $path.");
                }

                return;
            }
            if (! is_array($value)) {
                throw new InvalidArgumentException("$path must be an object.");
            }
            foreach ($value as $key => $setting) {
                if (! isset($rule[$key])) {
                    throw new InvalidArgumentException("Unsupported chart option $path.$key.");
                }
                self::check($setting, $rule[$key], "$path.$key");
            }

            return;
        }

        $number = (is_int($value) || is_float($value)) && is_finite($value);
        $text = is_string($value) && strlen($value) <= 4096 && preg_match('/^[^\x00-\x08\x0b\x0c\x0e-\x1f\x{fffe}\x{ffff}]*$/uD', $value);
        $size = ($number && $value >= 0) || ($text && preg_match('/^(?:\d+\.?\d*|\.\d+)%$/D', $value));
        $list = is_array($value) && array_is_list($value) && count($value) <= 4096;
        if ($rule === 'datalabels') {
            if ($value !== false) {
                self::check($value, ChartDataLabels::OPTIONS, $path);
            }

            return;
        }
        if ($rule === 'paint') {
            $rule = $list && $value !== [] ? 'colors' : 'ink';
        }
        if ($rule === 'ink' || $rule === 'stroke') {
            if (is_array($value)) {
                if ($rule === 'stroke' && ($value['type'] ?? null) === 'pattern') {
                    throw new InvalidArgumentException("Patterns require a fill at $path.");
                }
                ChartPaint::validate($value, $path);

                return;
            }
            $rule = 'color';
        }
        if ($rule === 'fill' && is_array($value)) {
            if (isset($value['value'])) {
                self::check($value, ['value' => 'number'], $path);
            } elseif (isset($value['target']) && (! is_array($value['target']) || isset($value['target']['value']))) {
                self::check($value, ['target' => 'fill', 'above' => 'ink', 'below' => 'ink'], $path);
                if ($value['target'] === 'shape' && (isset($value['above']) || isset($value['below']))) {
                    throw new InvalidArgumentException("A closed shape takes a single fill at $path.");
                }
            } else {
                throw new InvalidArgumentException("Expected a fill value or target at $path.");
            }

            return;
        }
        if ($rule === 'radii') {
            $rule = $list && $value !== [] ? 'lengths' : 'length';
        }
        if ($rule === 'barCorners') {
            self::check($value, is_array($value) && ! $list
                ? array_fill_keys(['topLeft', 'topRight', 'bottomRight', 'bottomLeft'], 'length')
                : 'corners', $path);

            return;
        }
        if ($rule === 'markers' || $rule === 'angles') {
            $values = $list ? $value : [$value];
            if ($values === []) {
                throw new InvalidArgumentException("Empty chart setting at $path.");
            }
            foreach ($values as $item) {
                self::check($item, $rule === 'markers' ? [...self::SYMBOLS, false] : 'number', $path);
            }

            return;
        }
        if ($rule === 'padding') {
            self::check($value, is_array($value) ? array_fill_keys(['top', 'right', 'bottom', 'left', 'x', 'y'], 'length') : 'length', $path);

            return;
        }
        $valid = match ($rule) {
            'list', 'labels', 'colors', 'lengths', 'texts' => $list,
            'annotations' => $value === false || is_array($value),
            'text' => $text,
            'label' => $text || $number,
            'color' => $text && trim($value) !== '' && ! preg_match('/url\s*\(|[;{}<>]/i', $value),
            'weight' => in_array($value, ['normal', 'bold', 'lighter', 'bolder'], true) || (($text || $number) && preg_match('/^[1-9]00$/D', (string) $value)),
            'number' => $number,
            'coordinate' => $value === null || $number || $text,
            'fillId' => $text && preg_match('/^bf-[a-f0-9]{20}-[0-9]+$/D', $value),
            'fill' => in_array($value, [false, true, 'origin', 'start', 'end', 'stack', 'shape'], true)
                || (is_int($value) && $value >= 0) || ($text && preg_match('/^[+-]?\d+$/D', $value)),
            'value' => $value === null || $value === '-' || $number || ($text && is_numeric($value) && is_finite((float) $value)),
            'bool' => is_bool($value),
            'positive' => $number && $value > 0,
            'gap' => is_bool($value) || ($number && $value >= 0),
            'length' => $number && $value >= 0,
            'count' => is_int($value) && $value >= 0,
            'fraction', 'smooth' => ($rule === 'smooth' && is_bool($value)) || ($number && $value >= 0 && $value <= 1),
            'size' => $size,
            'left' => $size || in_array($value, ['left', 'center', 'right'], true),
            'top' => $size || in_array($value, ['top', 'middle', 'center', 'bottom'], true),
            'pair', 'radius' => ($rule === 'radius' && $size) || ($list && count($value) === 2),
            'corners' => ($number && $value >= 0) || ($list && count($value) === 4),
        };
        if (! $valid) {
            throw new InvalidArgumentException("Invalid chart setting at $path.");
        }
        if ($list && $rule !== 'list') {
            $item = match ($rule) {
                'labels' => 'label', 'texts' => 'text', 'colors' => 'ink', 'corners', 'lengths' => 'length', default => 'size',
            };
            foreach ($value as $i => $part) {
                self::check($part, $item, "{$path}[$i]");
            }
        }
    }
}
