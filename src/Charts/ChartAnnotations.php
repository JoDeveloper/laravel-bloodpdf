<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Charts;

use InvalidArgumentException;

/** Normalize static chartjs-plugin-annotation values into Blood coordinates. */
final class ChartAnnotations
{
    private const DRAW_TIMES = ['beforeDatasetsDraw', 'afterDatasetsDraw'];

    private const TYPES = ['line', 'box', 'point', 'label'];

    private const COMMON = [
        'type', 'id', 'display', 'drawTime', 'z', 'scaleID', 'xScaleID', 'yScaleID',
        'xMin', 'xMax', 'yMin', 'yMax', 'xValue', 'yValue', 'value', 'endValue',
        'borderColor', 'borderWidth', 'borderDash', 'borderDashOffset', 'backgroundColor',
        'radius', 'rotation', 'label', 'content', 'position', 'color', 'font', 'padding',
        'borderRadius',
    ];

    /**
     * Convert annotation plugin options into static, normalized plot entries.
     *
     * The input remains a PHP array and never contains callbacks or canvas
     * objects. The returned y fractions follow the chart coordinate convention
     * with zero at the bottom of the plot.
     *
     * @param  array<string,mixed>  $options  options.plugins.annotation
     * @param  array<string,ChartScale>  $axes  resolved chart axes
     * @param  array<string,string>  $defaults  default x and y axis IDs
     * @return list<array<string,mixed>>
     */
    public static function normalize(array $options, array $axes, array $defaults): array
    {
        foreach ($options as $key => $_) {
            if ($key !== 'annotations') {
                throw new InvalidArgumentException("Unsupported chart annotation option plugins.annotation.$key.");
            }
        }
        $annotations = $options['annotations'] ?? [];
        if ($annotations === false || $annotations === null || $annotations === []) {
            return [];
        }
        if (! is_array($annotations)) {
            throw new InvalidArgumentException('Chart annotation option plugins.annotation.annotations must be an object or list.');
        }
        if (count($annotations) > 4096) {
            throw new InvalidArgumentException('Chart annotations are limited to 4096 entries.');
        }

        $result = [];
        foreach ($annotations as $key => $annotation) {
            $path = "plugins.annotation.annotations[$key]";
            if (! is_array($annotation)) {
                throw new InvalidArgumentException("$path must be an object.");
            }
            if (($annotation['display'] ?? true) === false) {
                continue;
            }
            $result[] = self::normalizeAnnotation($annotation, $axes, $defaults, $path);
        }
        usort($result, static fn (array $left, array $right): int => $left['z'] <=> $right['z']);

        return $result;
    }

