<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Charts;

use InvalidArgumentException;

/** Convert static Chart.js configuration arrays to the Blood worker's drawing options. */
final class ChartJs
{
    private const PALETTE = ['#36a2eb', '#ff6384', '#ff9f40', '#ffcd56', '#4bc0c0', '#9966ff', '#c9cbcf'];

    private const TITLE = ChartJsScales::TEXT + ['display' => 'bool', 'text' => 'text', 'position' => ['top'], 'align' => ['start', 'center', 'end']];

    private const PLUGINS = [
        'datalabels' => 'datalabels', 'annotation' => 'annotations',
        'title' => self::TITLE, 'subtitle' => self::TITLE,
        'legend' => [
            'display' => 'bool', 'position' => ['top', 'bottom'], 'align' => ['start', 'center', 'end'],
            'labels' => ChartJsScales::TEXT + ['boxWidth' => 'length', 'boxHeight' => 'length', 'padding' => 'length'],
        ],
        'tooltip' => ['enabled' => [false]],
    ];

    private const COMMON = ['backgroundColor' => 'paint', 'borderColor' => 'paint', 'borderWidth' => 'length'];

    private const CIRCLE = ['cutout' => 'size', 'radius' => 'size', 'rotation' => 'number', 'circumference' => 'positive'];

    private const POINT = [
        'pointRadius' => 'radii', 'pointStyle' => [...ChartOptions::SYMBOLS, false], 'pointRotation' => 'number',
        'pointBackgroundColor' => 'paint', 'pointBorderColor' => 'paint', 'pointBorderWidth' => 'length',
    ];

    private const PEN = [
        'tension' => 'fraction', 'borderDash' => 'lengths', 'borderDashOffset' => 'number',
        'borderCapStyle' => ['butt', 'round', 'square'], 'borderJoinStyle' => ['round', 'bevel', 'miter'],
    ];

    private const LINE = self::POINT + self::PEN + [
        'showLine' => 'bool', 'spanGaps' => 'bool', 'fill' => [false, true, 'origin'],
    ];

    private const ELEMENTS = [
        'bar' => self::COMMON + ['borderRadius' => 'barCorners'],
        'arc' => self::COMMON,
        'line' => self::COMMON + self::PEN + ['fill' => [false, true, 'origin']],
        'point' => self::COMMON + ['radius' => 'radii', 'rotation' => 'number', 'pointStyle' => [...ChartOptions::SYMBOLS, false]],
    ];

    private const DATASET = [
        'bar' => [
            'stack' => 'text', 'barThickness' => 'length', 'barPercentage' => 'fraction',
            'categoryPercentage' => 'fraction', 'borderRadius' => 'barCorners', 'maxBarThickness' => 'length',
            'minBarLength' => 'length', 'grouped' => 'bool',
        ],
        'line' => self::LINE, 'scatter' => self::LINE + ['radius' => 'radii'],
        'bubble' => ['radius' => 'radii', 'rotation' => 'number', 'pointStyle' => [...ChartOptions::SYMBOLS, false]],
        'radar' => self::LINE, 'polarArea' => [],
        'pie' => self::CIRCLE + ['weight' => 'positive'], 'doughnut' => self::CIRCLE + ['weight' => 'positive'],
    ];

    public static function isBuiltIn(string $type): bool
    {
        return isset(self::DATASET[$type]);
    }

