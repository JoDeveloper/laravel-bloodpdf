<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Charts;

use InvalidArgumentException;

/** Resolve dataset axes and stacks before any fractions are sent to Blood. */
final class ChartJsPlot
{
    private const UNITS = ['millisecond', 'second', 'minute', 'hour', 'day', 'week', 'month', 'quarter', 'year'];

    private const AXIS = [
        'axis' => ['x', 'y'], 'position' => ['top', 'bottom', 'left', 'right'],
        'type' => ['linear', 'category', 'logarithmic', 'time', 'timeseries'],
        'display' => [true, false, 'auto'], 'reverse' => 'bool', 'offset' => 'bool',
        'min' => 'label', 'max' => 'label', 'suggestedMin' => 'label', 'suggestedMax' => 'label',
        'beginAtZero' => 'bool', 'stacked' => [true, false, 'single'],
        'title' => ChartJsScales::TEXT + ['display' => 'bool', 'text' => 'text'],
        'ticks' => ChartJsScales::TEXT + [
            'display' => 'bool', 'stepSize' => 'positive', 'maxTicksLimit' => 'count', 'count' => 'count',
            'padding' => 'length', 'autoSkip' => 'bool', 'minRotation' => 'number', 'maxRotation' => 'number',
            'source' => ['auto', 'data', 'labels'],
        ],
        'border' => ['display' => 'bool', 'color' => 'color', 'width' => 'length', 'dash' => 'lengths', 'dashOffset' => 'number'],
        'grid' => [
            'display' => 'bool', 'drawOnChartArea' => 'bool', 'drawTicks' => 'bool',
            'color' => 'color', 'lineWidth' => 'length', 'tickColor' => 'color', 'tickWidth' => 'length', 'tickLength' => 'length',
            'tickBorderDash' => 'lengths', 'tickBorderDashOffset' => 'number',
        ],
    ];

    /** @var array<string,ChartScale> */
    private array $axes = [];

    private array $defaults = [];

    private array $bindings = [];

    private array $groups = [];

    private array $totals = [];

    private array $hiddenFills = [];

    private readonly bool $numeric;

    public static function needed(array $config, string $family): bool
    {
        $options = $config['options'] ?? [];
        if (($options['plugins']['annotation'] ?? false) !== false || ($options['plugins']['datalabels'] ?? false) !== false) {
            return true;
        }
        $index = $options['indexAxis'] ?? 'x';
        $stacked = false;
        if (isset($options['stacked']) || isset($options['parsing']) || isset($options['plugins']['filler']) || ($family === 'numeric' && $index === 'y')) {
            return true;
        }
        // Keep the existing renderer for settings it can express without
        // changing the layout of previously generated charts.
        $simple = ChartJsScales::rules($family, $index === 'y' ? 'y' : 'x');
        foreach ((array) ($options['scales'] ?? []) as $id => $axis) {
            if (! is_array($axis) || ! isset($simple[$id]) || array_diff_key($axis, $simple[$id])
                || (isset($axis['type']) && ! in_array($axis['type'], $simple[$id]['type'], true))
                || ($axis['display'] ?? null) === 'auto' || ($axis['stacked'] ?? null) === 'single'
                || ($family === 'category' && $id === $index && ($axis['grid']['display'] ?? false))) {
                return true;
            }
            foreach (['ticks', 'grid', 'title'] as $key) {
                if (array_diff_key((array) ($axis[$key] ?? []), $simple[$id][$key] ?? [])) {
                    return true;
                }
            }
            $stacked = $stacked || ($axis['stacked'] ?? false);
        }
        foreach ((array) ($config['data']['datasets'] ?? []) as $dataset) {
            if (! is_array($dataset)) {
                continue;
            }
            $type = $dataset['type'] ?? $config['type'] ?? '';
            $dataset += (array) ($options['datasets'][is_string($type) ? $type : ''] ?? []);
            if (($dataset['datalabels'] ?? false) !== false || isset($dataset['xAxisID']) || isset($dataset['yAxisID']) || isset($dataset['order']) || isset($dataset['parsing'])
                || isset($dataset['maxBarThickness']) || isset($dataset['minBarLength']) || isset($dataset['grouped'])
                || isset($dataset['stepped']) || isset($dataset['cubicInterpolationMode'])
                || is_array($dataset['pointStyle'] ?? null) || is_array($dataset['pointRotation'] ?? null)
                || is_array($dataset['rotation'] ?? null) || is_array($dataset['pointBorderWidth'] ?? null)
                || ! is_bool($dataset['spanGaps'] ?? false)
                || ! in_array($dataset['fill'] ?? false, [true, false, 'origin'], true)
                || (in_array($type, ['line', 'scatter'], true) && ($stacked || isset($dataset['stack'])))
                || ($type === 'bar' && self::hasRange((array) ($dataset['data'] ?? [])))) {
                return true;
            }
        }

        return false;
    }

