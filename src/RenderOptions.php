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

    public const PDF_STANDARDS = ['none', 'pdfa-2b', 'pdfa-2u', 'pdfa-2a', 'pdfa-3b', 'pdfa-3u', 'pdfa-3a', 'pdfua-1'];

    public const ATTACHMENT_RELATIONSHIPS = ['data', 'source', 'alternative', 'supplement', 'unspecified'];

    public ?string $pdfStandard = null;

    public ?string $lang = null;

    public ?string $title = null;

    public ?string $author = null;

    public ?string $creationDate = null;

    /** @var list<array{name: string, bytes: string, mime: string, relationship: string, description: string}> */
    public array $attachments = [];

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

    public function validateMetadata(): void
    {
        if ($this->pdfStandard !== null && ! in_array($this->pdfStandard, self::PDF_STANDARDS, true)) {
            throw new InvalidArgumentException('Unknown PDF standard. Use none, pdfa-2b, pdfa-2u, pdfa-2a, pdfa-3b, pdfa-3u, pdfa-3a or pdfua-1.');
        }

        if ($this->lang !== null && ! preg_match('/\A[A-Za-z]{2,8}(?:-[A-Za-z0-9]{1,8})*\z/', $this->lang)) {
            throw new InvalidArgumentException('Use a BCP-47 language tag such as en or de-DE.');
        }

        if ($this->creationDate !== null
            && ! preg_match('/\A\d{4}-\d{2}-\d{2}[Tt ]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:?\d{2})?\z/', $this->creationDate)) {
            throw new InvalidArgumentException('Use an ISO-8601 creation date such as 2026-12-31T10:00:00Z.');
        }

        $bytes = 0;
        foreach ($this->attachments as $attachment) {
            if (! is_string($attachment['name'] ?? null) || trim($attachment['name']) === ''
                || ! is_string($attachment['mime'] ?? null) || trim($attachment['mime']) === ''
                || ! in_array($attachment['relationship'] ?? null, self::ATTACHMENT_RELATIONSHIPS, true)
                || ! is_string($attachment['description'] ?? null) || ! is_string($attachment['bytes'] ?? null)) {
                throw new InvalidArgumentException('Invalid PDF attachment.');
            }
            $bytes += strlen($attachment['bytes']);
        }
        if (count($this->attachments) > 256 || $bytes > 16_777_216) {
            throw new InvalidArgumentException('PDF attachments exceed the 16 MiB document limit.');
        }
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