    public static function normalize(array $config, int $width, int $height, ?ChartRegistry $charts = null): array
    {
        $type = $config['type'] ?? $config['data']['datasets'][0]['type'] ?? null;
        if (! is_string($type) || ! isset(self::DATASET[$type])) {
            throw new InvalidArgumentException('Unknown Chart.js type. Supported types are '.implode(', ', array_keys(self::DATASET)).'.');
        }
        if (($config['options']['plugins'] ?? null) === false) {
            $config['options']['plugins'] = ['legend' => false, 'datalabels' => false];
        }
        foreach (['title', 'subtitle', 'legend', 'tooltip'] as $plugin) {
            if (($config['options']['plugins'][$plugin] ?? null) === false) {
                $config['options']['plugins'][$plugin] = [$plugin === 'tooltip' ? 'enabled' : 'display' => false];
            }
        }
        $options = $config['options'] ?? [];
        if (($options['plugins']['annotation'] ?? null) === false) {
            unset($options['plugins']['annotation']);
        }
        $index = ($options['indexAxis'] ?? null) === 'y' ? 'y' : 'x';
        $value = $index === 'x' ? 'y' : 'x';
        $family = match ($type) {
            'bubble', 'scatter' => 'numeric',
            'line' => ($options['scales']['x']['type'] ?? null) === 'linear' ? 'numeric' : 'category',
            'polarArea', 'radar' => 'radial',
            'pie', 'doughnut' => 'circular',
            default => 'category',
        };
        if (in_array($family, ['numeric', 'category'], true) && ChartJsPlot::needed($config, $family)) {
            $family = 'plot';
        }
        $types = match ($family) {
            'plot' => ['scatter', 'bubble', 'line', 'bar'],
            'numeric' => ['scatter', 'bubble', 'line'],
            'category' => ['bar', 'line'],
            default => [$type],
        };
        $settings = ChartJsScales::TEXT + [
            'plugins' => self::PLUGINS, 'animation' => 'bool', 'responsive' => 'bool', 'maintainAspectRatio' => 'bool',
            'layout' => ['padding' => 'padding'], 'elements' => self::ELEMENTS,
        ];
        if ($family !== 'plot') {
            $settings['plugins']['annotation'] = [false];
        }
        foreach ($types as $kind) {
            $settings['datasets'][$kind] = self::DATASET[$kind] + self::COMMON + ['datalabels' => 'datalabels'];
            if ($family === 'plot') {
                $settings['datasets'][$kind] += ['xAxisID' => 'text', 'yAxisID' => 'text', 'order' => 'number', 'parsing' => 'bool'];
                if (in_array($kind, ['scatter', 'line'], true)) {
                    $settings['datasets'][$kind] = [
                        'stepped' => [false, true, 'before', 'middle', 'after'], 'stack' => 'text', 'pointBorderWidth' => 'radii',
                        'cubicInterpolationMode' => ['default', 'monotone'], 'fill' => 'fill', 'spanGaps' => 'gap',
                    ] + $settings['datasets'][$kind];
                }
                if ($kind !== 'bar') {
                    $settings['datasets'][$kind]['pointStyle'] = 'markers';
                    $settings['datasets'][$kind][$kind === 'bubble' ? 'rotation' : 'pointRotation'] = 'angles';
                }
            }
        }
        if ($family === 'circular') {
            $settings += self::CIRCLE;
        } elseif ($family === 'plot') {
            $settings['scales'] = ChartJsPlot::rules((array) ($options['scales'] ?? []));
            $settings['plugins']['filler'] = ($options['plugins']['filler'] ?? null) === false ? [false] : ['propagate' => 'bool'];
            $settings['stacked'] = 'bool';
            $settings['parsing'] = 'bool';
            $settings['indexAxis'] = ['x', 'y'];
        } else {
            $settings['scales'] = ChartJsScales::rules($family, $index);
        }
        if ($family === 'category') {
            $settings['indexAxis'] = ['x', 'y'];
        }
        ChartOptions::check($config, [
            'type' => [$type], 'data' => ['labels' => 'labels', 'datasets' => 'list'], 'options' => $settings,
        ], 'config');

        $labels = $config['data']['labels'] ?? [];
        $result = self::layout($options);
        $scales = $options['scales'] ?? [];
        $stacked = $scales[$value]['stacked'] ?? $scales[$index]['stacked'] ?? false;
        $plot = $family === 'plot' ? new ChartJsPlot($index, $labels, $type, $options, $config['data']['datasets'] ?? [], $charts) : null;
        $count = 0;
        $negative = false;
        $series = [];
        $rings = [];
        foreach ($config['data']['datasets'] ?? [] as $i => $dataset) {
            $kind = $dataset['type'] ?? $type;
            $path = "data.datasets[$i]";
            if (! in_array($kind, $types, true)) {
                throw new InvalidArgumentException("Unsupported combination at $path.type.");
            }
            ChartOptions::check($dataset, $settings['datasets'][$kind] + [
                'type' => [$kind], 'label' => 'text', 'hidden' => 'bool', 'data' => 'list',
            ], $path);
            if (! isset($dataset['data'])) {
                throw new InvalidArgumentException("Missing $path.data.");
            }
            if ($dataset['hidden'] ?? false) {
                continue;
            }
            $dataset += $options['datasets'][$kind] ?? [];
            $dataset += self::elementDefaults($options['elements'] ?? [], $kind);
            if ($plot !== null) {
                if (($options['plugins']['filler'] ?? null) === false) {
                    $dataset['fill'] = false;
                }
                $entry = ['name' => $dataset['label'] ?? '', 'type' => $kind] + $plot->dataset($dataset, $kind, $i);
                if ($kind !== 'bar') {
                    $entry += self::points($dataset, $kind, $i);
                }
                ChartDataLabels::apply($entry, $dataset, $options, $labels, $index);
                $series[] = self::paint($entry, $dataset, $i, $labels, true);

                continue;
            }
            $data = [];
            foreach ($dataset['data'] as $j => $point) {
                $at = "$path.data[$j]";
                if ($family === 'numeric') {
                    $data[] = self::coordinates($point, $at, $kind, $labels[$j] ?? $j);

                    continue;
                }
                if ($family === 'category' && is_array($point)) {
                    ChartOptions::check($point, [$index => 'label', $value => 'value'], $at);
                    if (! isset($point[$index]) || ! array_key_exists($value, $point)) {
                        throw new InvalidArgumentException("Expected x and y at $at.");
                    }
                    if (isset($labels[$j]) && (string) $labels[$j] !== (string) $point[$index]) {
                        throw new InvalidArgumentException("Mismatched category at $at.$index.");
                    }
                    $labels[$j] = $point[$index];
                    $point = $point[$value];
                }
                ChartOptions::check($point, 'value', $at);
                $point = is_numeric($point) ? $point + 0 : null;
                $negative = $negative || ($point !== null && $point < 0);
                $data[] = $family === 'circular' && $point !== null ? abs($point) : $point;
            }
            $count = max($count, count($data));
            $entry = ['name' => $dataset['label'] ?? '', 'data' => $data, 'type' => $family === 'circular' ? 'pie' : $kind];
            if ($family === 'circular') {
                $rings[] = $dataset + $options;
            } elseif ($kind === 'bar') {
                if ($stacked || isset($dataset['stack'])) {
                    $entry['stack'] = $dataset['stack'] ?? $value;
                }
                if (isset($dataset['barThickness'])) {
                    $entry['barWidth'] = $dataset['barThickness'];
                } elseif (isset($dataset['barPercentage']) || isset($dataset['categoryPercentage'])) {
                    $entry['barWidth'] = (($dataset['barPercentage'] ?? 0.9) * ($dataset['categoryPercentage'] ?? 0.8) * 100).'%';
                }
            } elseif ($kind !== 'polarArea') {
                $entry += self::points($dataset, $kind, $i);
            }
            ChartDataLabels::apply($entry, $dataset, $options, $labels, $index);
            $series[] = self::paint($entry, $dataset, $i, $labels, $family === 'numeric');
        }
        if ($series === []) {
            throw new InvalidArgumentException('Charts require a visible dataset.');
        }
        if ($family !== 'numeric' && (! array_is_list($labels) || ($labels !== [] && count($labels) < $count))) {
            throw new InvalidArgumentException('Chart.js data.labels has fewer entries than the longest dataset.');
        }
        if ($plot !== null) {
            $result += $plot->finish($series, $width, $height, $config);
        } elseif ($family === 'circular') {
            self::rings($series, $rings, $type, $result, $width, $height);
        } else {
            $labels = $labels ?: ($count ? range(1, $count) : []);
            $result += ChartJsScales::convert($scales, $family, $index, $labels, $type === 'polarArea');
            if ($family === 'category' && ! $negative && ($scales[$value]['beginAtZero'] ?? false)) {
                $result[$value.'Axis']['min'] ??= 0;
            }
        }

        return $result + ['series' => $series];
    }

