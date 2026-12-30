<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Charts;

use InvalidArgumentException;

/** Chart.js scale and typography settings shared by the static plot types. */
final class ChartJsScales
{
    public const TEXT = [
        'color' => 'color',
        'font' => ['size' => 'positive', 'family' => 'text', 'weight' => 'weight', 'style' => ['normal', 'italic', 'oblique']],
    ];

    private const COMMON = ['display' => 'bool', 'reverse' => 'bool'];

    private const GRID = ['display' => 'bool', 'color' => 'color', 'lineWidth' => 'length'];

    private const DOMAIN = [
        'min' => 'number', 'max' => 'number', 'suggestedMin' => 'number', 'suggestedMax' => 'number', 'beginAtZero' => 'bool',
    ];

    private const NUMERIC = self::COMMON + self::DOMAIN + [
        'ticks' => self::TEXT + ['display' => 'bool', 'stepSize' => 'positive', 'maxTicksLimit' => 'count'],
    ];

    private const TITLE = ['title' => ['display' => 'bool', 'text' => 'text']];

    private const LINEAR = self::NUMERIC + self::TITLE + ['type' => ['linear'], 'grid' => self::GRID];

    private const CATEGORY = self::COMMON + self::TITLE + [
        'type' => ['category'], 'stacked' => 'bool', 'offset' => 'bool',
        'ticks' => self::TEXT + ['display' => 'bool'], 'grid' => ['display' => [false]],
    ];

    private const RADIAL = self::NUMERIC + [
        'type' => ['radialLinear'], 'startAngle' => 'number', 'angleLines' => self::GRID,
        'grid' => self::GRID + ['circular' => 'bool'],
        'pointLabels' => self::TEXT + ['display' => 'bool', 'padding' => 'length'],
    ];

    public static function rules(string $family, string $index): array
    {
        return match ($family) {
            'radial' => ['r' => self::RADIAL],
            'numeric' => ['x' => self::LINEAR, 'y' => self::LINEAR],
            'category' => [$index => self::CATEGORY, ($index === 'x' ? 'y' : 'x') => self::LINEAR + ['stacked' => 'bool']],
        };
    }

    public static function convert(array $scales, string $family, string $index, array $labels, bool $polar): array
    {
        $axes = [];
        foreach (self::rules($family, $index) as $key => $rule) {
            $scale = $scales[$key] ?? [];
            $ticks = $scale['ticks'] ?? [];
            $axis = [
                'type' => $rule === self::CATEGORY ? 'category' : 'value',
                'show' => $scale['display'] ?? true, 'inverse' => $scale['reverse'] ?? false,
                'axisLabel' => self::text($ticks) + ['show' => $ticks['display'] ?? true],
            ];
            if ($axis['show'] && ($scale['title']['display'] ?? false)) {
                $axis['name'] = $scale['title']['text'] ?? '';
            }
            if ($axis['type'] === 'category') {
                $axis['data'] = $labels;
                if (isset($scale['offset'])) {
                    $axis['boundaryGap'] = $scale['offset'];
                }
            } else {
                $axis += array_intersect_key($scale, self::DOMAIN);
                if (isset($ticks['stepSize'])) {
                    $axis['interval'] = $ticks['stepSize'];
                }
                if (isset($ticks['maxTicksLimit'])) {
                    if ($ticks['maxTicksLimit'] < 2) {
                        throw new InvalidArgumentException("options.scales.$key.ticks.maxTicksLimit must be at least 2.");
                    }
                    $axis['splitNumber'] = $ticks['maxTicksLimit'] - 1;
                }
                $axis['splitLine'] = self::grid($scale['grid'] ?? [], true);
            }
            if ($key === 'r') {
                $points = $scale['pointLabels'] ?? [];
                $axis += ['data' => $labels, 'startAngle' => $scale['startAngle'] ?? 0, 'beginAtZero' => true];
                $axis['splitLine']['circular'] = $scale['grid']['circular'] ?? $polar;
                $axis['axisLine'] = self::grid($scale['angleLines'] ?? [], ! $polar);
                $axis['pointLabels'] = self::text($points) + ['show' => $points['display'] ?? ! $polar, 'padding' => $points['padding'] ?? 8];
            }
            $axes[$key.'Axis'] = $axis;
        }

        return $axes;
    }

    private static function grid(array $grid, bool $display): array
    {
        return [
            'show' => $grid['display'] ?? $display,
            'lineStyle' => ['color' => $grid['color'] ?? '#dfe5ec', 'width' => $grid['lineWidth'] ?? 1],
        ];
    }

    public static function text(array $settings): array
    {
        $text = isset($settings['color']) ? ['color' => $settings['color']] : [];
        foreach ($settings['font'] ?? [] as $name => $value) {
            $text['font'.ucfirst($name)] = $value;
        }

        return $text;
    }
}