    /** @param array<string,ChartScale> $axes @param array<string,string> $defaults */
    private static function normalizeAnnotation(array $annotation, array $axes, array $defaults, string $path): array
    {
        foreach ($annotation as $key => $_) {
            if (! in_array($key, self::COMMON, true)) {
                throw new InvalidArgumentException("Unsupported chart annotation option $path.$key.");
            }
        }
        $type = $annotation['type'] ?? 'line';
        if (! is_string($type) || ! in_array($type, self::TYPES, true)) {
            throw new InvalidArgumentException("Unsupported chart annotation type at $path.type.");
        }
        if (($annotation['display'] ?? true) !== true) {
            throw new InvalidArgumentException("$path.display must be boolean.");
        }
        if (array_key_exists('rotation', $annotation) && $type !== 'point') {
            throw new InvalidArgumentException("$path.rotation is supported only for point annotations.");
        }
        if (array_key_exists('borderRadius', $annotation) && ! in_array($type, ['box', 'label'], true)) {
            throw new InvalidArgumentException("$path.borderRadius is supported only for box and label annotations.");
        }
        $drawTime = $annotation['drawTime'] ?? 'afterDatasetsDraw';
        if (! is_string($drawTime) || ! in_array($drawTime, self::DRAW_TIMES, true)) {
            throw new InvalidArgumentException("Unsupported draw time at $path.drawTime.");
        }

        $style = self::style($annotation, $path);
        [$x1, $y1, $x2, $y2] = match ($type) {
            'line' => self::lineCoordinates($annotation, $axes, $defaults, $path),
            'box' => self::boxCoordinates($annotation, $axes, $defaults, $path),
            'point', 'label' => self::pointCoordinates($annotation, $axes, $defaults, $path),
        };
        $entry = [
            'type' => $type, 'x1' => $x1, 'y1' => $y1, 'x2' => $x2, 'y2' => $y2,
            'stroke' => $style['stroke'], 'strokeWidth' => $style['strokeWidth'],
            'dash' => $style['dash'], 'dashOffset' => $style['dashOffset'],
            'before' => $drawTime === 'beforeDatasetsDraw', 'z' => $annotation['z'] ?? 0,
        ];
        ChartOptions::check($entry['z'], 'number', $path.'.z');
        if (isset($annotation['id'])) {
            ChartOptions::check($annotation['id'], 'text', $path.'.id');
            $entry['id'] = $annotation['id'];
        }
        if (isset($annotation['borderRadius'])) {
            ChartOptions::check($annotation['borderRadius'], 'length', $path.'.borderRadius');
            $entry['borderRadius'] = $annotation['borderRadius'];
        }
        if ($style['fill'] !== null) {
            $entry['fill'] = $style['fill'];
        }
        if ($type === 'point') {
            $entry['radius'] = $annotation['radius'] ?? 10;
            if (! is_int($entry['radius']) && ! is_float($entry['radius']) || $entry['radius'] < 0 || ! is_finite((float) $entry['radius'])) {
                throw new InvalidArgumentException("$path.radius must be a non-negative finite number.");
            }
            if (isset($annotation['rotation'])) {
                ChartOptions::check($annotation['rotation'], 'number', $path.'.rotation');
                $entry['rotation'] = $annotation['rotation'];
            }
        }
        $label = $type === 'label'
            ? ($annotation['label'] ?? array_intersect_key($annotation, array_flip(['display', 'content', 'position', 'color', 'font', 'backgroundColor', 'padding', 'borderColor', 'borderWidth', 'borderRadius'])))
            : ($annotation['label'] ?? null);
        if ($label !== null) {
            $entry['label'] = self::label($label, $path.'.label');
        }

        return $entry;
    }

    /** @return array{stroke:string,strokeWidth:float|int,dash:list<float>,fill:mixed} */
    private static function style(array $annotation, string $path): array
    {
        $stroke = $annotation['borderColor'] ?? '#666666';
        ChartOptions::check($stroke, 'color', $path.'.borderColor');
        $width = $annotation['borderWidth'] ?? 2;
        ChartOptions::check($width, 'length', $path.'.borderWidth');
        $dash = $annotation['borderDash'] ?? [];
        ChartOptions::check($dash, 'lengths', $path.'.borderDash');
        $dashOffset = $annotation['borderDashOffset'] ?? 0;
        ChartOptions::check($dashOffset, 'number', $path.'.borderDashOffset');
        $fill = null;
        if (array_key_exists('backgroundColor', $annotation)) {
            $fill = $annotation['backgroundColor'];
            ChartOptions::check($fill, 'ink', $path.'.backgroundColor');
        }

        return ['stroke' => $stroke, 'strokeWidth' => $width, 'dash' => array_values($dash), 'dashOffset' => $dashOffset, 'fill' => $fill];
    }