    /** Apply element defaults after the dataset and type-specific defaults. */
    private static function elementDefaults(array $elements, string $kind): array
    {
        if ($elements === []) {
            return [];
        }
        if ($kind === 'bar' || $kind === 'bubble') {
            return $elements[$kind === 'bar' ? 'bar' : 'point'] ?? [];
        }
        if (in_array($kind, ['pie', 'doughnut', 'polarArea'], true)) {
            return $elements['arc'] ?? [];
        }
        $defaults = $elements['line'] ?? [];
        foreach ($elements['point'] ?? [] as $key => $value) {
            $defaults[$key === 'pointStyle' ? $key : 'point'.ucfirst($key)] = $value;
        }

        return $defaults;
    }

    private static function coordinates(mixed $point, string $path, string $kind, mixed $label): ?array
    {
        if ($point === null) {
            return null;
        }
        if (! is_array($point)) {
            if ($kind === 'bubble') {
                throw new InvalidArgumentException("Expected x and y at $path.");
            }
            $point = ['x' => $label, 'y' => $point];
        } elseif (array_is_list($point) && count($point) === 2) {
            $point = ['x' => $point[0], 'y' => $point[1]];
        }
        $rules = ['x' => 'value', 'y' => 'value'];
        if ($kind === 'bubble') {
            $rules['r'] = 'length';
        }
        ChartOptions::check($point, $rules, $path);
        if (! is_numeric($point['x'] ?? null) || ! array_key_exists('y', $point)) {
            throw new InvalidArgumentException("Expected numeric x and y coordinates at $path.");
        }
        $point['x'] += 0;
        $point['y'] = is_numeric($point['y']) ? $point['y'] + 0 : null;

        return $point;
    }

