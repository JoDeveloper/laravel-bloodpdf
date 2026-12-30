<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Charts;

use InvalidArgumentException;

/** Validated local paints. Only the compiler may generate SVG references. */
final class ChartPaint
{
    private const PATTERNS = ['diagonal', 'crosshatch', 'dots', 'horizontal', 'vertical', 'grid', 'checkerboard'];

    public static function validate(array $paint, string $path): void
    {
        $type = $paint['type'] ?? null;
        if ($type === 'pattern') {
            if (array_key_exists('image', $paint)) {
                ChartImage::normalize($paint, $path);

                return;
            }
            ChartOptions::check($paint, [
                'type' => ['pattern'], 'motif' => self::PATTERNS, 'color' => 'color', 'backgroundColor' => 'color',
                'size' => 'positive', 'width' => 'positive',
            ], $path);
            $size = $paint['size'] ?? 12;
            if (! isset($paint['motif'], $paint['color']) || $size < 4 || $size > 512 || ($paint['width'] ?? 1) < 0.25 || ($paint['width'] ?? 1) > $size / 2) {
                throw new InvalidArgumentException("Expected a motif, color, tile size of 4 to 512 and width up to half the tile at $path.");
            }

            return;
        }

        $fields = match ($type) {
            'linear' => ['x1', 'y1', 'x2', 'y2'],
            'radial' => ['cx', 'cy', 'fx', 'fy', 'r'],
            default => throw new InvalidArgumentException("Expected a linear, radial or pattern paint at $path."),
        };
        ChartOptions::check($paint, ['type' => [$type], 'stops' => 'list'] + array_fill_keys($fields, 'fraction'), $path);
        if ($type === 'linear' && ($paint['x1'] ?? 0) == ($paint['x2'] ?? 0) && ($paint['y1'] ?? 0) == ($paint['y2'] ?? 1)) {
            throw new InvalidArgumentException("Gradient endpoints must differ at $path.");
        }
        if ($type === 'radial' && ($paint['r'] ?? 0.5) <= 0) {
            throw new InvalidArgumentException("Expected a positive gradient radius at $path.r.");
        }
        $stops = $paint['stops'] ?? [];
        if (count($stops) < 2 || count($stops) > 64) {
            throw new InvalidArgumentException("Expected 2 to 64 gradient stops at $path.stops.");
        }
        $last = 0;
        foreach ($stops as $index => $stop) {
            ChartOptions::check($stop, ['offset' => 'fraction', 'color' => 'color', 'opacity' => 'fraction'], "{$path}.stops[$index]");
            if (! isset($stop['offset'], $stop['color']) || $stop['offset'] < $last) {
                throw new InvalidArgumentException("Expected a color and ascending offset at {$path}.stops[$index].");
            }
            $last = $stop['offset'];
        }
    }

    /** Deduplicate shared paints after validation and before encoding the worker request. */
    public static function compile(array &$option, int $width, int $height): void
    {
        $paints = [];
        self::replace($option, $paints, $width, $height);
        if ($paints !== []) {
            $option['paints'] = array_values($paints);
        }
    }

    private static function replace(array &$settings, array &$paints, int $width, int $height): void
    {
        foreach ($settings as &$value) {
            if (! is_array($value)) {
                continue;
            }
            if (! isset($value['motif']) && ! isset($value['stops']) && ! isset($value['image'])) {
                self::replace($value, $paints, $width, $height);

                continue;
            }
            if (isset($value['image'])) {
                $value = ChartImage::normalize($value, 'pattern');
                $repeat = $value['repeat'];
                $repeatX = $repeat === 'repeat' || $repeat === 'repeat-x';
                $repeatY = $repeat === 'repeat' || $repeat === 'repeat-y';
                $tileWidth = $repeatX ? $value['width'] : $width;
                $tileHeight = $repeatY ? $value['height'] : $height;
                // Keep the aspect ratio when a small texture would exceed the tile budget.
                $factor = 1;
                while (ceil($width / ($tileWidth * $factor)) * ceil($height / ($tileHeight * $factor)) > 4096) {
                    $factor++;
                }
                $value['width'] *= $factor;
                $value['height'] *= $factor;
                $value['tileWidth'] = $repeatX ? $value['width'] : $width;
                $value['tileHeight'] = $repeatY ? $value['height'] : $height;
            } elseif ($value['type'] === 'pattern') {
                // Blood skips SVG regions above 4096 tiles. Size a tile for
                // the entire canvas so a large filled area stays visible.
                $size = $value['size'] ?? 12;
                while (ceil($width / $size) * ceil($height / $size) > 4096) {
                    $size = floor($size) + 1;
                }
                $value['size'] = $size;
            }
            $id = 'bp-'.substr(hash('sha256', json_encode($value, JSON_THROW_ON_ERROR)), 0, 20);
            $paints[$id] ??= ['id' => $id] + $value;
            if (count($paints) > 64) {
                throw new InvalidArgumentException('Charts support at most 64 different paints.');
            }
            $value = "url(#$id)";
        }
    }
}
