<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf;

use JoDeveloper\LaravelPdf\Enums\PaperUnit;

final class PaperSize
{
    public function __construct(
        public readonly float $width,
        public readonly float $height,
        public readonly string $unit = 'mm',
    ) {}

    public static function make(float $width, float $height, PaperUnit|string $unit = PaperUnit::Millimeter): self
    {
        return new self($width, $height, $unit instanceof PaperUnit ? $unit->value : $unit);
    }

    public static function mm(float $width, float $height): self
    {
        return new self($width, $height, 'mm');
    }

    public static function cm(float $width, float $height): self
    {
        return new self($width, $height, 'cm');
    }

    public static function inches(float $width, float $height): self
    {
        return new self($width, $height, 'in');
    }

    public static function px(float $width, float $height): self
    {
        return new self($width, $height, 'px');
    }

    /** @return array{width: float, height: float, unit: string} */
    public function toArray(): array
    {
        return ['width' => $this->width, 'height' => $this->height, 'unit' => $this->unit];
    }
}
