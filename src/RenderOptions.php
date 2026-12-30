<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf;

use InvalidArgumentException;

final class RenderOptions
{
    public ?string $format = null;

    /** @var array{width: float, height: float, unit: string}|null */
    public ?array $paperSize = null;

    /** @var array{top: float, right: float, bottom: float, left: float, unit: string}|null */
    public ?array $margins = null;

    public bool $landscape = false;

    /** Whether CSS @page size takes precedence, or null for the renderer default. */
    public ?bool $preferCssPageSize = null;

    public int $width = 1280;

    public int $height = 800;

    public bool $fullPage = true;

    public ?string $waitForReady = null;

    public int $waitTimeout = 30000;

    public ?string $headerHtml = null;

    public ?string $footerHtml = null;

    public ?float $scale = null;

    public ?string $pageRanges = null;

    public bool $tagged = false;

    public bool $documentOutline = false;

    /** @var list<array{family: string, path: string}> */
    public array $fonts = [];

    public static function validateUrl(string $url): void
    {
        $parts = parse_url($url);

        if (! filter_var($url, FILTER_VALIDATE_URL) || ! isset($parts['host'])
            || ! in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)
            || isset($parts['user']) || isset($parts['pass'])) {
            throw new InvalidArgumentException('Expected an HTTP(S) URL without embedded credentials.');
        }
    }

    public function validateDimensions(): void
    {
        foreach (['paperSize' => ['width', 'height'], 'margins' => ['top', 'right', 'bottom', 'left']] as $key => $sides) {
            $dimensions = $this->{$key};
            if ($dimensions === null) {
                continue;
            }

            if (! in_array($dimensions['unit'] ?? null, ['px', 'in', 'mm', 'cm'], true)) {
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
