<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Charts;

use InvalidArgumentException;

/** The drawing commands available to an application-defined chart controller. */
final class ChartDrawing
{
    private const GEOMETRY = [
        'rect' => ['x' => 'number', 'y' => 'number', 'width' => 'length', 'height' => 'length'],
        'circle' => ['cx' => 'number', 'cy' => 'number', 'r' => 'length'],
        'line' => ['x1' => 'number', 'y1' => 'number', 'x2' => 'number', 'y2' => 'number'],
        'polygon' => ['points' => 'list'],
        'polyline' => ['points' => 'list'],
        'path' => ['d' => 'text'],
        'text' => ['x' => 'number', 'y' => 'number', 'text' => 'text'],
    ];

    public static function validate(array $drawing, string $path): void
    {
        ChartOptions::check($drawing, 'list', $path);
        if ($drawing === []) {
            throw new InvalidArgumentException("Expected at least one drawing command at $path.");
        }
        foreach ($drawing as $i => $shape) {
            $at = "{$path}[$i]";
            $type = $shape['type'] ?? null;
            if (! is_string($type) || ! isset(self::GEOMETRY[$type])) {
                throw new InvalidArgumentException("Unsupported drawing command at $at.type.");
            }
            $geometry = self::GEOMETRY[$type];
            $extra = match ($type) {
                'rect' => ['rx' => 'length'],
                'text' => ['anchor' => ['start', 'middle', 'end'], 'fontFamily' => 'text', 'fontSize' => 'positive', 'fontWeight' => 'weight'],
                default => [],
            };
            $style = ['type' => [$type], 'opacity' => 'fraction'];
            if ($type !== 'line') {
                $style['fill'] = $type === 'text' ? 'color' : 'ink';
            }
            if ($type !== 'text') {
                $style += ['stroke' => 'stroke', 'strokeWidth' => 'length', 'dash' => 'lengths'];
            }
            ChartOptions::check($shape, $geometry + $extra + $style, $at);
            if (count($shape['dash'] ?? []) > 64) {
                throw new InvalidArgumentException("Expected at most 64 dash lengths at $at.dash.");
            }
            foreach (array_diff_key($geometry, $shape) as $key => $_) {
                throw new InvalidArgumentException("Missing $at.$key.");
            }
            if ($type === 'path' && ! preg_match('/^\s*[Mm][\s,0-9.+eEMmLlHhVvCcSsQqTtAaZz-]+$/D', $shape['d'])) {
                throw new InvalidArgumentException("Invalid vector path at $at.d.");
            }
            if (isset($shape['points'])) {
                if (count($shape['points']) < ($type === 'polygon' ? 3 : 2)) {
                    throw new InvalidArgumentException("Too few points at $at.points.");
                }
                foreach ($shape['points'] as $j => $point) {
                    if (! is_array($point) || ! array_is_list($point) || count($point) !== 2) {
                        throw new InvalidArgumentException("Expected a coordinate pair at {$at}.points[$j].");
                    }
                    ChartOptions::check($point[0], 'number', "{$at}.points[$j][0]");
                    ChartOptions::check($point[1], 'number', "{$at}.points[$j][1]");
                }
            }
        }
    }
}