    private static function points(array $dataset, string $type, int $i): array
    {
        $entry = [
            'symbolSize' => self::at($dataset['pointRadius'] ?? $dataset['radius'] ?? 3, 0) * 2,
            'symbol' => self::at($dataset['pointStyle'] ?? 'circle', 0) ?: 'none',
            'symbolRotate' => self::at($dataset['pointRotation'] ?? $dataset['rotation'] ?? 0, 0),
        ];
        if ($type === 'bubble') {
            return $entry;
        }
        $color = self::at($dataset['borderColor'] ?? $dataset['backgroundColor'] ?? self::at(self::PALETTE, $i), 0);
        if (! isset($dataset['borderColor']) && ($color['type'] ?? null) === 'pattern') {
            $color = self::outline($color);
        }
        $line = ['color' => $color, 'width' => $dataset['borderWidth'] ?? 2];
        foreach (['borderDash' => 'dash', 'borderDashOffset' => 'dashOffset', 'borderCapStyle' => 'cap', 'borderJoinStyle' => 'join'] as $key => $name) {
            if (isset($dataset[$key])) {
                $line[$name] = $dataset[$key];
            }
        }
        $entry += [
            'lineStyle' => $line, 'smooth' => $dataset['tension'] ?? 0,
            'showLine' => $dataset['showLine'] ?? $type !== 'scatter', 'connectNulls' => ($dataset['spanGaps'] ?? false) === true,
        ];
        if ($dataset['stepped'] ?? false) {
            $entry['stepped'] = $dataset['stepped'] === true ? 'before' : $dataset['stepped'];
        }
        if (($dataset['cubicInterpolationMode'] ?? null) === 'monotone') {
            $entry['monotone'] = true;
        }
        $fill = $dataset['fill'] ?? false;
        if (($fill['target'] ?? $fill) !== false) {
            $entry['areaStyle'] = [
                'opacity' => isset($dataset['backgroundColor']) || isset($fill['above']) || isset($fill['below']) ? 1 : 0.22,
                'color' => self::at($dataset['backgroundColor'] ?? $color, 0),
            ];
            if (is_array($fill)) {
                $entry['areaStyle'] += array_intersect_key($fill, ['above' => true, 'below' => true]);
            }
        }

        return $entry;
    }