    /** @param array<string,ChartScale> $axes @param array<string,string> $defaults */
    private static function lineCoordinates(array $annotation, array $axes, array $defaults, string $path): array
    {
        if (isset($annotation['scaleID'])) {
            if (! array_key_exists('value', $annotation)) {
                throw new InvalidArgumentException("$path.value is required with scaleID.");
            }
            $axis = self::axis($axes, $defaults, null, $annotation['scaleID'], $path.'.scaleID');
            $first = self::coordinate($axis, $annotation['value'], $path.'.value');
            $second = array_key_exists('endValue', $annotation)
                ? self::coordinate($axis, $annotation['endValue'], $path.'.endValue') : $first;
            if ($axis->axis === 'x') {
                return [$first, 0.0, $second, 1.0];
            }

            return [0.0, $first, 1.0, $second];
        }
        $x = self::axis($axes, $defaults, 'x', $annotation['xScaleID'] ?? null, $path.'.xScaleID');
        $y = self::axis($axes, $defaults, 'y', $annotation['yScaleID'] ?? null, $path.'.yScaleID');
        $x1 = array_key_exists('xValue', $annotation) ? $annotation['xValue'] : ($annotation['xMin'] ?? null);
        $x2 = array_key_exists('xValue', $annotation) ? $annotation['xValue'] : ($annotation['xMax'] ?? null);
        $y1 = array_key_exists('yValue', $annotation) ? $annotation['yValue'] : ($annotation['yMin'] ?? null);
        $y2 = array_key_exists('yValue', $annotation) ? $annotation['yValue'] : ($annotation['yMax'] ?? null);

        return [
            $x1 === null ? 0.0 : self::coordinate($x, $x1, $path.'.xMin'),
            $y1 === null ? 0.0 : self::coordinate($y, $y1, $path.'.yMin'),
            $x2 === null ? 1.0 : self::coordinate($x, $x2, $path.'.xMax'),
            $y2 === null ? 1.0 : self::coordinate($y, $y2, $path.'.yMax'),
        ];
    }

    /** @param array<string,ChartScale> $axes @param array<string,string> $defaults */
    private static function boxCoordinates(array $annotation, array $axes, array $defaults, string $path): array
    {
        $x = self::axis($axes, $defaults, 'x', $annotation['xScaleID'] ?? null, $path.'.xScaleID');
        $y = self::axis($axes, $defaults, 'y', $annotation['yScaleID'] ?? null, $path.'.yScaleID');

        return [
            array_key_exists('xMin', $annotation) ? self::coordinate($x, $annotation['xMin'], $path.'.xMin') : 0.0,
            array_key_exists('yMin', $annotation) ? self::coordinate($y, $annotation['yMin'], $path.'.yMin') : 0.0,
            array_key_exists('xMax', $annotation) ? self::coordinate($x, $annotation['xMax'], $path.'.xMax') : 1.0,
            array_key_exists('yMax', $annotation) ? self::coordinate($y, $annotation['yMax'], $path.'.yMax') : 1.0,
        ];
    }

    /** @param array<string,ChartScale> $axes @param array<string,string> $defaults */
    private static function pointCoordinates(array $annotation, array $axes, array $defaults, string $path): array
    {
        $x = self::axis($axes, $defaults, 'x', $annotation['xScaleID'] ?? null, $path.'.xScaleID');
        $y = self::axis($axes, $defaults, 'y', $annotation['yScaleID'] ?? null, $path.'.yScaleID');
        $xMin = $annotation['xValue'] ?? $annotation['xMin'] ?? null;
        $xMax = $annotation['xValue'] ?? $annotation['xMax'] ?? null;
        $yMin = $annotation['yValue'] ?? $annotation['yMin'] ?? null;
        $yMax = $annotation['yValue'] ?? $annotation['yMax'] ?? null;
        $x1 = $xMin === null ? 0.5 : self::coordinate($x, $xMin, $path.'.xValue');
        $x2 = $xMax === null ? $x1 : self::coordinate($x, $xMax, $path.'.xMax');
        $y1 = $yMin === null ? 0.5 : self::coordinate($y, $yMin, $path.'.yValue');
        $y2 = $yMax === null ? $y1 : self::coordinate($y, $yMax, $path.'.yMax');

        return [$x1, $y1, $x2, $y2];
    }

    /** @param array<string,ChartScale> $axes @param array<string,string> $defaults */
    private static function axis(array $axes, array $defaults, ?string $dimension, mixed $id, string $path): ChartScale
    {
        $id ??= $dimension === null ? null : ($defaults[$dimension] ?? null);
        if (! is_string($id) || ! isset($axes[$id]) || ! $axes[$id] instanceof ChartScale) {
            throw new InvalidArgumentException("Unknown chart scale at $path.");
        }
        $axis = $axes[$id];
        if ($dimension !== null && $axis->axis !== $dimension) {
            throw new InvalidArgumentException("Chart scale $id at $path must be a $dimension axis.");
        }

        return $axis;
    }

