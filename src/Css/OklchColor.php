<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Css;

/** Convert a literal CSS oklch() color into an 8-bit sRGB CSS color. */
final class OklchColor
{
    public static function toCss(string $function): ?string
    {
        if (preg_match('/^\s*oklch\((.*)\)\s*$/is', $function, $matches) !== 1) {
            return null;
        }

        $body = preg_replace('~/\*.*?\*/~s', ' ', $matches[1]) ?? $matches[1];
        $parts = explode('/', $body, 2);
        $channels = preg_split('/\s+/', trim($parts[0]), 4);
        if ($channels === false || count($channels) !== 3) {
            return null;
        }

        $lightness = self::component($channels[0]);
        $chroma = self::component($channels[1], 0.4);
        $hue = self::hue($channels[2]);
        $alpha = self::component(trim($parts[1] ?? '1'));
        if ($lightness === null || $chroma === null || $hue === null || $alpha === null) {
            return null;
        }

        $rgb = self::toSrgb($lightness, max(0.0, $chroma), $hue);
        $hex = sprintf('#%02x%02x%02x', ...array_map(self::byte(...), $rgb));
        $opacity = self::byte($alpha);

        return $opacity === 255 ? $hex : $hex.sprintf('%02x', $opacity);
    }

    private static function byte(float $value): int
    {
        return (int) round(max(0.0, min(1.0, $value)) * 255);
    }

    // In CSS Color 4, 100% means 0.4 for chroma and 1 for lightness and alpha.
    private static function component(string $value, float $scale = 1.0): ?float
    {
        $parsed = self::number($value);
        if ($parsed === null) {
            return null;
        }

        [$number, $unit] = $parsed;

        return match ($unit) {
            '%' => $number / 100 * $scale,
            '' => $number,
            default => null,
        };
    }

    private static function hue(string $value): ?float
    {
        $parsed = self::number($value);
        if ($parsed === null) {
            return null;
        }

        [$number, $unit] = $parsed;

        return match ($unit) {
            'grad' => fmod($number, 400.0) * 0.9,
            'rad' => rad2deg(fmod($number, 2 * M_PI)),
            'turn' => fmod($number, 1.0) * 360,
            'deg', '' => fmod($number, 360.0),
            default => null,
        };
    }

    /** @return array{float, string}|null */
    private static function number(string $value): ?array
    {
        if (strcasecmp($value, 'none') === 0) {
            return [0.0, ''];
        }

        if (preg_match('/^([+-]?(?:\d*\.)?\d+(?:e[+-]?\d+)?)(%|deg|grad|rad|turn)?$/iD', $value, $matches) !== 1) {
            return null;
        }

        $number = (float) $matches[1];

        return is_finite($number) ? [$number, strtolower($matches[2] ?? '')] : null;
    }

    /**
     * Convert OKLab coordinates to gamma-encoded sRGB, clipping out-of-gamut
     * channels at the sRGB boundary.
     *
     * @return array{float, float, float}
     */
    private static function toSrgb(float $lightness, float $chroma, float $hue): array
    {
        if ($lightness <= 0.0) {
            return [0.0, 0.0, 0.0];
        }

        if ($lightness >= 1.0) {
            return [1.0, 1.0, 1.0];
        }

        $radians = deg2rad($hue);
        $a = $chroma * cos($radians);
        $b = $chroma * sin($radians);

        $l = $lightness + 0.3963377774 * $a + 0.2158037573 * $b;
        $m = $lightness - 0.1055613458 * $a - 0.0638541728 * $b;
        $s = $lightness - 0.0894841775 * $a - 1.2914855480 * $b;

        $l *= $l * $l;
        $m *= $m * $m;
        $s *= $s * $s;

        $red = 4.0767416621 * $l - 3.3077115913 * $m + 0.2309699292 * $s;
        $green = -1.2684380046 * $l + 2.6097574011 * $m - 0.3413193965 * $s;
        $blue = -0.0041960863 * $l - 0.7034186147 * $m + 1.7076147010 * $s;

        return array_map(static function (float $channel): float {
            if (is_nan($channel)) {
                return 0.0;
            }

            $channel = max(0.0, min(1.0, $channel));

            return $channel <= 0.0031308 ? 12.92 * $channel : 1.055 * ($channel ** (1 / 2.4)) - 0.055;
        }, [$red, $green, $blue]);
    }
}