    private static function paint(array $entry, array $dataset, int $i, array $labels, bool $numeric): array
    {
        $slices = in_array($entry['type'], ['pie', 'polarArea'], true);
        $line = isset($entry['lineStyle']);
        $fill = $dataset['backgroundColor'] ?? ($slices ? self::PALETTE : self::at(self::PALETTE, $i));
        $stroke = $dataset['borderColor'] ?? ($slices ? '#ffffff' : $fill);
        if (! isset($dataset['borderColor']) && ! $slices) {
            $stroke = self::isList($fill) ? array_map(self::outline(...), $fill) : self::outline($fill);
        }
        $strokeOnly = in_array($entry['symbol'] ?? '', ['line', 'dash', 'star', 'cross', 'crossRot'], true);
        $border = $dataset['borderWidth'] ?? ($strokeOnly ? 1 : 0);
        if ($line) {
            $fill = $dataset['pointBackgroundColor'] ?? $dataset['backgroundColor'] ?? $entry['lineStyle']['color'];
            $stroke = $dataset['pointBorderColor'] ?? $entry['lineStyle']['color'];
            $border = $dataset['pointBorderWidth'] ?? ($entry['type'] === 'scatter' ? $border : ($strokeOnly ? 1 : 0));
        }
        $entry['itemStyle'] = [
            'color' => self::at($fill, 0), 'borderColor' => self::at($stroke, 0), 'borderWidth' => self::at($border, 0),
        ];
        if (isset($dataset['borderRadius'])) {
            $corners = $dataset['borderRadius'];
            $entry['itemStyle']['borderRadius'] = is_array($corners) && ! array_is_list($corners)
                ? [$corners['topLeft'] ?? 0, $corners['topRight'] ?? 0, $corners['bottomRight'] ?? 0, $corners['bottomLeft'] ?? 0]
                : $corners;
        }
        $radius = $dataset['pointRadius'] ?? $dataset['radius'] ?? null;
        $marker = $dataset['pointStyle'] ?? null;
        $rotation = $dataset['pointRotation'] ?? $dataset['rotation'] ?? null;
        if ($slices || self::isList($fill) || self::isList($stroke) || is_array($radius) || is_array($marker) || is_array($rotation) || is_array($border)) {
            foreach ($entry['data'] as $j => $point) {
                if ($numeric && $point === null) {
                    continue;
                }
                $item = $numeric ? $point : ['value' => $point];
                // Leave a shared image on the series so it is validated and compiled once.
                $item['itemStyle'] = ['borderColor' => self::at($stroke, $j)];
                if (! isset($fill['image'])) {
                    $item['itemStyle']['color'] = self::at($fill, $j);
                }
                if (is_array($radius)) {
                    $item['symbolSize'] = self::at($radius, $j) * 2;
                }
                if (is_array($marker)) {
                    $item['symbol'] = self::at($marker, $j) ?: 'none';
                    $item['itemStyle']['borderWidth'] = self::at($dataset['pointBorderWidth'] ?? $dataset['borderWidth'] ?? 1, $j);
                } elseif (is_array($border)) {
                    $item['itemStyle']['borderWidth'] = self::at($border, $j);
                }
                if (is_array($rotation)) {
                    $item['symbolRotate'] = self::at($rotation, $j);
                }
                if ($slices) {
                    $item['name'] = (string) ($labels[$j] ?? $j + 1);
                }
                $entry['data'][$j] = $item;
            }
        }

        return $entry;
    }

    private static function outline(string|array $paint): string|array
    {
        return ($paint['type'] ?? null) === 'pattern' ? ($paint['color'] ?? '#334155') : $paint;
    }

    private static function isList(mixed $value): bool
    {
        return is_array($value) && array_is_list($value);
    }

    private static function at(mixed $value, int $i): mixed
    {
        return self::isList($value) ? $value[$i % count($value)] : $value;
    }