    private static function hasRange(array $data): bool
    {
        foreach ($data as $item) {
            if (is_array($item) && array_is_list($item)) {
                return true;
            }
        }

        return false;
    }

    public static function rules(array $scales): array
    {
        $rules = [];
        foreach ($scales as $id => $scale) {
            if (! is_string($id) || $id === '' || ! is_array($scale)) {
                throw new InvalidArgumentException('Expected named scales in options.scales.');
            }
            $rules[$id] = self::AXIS;
            if (($scale['type'] ?? 'linear') === 'linear') {
                $rules[$id]['grace'] = 'size';
                $rules[$id]['ticks']['precision'] = 'count';
            }
            if (in_array($scale['type'] ?? null, ['time', 'timeseries'], true)) {
                $rules[$id]['adapters'] = ['date' => ['name' => 'text']];
                $rules[$id]['time'] = [
                    'unit' => self::UNITS, 'minUnit' => self::UNITS, 'round' => [...self::UNITS, false],
                    'isoWeekday' => [false, true, 0, 1, 2, 3, 4, 5, 6], 'parser' => 'text',
                    'displayFormats' => array_fill_keys(self::UNITS, 'text'),
                ];
            }
        }

        return $rules;
    }

    public function __construct(
        private readonly string $index,
        private readonly array $labels,
        string $type,
        private readonly array $options,
        array $datasets,
        private readonly ?ChartRegistry $charts = null,
    ) {
        $this->numeric = in_array($type, ['scatter', 'bubble'], true);
        $scales = $options['scales'] ?? [];
        $directions = [];
        foreach ($datasets as $i => $dataset) {
            if (! is_array($dataset) || ! is_string($dataset['type'] ?? $type)) {
                continue;
            }
            $dataset += $options['datasets'][$dataset['type'] ?? $type] ?? [];
            if ($dataset['hidden'] ?? false) {
                $this->hiddenFills[$i] = $dataset['fill'] ?? false;
            }
            foreach (['x', 'y'] as $axis) {
                $id = $dataset[$axis.'AxisID'] ?? null;
                if (is_string($id)) {
                    if ($id === '' || (isset($directions[$id]) && $directions[$id] !== $axis)) {
                        throw new InvalidArgumentException("Invalid $axis axis ID.");
                    }
                    $directions[$id] = $axis;
                }
            }
        }
        foreach ($directions as $id => $axis) {
            $scales[$id] ??= ['axis' => $axis];
        }
        foreach ($scales as $id => $settings) {
            $position = $settings['position'] ?? null;
            $side = $position === null ? null : (in_array($position, ['left', 'right'], true) ? 'y' : 'x');
            $axis = $settings['axis'] ?? $side ?? $directions[$id] ?? substr((string) $id, 0, 1);
            if (! in_array($axis, ['x', 'y'], true) || ($side !== null && $side !== $axis) || ($directions[$id] ?? $axis) !== $axis) {
                throw new InvalidArgumentException("Specify a consistent axis and position for options.scales.$id.");
            }
            $this->addAxis((string) $id, $axis, $settings);
        }
        foreach (['x', 'y'] as $axis) {
            if (! isset($this->defaults[$axis])) {
                if (isset($this->axes[$axis])) {
                    throw new InvalidArgumentException("Scale $axis conflicts with the default $axis axis.");
                }
                $this->addAxis($axis, $axis, []);
            }
        }
    }