    private static function coordinate(ChartScale $axis, mixed $value, string $path): float
    {
        $parsed = $axis->parse($value, $path);
        $fraction = $axis->fraction($parsed);
        if (! is_finite($fraction)) {
            throw new InvalidArgumentException("Invalid chart annotation coordinate at $path.");
        }
        if ($axis->type === 'category' && ($fraction < -1e-8 || $fraction > 1 + 1e-8)) {
            throw new InvalidArgumentException("Unknown category value at $path.");
        }

        return max(0.0, min(1.0, $fraction));
    }

    private static function label(mixed $value, string $path): array
    {
        if (! is_array($value)) {
            throw new InvalidArgumentException("$path must be an object.");
        }
        $allowed = ['display', 'content', 'position', 'color', 'font', 'backgroundColor', 'padding', 'borderColor', 'borderWidth', 'borderRadius'];
        foreach ($value as $key => $_) {
            if (! in_array($key, $allowed, true)) {
                throw new InvalidArgumentException("Unsupported chart annotation label option $path.$key.");
            }
        }
        if (($value['display'] ?? true) !== true) {
            if (($value['display'] ?? true) !== false) {
                throw new InvalidArgumentException("$path.display must be boolean.");
            }

            return ['display' => false];
        }
        if (! array_key_exists('content', $value)) {
            throw new InvalidArgumentException("$path.content is required when a label is displayed.");
        }
        $content = $value['content'];
        if (is_array($content)) {
            foreach ($content as $index => $line) {
                if (! is_string($line)) {
                    throw new InvalidArgumentException("{$path}.content[$index] must be text.");
                }
            }
            $content = implode("\n", $content);
        }
        ChartOptions::check($content, 'text', $path.'.content');
        $position = $value['position'] ?? 'center';
        $position = match ($position) {
            'start' => 0.0, 'center' => 0.5, 'end' => 1.0,
            default => throw new InvalidArgumentException("$path.position must be start, center or end."),
        };
        $color = $value['color'] ?? '#ffffff';
        ChartOptions::check($color, 'color', $path.'.color');
        $font = $value['font'] ?? [];
        if (! is_array($font)) {
            throw new InvalidArgumentException("$path.font must be an object.");
        }
        ChartOptions::check($font, [
            'size' => 'positive', 'family' => 'text', 'weight' => 'weight', 'style' => ['normal', 'italic', 'oblique'],
        ], $path.'.font');
        $background = $value['backgroundColor'] ?? null;
        if ($background !== null) {
            ChartOptions::check($background, 'ink', $path.'.backgroundColor');
        }
        $padding = $value['padding'] ?? 6;
        if (is_array($padding)) {
            ChartOptions::check($padding, array_fill_keys(['top', 'right', 'bottom', 'left'], 'length'), $path.'.padding');
        } else {
            ChartOptions::check($padding, 'length', $path.'.padding');
        }

        $result = [
            'text' => $content, 'position' => $position, 'color' => $color,
            'fontSize' => $font['size'] ?? 12, 'fontWeight' => $font['weight'] ?? 'normal',
            'fontFamily' => $font['family'] ?? 'sans-serif', 'fontStyle' => $font['style'] ?? 'normal', 'padding' => $padding,
        ];
        if ($background !== null) {
            $result['backgroundColor'] = $background;
        }
        if (isset($value['borderColor'])) {
            ChartOptions::check($value['borderColor'], 'color', $path.'.borderColor');
            $result['borderColor'] = $value['borderColor'];
        }
        if (isset($value['borderWidth'])) {
            ChartOptions::check($value['borderWidth'], 'length', $path.'.borderWidth');
            $result['borderWidth'] = $value['borderWidth'];
        }
        if (isset($value['borderRadius'])) {
            ChartOptions::check($value['borderRadius'], 'length', $path.'.borderRadius');
            $result['borderRadius'] = $value['borderRadius'];
        }

        return $result;
    }
}
