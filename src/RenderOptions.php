<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf;

use InvalidArgumentException;

final class RenderOptions
{
    public const UNITS_PER_INCH = ['px' => 96, 'mm' => 25.4, 'cm' => 2.54, 'in' => 1];

    public ?string $format = null;

    /** @var array{width: float, height: float, unit: string}|null */
    public ?array $paperSize = null;

    /** @var array{top: float, right: float, bottom: float, left: float, unit: string}|null */
    public ?array $margins = null;

    public bool $landscape = false;

    /** CSS @page size takes precedence unless explicitly disabled. */
    public ?bool $preferCssPageSize = null;

    public bool $precisePaperSize = false;

    public ?string $headerHtml = null;

    public ?string $footerHtml = null;

    public ?float $scale = null;

    public bool $tagged = false;

    /** @var list<array{family: string, path: string}> */
    public array $fonts = [];

    /** @return array{width: float, height: float, unit: string} */
    public static function parsePaperSize(string $size): array
    {
        $length = '(\d+(?:\.\d+)?|\.\d+)(mm|cm|in|px)';
        if (! preg_match('/\A\s*'.$length.'(?:\s*,\s*|\s+)'.$length.'\s*\z/', strtolower($size), $parts)) {
            throw new InvalidArgumentException('Use two paper dimensions such as "4in 6in" or "100mm,50mm".');
        }

        $width = (float) $parts[1];
        $height = (float) $parts[3];
        $unit = $parts[2];
        if ($unit !== $parts[4]) {
            $width /= self::UNITS_PER_INCH[$unit];
            $height /= self::UNITS_PER_INCH[$parts[4]];
            $unit = 'in';
        }

        return compact('width', 'height', 'unit');
    }

    public function validateDimensions(): void
    {
        if ($this->scale !== null && (! is_finite($this->scale) || $this->scale < 0.1 || $this->scale > 2)) {
            throw new InvalidArgumentException('Print scale must be between 0.1 and 2.');
        }

        foreach (['paperSize' => ['width', 'height'], 'margins' => ['top', 'right', 'bottom', 'left']] as $key => $sides) {
            $dimensions = $this->{$key};
            if ($dimensions === null) {
                continue;
            }

            $unit = $dimensions['unit'] ?? null;
            if (! is_string($unit) || ! isset(self::UNITS_PER_INCH[$unit])) {
                throw new InvalidArgumentException('Use px, in, mm or cm for dimensions.');
            }

            foreach ($sides as $side) {
                $value = $dimensions[$side] ?? null;
                if ((! is_int($value) && ! is_float($value)) || ! is_finite($value)
                    || $value < 0 || ($key === 'paperSize' && $value == 0)) {
                    throw new InvalidArgumentException('Paper dimensions must be positive and margins cannot be negative.');
                }
            }
        }
    }
}