    private function addAxis(string $id, string $axis, array $settings): void
    {
        $type = $axis === $this->index && ! $this->numeric ? 'category' : 'linear';
        $adapter = null;
        if (isset($settings['adapters']['date'])) {
            $name = $settings['adapters']['date']['name'] ?? '';
            $adapter = $this->charts?->dateAdapter($name)
                ?? throw new InvalidArgumentException("Unknown chart date adapter at options.scales.$id.adapters.date.name.");
        }
        $this->axes[$id] = new ChartScale($id, $axis, $settings, $type, $this->labels, $adapter);
        $this->defaults[$axis] ??= $id;
    }

    public function dataset(array $dataset, string $kind, int $i): array
    {
        $h = $this->index === 'y';
        $value = $h ? 'x' : 'y';
        $a = $this->axes[$dataset[$this->index.'AxisID'] ?? $this->defaults[$this->index]];
        $b = $this->axes[$dataset[$value.'AxisID'] ?? $this->defaults[$value]];
        $stack = $b->options['stacked'] ?? $a->options['stacked'] ?? $this->options['stacked'] ?? isset($dataset['stack']);
        $stackKey = serialize([$a->id, $b->id, $dataset['stack'] ?? $kind]);
        $bars = $kind === 'bar';
        $entry = ['horizontal' => $h, 'data' => []];
        if ($bars) {
            $a->offset = $b->bars = true;
            if ($dataset['grouped'] ?? true) {
                $group = $stack ? $stackKey : 'dataset'.$i;
                $this->groups[$a->id][$group] ??= count($this->groups[$a->id] ?? []);
                $entry['group'] = $this->groups[$a->id][$group];
            }
            $entry += array_intersect_key($dataset, array_flip(['categoryPercentage', 'barPercentage', 'maxBarThickness', 'minBarLength']));
            if (isset($dataset['barThickness'])) {
                $entry['barWidth'] = $dataset['barThickness'];
            }
        }
        $b->stacked = $b->stacked || $stack;
        foreach ($dataset['data'] as $j => $item) {
            $path = "data.datasets[$i].data[$j]";
            // A gap between dated or logarithmic points has no implicit timestamp
            // or positive coordinate. Keep the break out of the scale's domain.
            if ($item === null && ! isset($this->labels[$j]) && $a->type !== 'category') {
                $entry['data'][] = null;

                continue;
            }
            $label = $this->labels[$j] ?? $j;
            $start = null;
            $point = [];
            if (is_array($item) && array_is_list($item) && count($item) === 2) {
                if ($bars && $a->type === 'category') {
                    $start = $b->parse($item[0], $path);
                    $item = $item[1];
                } else {
                    $item = ['x' => $item[0], 'y' => $item[1]];
                }
            }
            if (is_array($item)) {
                ChartOptions::check($item, ['x' => 'coordinate', 'y' => 'coordinate'] + ($kind === 'bubble' ? ['r' => 'length'] : []), $path);
                if (! isset($item[$this->index]) || ! array_key_exists($value, $item)) {
                    throw new InvalidArgumentException("Missing coordinates at $path.");
                }
                $label = $item[$this->index];
                if (isset($item['r'])) {
                    $point['r'] = $item['r'];
                }
                $item = $item[$value];
            } elseif ($kind === 'bubble' && $item !== null) {
                throw new InvalidArgumentException("Expected x and y at $path.");
            }
            $u = $a->parse($label, "$path.$this->index", $j);
            $a->include($u);
            if ($item === null || $item === '-') {
                $entry['data'][] = null;

                continue;
            }
            $v = $b->parse($item, "$path.$value");
            if ($stack && $start === null) {
                $sign = $stack === 'single' || $v >= 0 ? '+' : '-';
                $key = $sign.serialize($u);
                $start = $this->totals[$stackKey][$key] ?? 0;
                $v += $start;
                $this->totals[$stackKey][$key] = $v;
            }
            if ($start !== null && ($b->type !== 'logarithmic' || $start > 0)) {
                $b->include($start);
            }
            $b->include($v);
            $entry['data'][] = $point + [$this->index => $u, $value => $v, 'base' => $start];
        }
        $this->bindings[] = [$a, $b, $dataset['fill'] ?? false, $dataset['order'] ?? ($bars ? 1 : 0), $i, $dataset['spanGaps'] ?? false];

        return $entry;
    }