    private static function rings(array &$series, array $rings, string $type, array $layout, int $width, int $height): void
    {
        $padding = $layout['padding'] ?? [];
        $left = $padding['left'] ?? 0;
        $right = $padding['right'] ?? 0;
        $top = $padding['top'] ?? 0;
        $bottom = $padding['bottom'] ?? 0;
        if (isset($layout['title'])) {
            $top += ($layout['title']['textStyle']['fontSize'] ?? 18) + 12;
            if (isset($layout['title']['subtext'])) {
                $top += ($layout['title']['subtextStyle']['fontSize'] ?? 12) + 6;
            }
        }
        $legend = $layout['legend'];
        if ($legend['show']) {
            $row = max($legend['itemHeight'], $legend['textStyle']['fontSize'] ?? 12) + 12;
            if ($legend['top'] === 'bottom') {
                $bottom += $row;
            } else {
                $top += $row;
            }
        }
        $space = min($width - $left - $right, $height - $top - $bottom) / 2;
        $weights = array_map(static fn (array $ring) => $ring['weight'] ?? 1, $rings);
        $total = array_sum($weights);
        $used = 0;
        foreach ($rings as $i => $ring) {
            $radius = $ring['radius'] ?? '100%';
            $cutout = $ring['cutout'] ?? ($type === 'pie' ? 0 : '50%');
            $outer = is_string($radius) ? (float) $radius * $space / 100 : $radius;
            $inner = is_string($cutout) ? (float) $cutout * $outer / 100 : $cutout;
            $start = 90 - ($ring['rotation'] ?? 0);
            $span = $ring['circumference'] ?? 360;
            if ($inner >= $outer || $span > 360 || $outer > $space) {
                throw new InvalidArgumentException('Check the chart dimensions, radius, cutout and circumference.');
            }
            $unit = ($outer - $inner) / $total;
            $series[$i] += [
                'center' => [($width + $left - $right) / 2, ($height + $top - $bottom) / 2],
                'radius' => [$outer - $unit * ($used + $weights[$i]), $outer - $unit * $used],
                'label' => ['show' => false], 'startAngle' => $start, 'endAngle' => $start - $span,
            ];
            $used += $weights[$i];
        }
    }

    private static function layout(array $options): array
    {
        $positions = ['start' => 'left', 'center' => 'center', 'end' => 'right'];
        $plugins = $options['plugins'] ?? [];
        $legend = $plugins['legend'] ?? [];
        $labels = $legend['labels'] ?? [];
        $result['textStyle'] = ChartJsScales::text($options);
        $result['legend'] = [
            'show' => $legend['display'] ?? true, 'top' => $legend['position'] ?? 'top',
            'left' => $positions[$legend['align'] ?? 'center'], 'textStyle' => ChartJsScales::text($labels) + $result['textStyle'],
            'itemWidth' => $labels['boxWidth'] ?? 14, 'itemHeight' => $labels['boxHeight'] ?? 10, 'itemGap' => $labels['padding'] ?? 14,
        ];
        $title = $plugins['title'] ?? [];
        $sub = $plugins['subtitle'] ?? [];
        if ($title['display'] ?? false) {
            $result['title'] = [
                'text' => $title['text'] ?? '', 'textStyle' => ChartJsScales::text($title),
                'left' => $positions[$title['align'] ?? 'center'],
            ];
        }
        if ($sub['display'] ?? false) {
            if (isset($result['title'])) {
                $result['title']['subtext'] = $sub['text'] ?? '';
                $result['title']['subtextStyle'] = ChartJsScales::text($sub);
            } else {
                $result['title'] = ['text' => $sub['text'] ?? '', 'left' => $positions[$sub['align'] ?? 'center'], 'textStyle' => ChartJsScales::text($sub)];
            }
        }
        if (isset($options['layout']['padding'])) {
            $padding = $options['layout']['padding'];
            foreach (['left', 'right', 'top', 'bottom'] as $side) {
                $axis = in_array($side, ['left', 'right'], true) ? 'x' : 'y';
                $result['padding'][$side] = is_array($padding) ? ($padding[$side] ?? $padding[$axis] ?? 0) : $padding;
            }
        }

        return $result;
    }
}