    /** Resolve relative indices at each step, including through hidden datasets. */
    private function fillTarget(mixed $fill, int $index): mixed
    {
        $seen = [];
        while (true) {
            $fill = $fill['target'] ?? $fill;
            if (! is_int($fill) && ! (is_string($fill) && is_numeric($fill))) {
                return $fill;
            }
            $relative = is_string($fill) && ($fill[0] === '+' || $fill[0] === '-');
            $index = $relative ? $index + (int) $fill : (int) $fill;
            if (! isset($this->hiddenFills[$index])) {
                return $index;
            }
            if (isset($seen[$index]) || ! ($this->options['plugins']['filler']['propagate'] ?? true)) {
                return false;
            }
            $seen[$index] = true;
            $fill = $this->hiddenFills[$index];
        }
    }

    public function finish(array &$series, int $width, int $height, array $config): array
    {
        $axes = [];
        foreach ($this->axes as $axis) {
            $axis->resolve($axis->axis === 'x' ? $width : $height);
            $axes[] = $this->axisSettings($axis);
        }
        $value = $this->index === 'x' ? 'y' : 'x';
        $margin = 10;
        $order = [];
        $raw = $series;
        $indices = array_flip(array_column($this->bindings, 4));
        $fills = [];
        foreach ($this->bindings as $i => [$a, $b, $fill, $z, $original, $gap]) {
            $order[$i] = $z;
            $fill = $this->fillTarget($fill, $original);
            $target = null;
            $level = null;
            if ($fill === false) {
                unset($series[$i]['areaStyle']);
            } elseif (is_int($fill)) {
                $target = $indices[$fill] ?? null;
                if ($target === null || $target === $i || $this->bindings[$target][1] !== $b || $this->bindings[$target][0] !== $a
                    || ! in_array($series[$target]['type'], ['line', 'scatter'], true)) {
                    throw new InvalidArgumentException("Invalid fill target at data.datasets[$original].fill.");
                }
            } elseif (is_array($fill)) {
                $level = $b->fraction($b->parse($fill['value'], "data.datasets[$original].fill.value"));
            } elseif ($fill === 'shape') {
                $series[$i]['areaStyle']['shape'] = true;
            }
            if ($target !== null || isset($series[$i]['areaStyle']['above']) || isset($series[$i]['areaStyle']['below'])) {
                $fills[$i] = $target;
                $series[$i]['areaStyle']['reverse'] = $b->options['reverse'] ?? false;
            }
            if ($series[$i]['type'] === 'bar') {
                $series[$i]['slot'] = $a->spacing();
                $series[$i]['groups'] = isset($series[$i]['group']) ? count($this->groups[$a->id]) : 1;
            }
            foreach ($raw[$i]['data'] as $j => $item) {
                if ($item === null) {
                    continue;
                }
                $u = $a->fraction($item[$this->index]);
                $v = $b->fraction($item[$value]);
                $base = $fill === true || $fill === 'origin' ? 0 : ($item['base'] ?? 0);
                if ($fill === 'start' || $fill === 'end') {
                    $baseline = ($fill === 'end') !== ($b->options['reverse'] ?? false) ? 1 : 0;
                } elseif ($level !== null) {
                    $baseline = $level;
                } elseif ($target !== null) {
                    $other = $raw[$target]['data'][$j] ?? null;
                    // Keep the aligned baseline for simple workers. The native
                    // filler traces the target's own samples, gaps and curves.
                    $baseline = $other !== null && $other[$this->index] === $item[$this->index] ? $b->fraction($other[$value]) : 0;
                } else {
                    $baseline = $base <= 0 && $b->type === 'logarithmic' ? (int) ($b->options['reverse'] ?? false) : $b->fraction($base);
                }
                if ($u < -1e-8 || $u > 1 + 1e-8 || ($series[$i]['type'] !== 'bar' && ($v < -1e-8 || $v > 1 + 1e-8))) {
                    $series[$i]['data'][$j] = null;

                    continue;
                }
                $item[$this->index] = $u;
                $item[$value] = max(0, min(1, $v));
                $item['base'] = max(0, min(1, $baseline));
                $series[$i]['data'][$j] = $item;
                $margin = max($margin, 2 + ($item['r'] ?? ($item['symbolSize'] ?? $series[$i]['symbolSize'] ?? 0) / 2));
            }
            if (! is_bool($gap)) {
                $previous = null;
                $segments = [];
                $texts = [];
                foreach ($series[$i]['data'] as $j => $point) {
                    if ($point === null) {
                        continue;
                    }
                    $current = $raw[$i]['data'][$j][$this->index];
                    if ($previous !== null && abs($current - $previous) > $gap) {
                        $segments[] = null;
                        $texts[] = '';
                    }
                    $segments[] = $point;
                    $texts[] = $series[$i]['dataLabelText'][$j] ?? '';
                    $previous = $current;
                }
                $series[$i]['data'] = $segments;
                if (isset($series[$i]['dataLabelText'])) {
                    $series[$i]['dataLabelText'] = $texts;
                }
            }
        }
        arsort($order, SORT_NUMERIC);
        if ($fills !== []) {
            $positions = array_flip(array_keys($order));
            // Hash the bounded input. Per-point styles can repeat large embedded tiles.
            $prefix = 'bf-'.substr(hash('sha256', json_encode([$config, $axes, $width, $height], JSON_THROW_ON_ERROR)), 0, 20);
            foreach ($fills as $i => $target) {
                $series[$i]['areaStyle']['id'] = "$prefix-$i";
                if ($target !== null) {
                    $series[$i]['areaStyle']['target'] = $positions[$target];
                }
            }
        }
        $series = array_map(fn ($i) => $series[$i], array_keys($order));

        $result = ['axes' => $axes, 'pointMargin' => $margin];
        if (isset($this->options['plugins']['annotation'])) {
            $result['annotations'] = ChartAnnotations::normalize($this->options['plugins']['annotation'], $this->axes, $this->defaults);
        }

        return $result;
    }

    private function axisSettings(ChartScale $axis): array
    {
        $options = $axis->options;
        $ticks = $options['ticks'] ?? [];
        $grid = $options['grid'] ?? [];
        $border = $options['border'] ?? [];
        $title = $options['title'] ?? [];
        $primary = $this->defaults[$axis->axis] === $axis->id;
        $side = $axis->axis === 'x' ? ($primary ? 'bottom' : 'top') : ($primary ? 'left' : 'right');
        $tickLength = $grid['tickLength'] ?? 4;
        $showGrid = $grid['display'] ?? true;
        $showTicks = $showGrid && ($grid['drawTicks'] ?? true);

        return [
            'position' => $options['position'] ?? $side, 'show' => ($options['display'] ?? true) === 'auto' ? $axis->hasValues() : ($options['display'] ?? true),
            'name' => ($title['display'] ?? false) ? ($title['text'] ?? '') : '',
            'nameStyle' => ChartJsScales::text($title), 'ticks' => $axis->ticks(),
            'axisLabel' => ChartJsScales::text($ticks) + [
                'show' => $ticks['display'] ?? true, 'margin' => ($ticks['padding'] ?? 4) + ($showTicks ? $tickLength : 0),
                'rotate' => min($ticks['minRotation'] ?? 0, $ticks['maxRotation'] ?? 90),
                'autoSkip' => $ticks['autoSkip'] ?? true,
            ],
            'axisLine' => ['show' => $border['display'] ?? true, 'lineStyle' => ['color' => $border['color'] ?? '#8994a5', 'width' => $border['width'] ?? 1]],
            'axisTick' => ['show' => $showTicks, 'length' => $tickLength, 'lineStyle' => [
                'color' => $grid['tickColor'] ?? '#8994a5', 'width' => $grid['tickWidth'] ?? 1,
                'dash' => $grid['tickBorderDash'] ?? [], 'dashOffset' => $grid['tickBorderDashOffset'] ?? 0,
            ]],
            'splitLine' => [
                'show' => $showGrid && ($grid['drawOnChartArea'] ?? ($primary && ($axis->type !== 'category' || $grid !== []))),
                'lineStyle' => ['color' => $grid['color'] ?? '#dfe5ec', 'width' => $grid['lineWidth'] ?? 1,
                    'dash' => $border['dash'] ?? [], 'dashOffset' => $border['dashOffset'] ?? 0],
            ],
        ];
    }
}
