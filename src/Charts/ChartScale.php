<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Charts;

use InvalidArgumentException;

/** Resolve one scale independently of the other axes sharing the plot. */
final class ChartScale
{
    public readonly string $type;

    private array $values = [];

    private array $ticks = [];

    private array $times = [];

    private float $low;

    private float $high;

    private float $padding = 0;

    public bool $bars = false;

    public bool $offset = false;

    public bool $stacked = false;

    public function __construct(
        public readonly string $id,
        public readonly string $axis,
        public readonly array $options,
        string $defaultType,
        private array $labels,
        private readonly ?ChartDateAdapter $adapter = null,
    ) {
        $this->type = $options['type'] ?? $defaultType;
        if ($this->type === 'category') {
            $this->labels = array_map('strval', $this->labels);
        }
    }

    public function parse(mixed $value, string $path, ?int $index = null): float
    {
        if ($this->type === 'category') {
            ChartOptions::check($value, 'label', $path);
            if ($index !== null && ($this->labels[$index] ?? null) === (string) $value) {
                return (float) $index;
            }
            $key = array_search((string) $value, $this->labels, true);
            if ($key === false) {
                $key = count($this->labels);
                $this->labels[] = (string) $value;
            }

            return (float) $key;
        }
        if ($this->isTime()) {
            return ChartTime::parse($value, $this->options, $path, $this->adapter);
        }
        if (! is_numeric($value) || ! is_finite((float) $value)) {
            throw new InvalidArgumentException("Expected a finite number at $path.");
        }
        if ($this->type === 'logarithmic' && $value <= 0) {
            throw new InvalidArgumentException("Expected a positive value on the logarithmic scale at $path.");
        }

        return (float) $value;
    }

    public function include(float $value): void
    {
        if (! is_finite($value)) {
            throw new InvalidArgumentException("Non-finite total on scale $this->id.");
        }
        $this->values[] = $value;
    }

    public function hasValues(): bool
    {
        return $this->values !== [];
    }

    public function resolve(int $span): void
    {
        $options = $this->options;
        $ticks = $options['ticks'] ?? [];
        foreach (['count', 'maxTicksLimit'] as $name) {
            if (isset($ticks[$name]) && ($ticks[$name] < 2 || $ticks[$name] > 512)) {
                throw new InvalidArgumentException("options.scales.$this->id.ticks.$name must be between 2 and 512.");
            }
        }
        $limit = max(2, min(512, $ticks['maxTicksLimit'] ?? (int) ($span / ($this->axis === 'x' ? 72 : 42))));
        if (! ($ticks['autoSkip'] ?? true) || isset($ticks['stepSize'])) {
            $limit = $ticks['maxTicksLimit'] ?? 512;
        }
        $bounds = [];
        foreach (['min', 'max', 'suggestedMin', 'suggestedMax'] as $name) {
            if (isset($options[$name])) {
                $input = $options[$name];
                $bounds[$name] = $this->type === 'category' && is_int($input) ? $input : $this->parse($input, "options.scales.$this->id.$name");
            }
        }
        if (isset($bounds['min'], $bounds['max']) && $bounds['min'] >= $bounds['max']) {
            throw new InvalidArgumentException("Scale $this->id.max must exceed its minimum.");
        }
        $values = $this->values ?: [$this->type === 'logarithmic' ? 1 : 0];
        sort($values, SORT_NUMERIC);
        $values = array_values(array_unique($values, SORT_REGULAR));
        $lo = min($values[0], $bounds['suggestedMin'] ?? INF);
        $hi = max(end($values), $bounds['suggestedMax'] ?? -INF);
        if ($this->type === 'category') {
            $lo = 0;
            $hi = max(0, count($this->labels) - 1);
        } elseif ($this->type === 'linear' && ($options['beginAtZero'] ?? ($this->bars || $this->stacked))) {
            $lo = min($lo, 0);
            $hi = max($hi, 0);
        }
        if ($this->type === 'linear' && isset($options['grace'])) {
            $extra = $options['grace'];
            if (is_string($extra)) {
                $extra = (float) $extra * ($hi - $lo) / 200;
            }
            $zero = $options['beginAtZero'] ?? ($this->bars || $this->stacked);
            $lo -= $zero && $lo == 0 ? 0 : $extra;
            $hi += $zero && $hi == 0 ? 0 : $extra;
        }
        $lo = $bounds['min'] ?? $lo;
        $hi = $bounds['max'] ?? $hi;
        if ($hi <= $lo) {
            $delta = $this->isTime() ? 86400000 : max(1, abs($lo) * 0.05);
            if (! isset($bounds['min'])) {
                $lo = $this->type === 'logarithmic' ? $hi / 10 : $hi - $delta;
            }
            if (! isset($bounds['max'])) {
                $hi = $this->type === 'logarithmic' ? max($lo, $hi) * 10 : max($lo, $hi) + $delta;
            }
        }
        if ($this->type === 'category') {
            foreach ($this->labels as $i => $label) {
                if ($i >= $lo && $i <= $hi) {
                    $this->ticks[] = [$i, $label];
                }
            }
        } elseif ($this->type === 'logarithmic') {
            $lo = isset($bounds['min']) ? $lo : 10 ** floor(log10($lo));
            $hi = isset($bounds['max']) ? $hi : 10 ** ceil(log10($hi));
            if ($lo <= 0 || ! is_finite($hi)) {
                throw new InvalidArgumentException("Invalid logarithmic range on scale $this->id.");
            }
            $this->ticks = [[$lo, self::label($lo)]];
            for ($i = (int) floor(log10($lo)) + 1; $i < ceil(log10($hi)); $i++) {
                $this->ticks[] = [10 ** $i, self::label(10 ** $i)];
            }
            $this->ticks[] = [$hi, self::label($hi)];
        } elseif ($this->isTime()) {
            if ($this->type === 'timeseries') {
                $this->times = array_values(array_filter($values, fn ($v) => $v > $lo && $v < $hi));
                array_unshift($this->times, $lo);
                $this->times[] = $hi;
                $options['ticks']['source'] ??= 'data';
            }
            if (($ticks['source'] ?? 'auto') === 'labels') {
                $values = [];
                foreach ($this->labels as $j => $label) {
                    $values[] = $this->parse($label, "data.labels[$j]");
                }
            }
            $this->ticks = ChartTime::ticks($options, $lo, $hi, $values, $limit, $this->adapter);
        } else {
            $step = $ticks['stepSize'] ?? null;
            if ($step === null) {
                $target = ($hi - $lo) / max(1, ($ticks['count'] ?? $limit) - 1);
                $unit = 10 ** floor(log10($target));
                foreach ([1, 2, 2.5, 5, 10] as $factor) {
                    $step = $factor * $unit;
                    if ($step >= $target) {
                        break;
                    }
                }
                if (isset($ticks['count'])) {
                    $step = $target;
                } elseif (isset($ticks['precision'])) {
                    $precision = 10 ** min($ticks['precision'], 15);
                    $step = ceil($step * $precision) / $precision;
                }
            }
            if (! is_finite($step) || $step <= 0 || ($hi - $lo) / $step > 511) {
                throw new InvalidArgumentException("Invalid tick interval on scale $this->id.");
            }
            if (! isset($bounds['min']) && ! isset($ticks['count'])) {
                $lo = floor($lo / $step) * $step;
            }
            if (! isset($bounds['max']) && ! isset($ticks['count'])) {
                $hi = ceil($hi / $step) * $step;
            }
            for ($i = 0; $i < 512 && $lo + $i * $step <= $hi + $step * 1e-8; $i++) {
                $n = $lo + $i * $step;
                $this->ticks[] = [$n, self::label(abs($n) < $step * 1e-8 ? 0 : $n)];
            }
        }
        $this->low = $this->transform($lo);
        $this->high = $this->transform($hi);
        if (! is_finite($this->high - $this->low) || $this->high <= $this->low) {
            throw new InvalidArgumentException("Invalid range on scale $this->id.");
        }
        if ($options['offset'] ?? $this->offset) {
            $this->padding = $this->spacing() / 2;
        }
        if (($ticks['autoSkip'] ?? true) && count($this->ticks) > $limit && ! isset($ticks['stepSize']) && ! isset($ticks['count'])) {
            $last = count($this->ticks) - 1;
            $this->ticks = array_map(fn ($i) => $this->ticks[(int) round($last * $i / ($limit - 1))], range(0, $limit - 1));
        }
    }

    public function spacing(): float
    {
        if ($this->type === 'category') {
            return 1 / (($this->high - $this->low) * (1 + 2 * $this->padding));
        }
        $previous = null;
        $gap = 1;
        $values = $this->values;
        sort($values, SORT_NUMERIC);
        foreach ($values as $value) {
            $at = $this->fraction($value);
            if ($previous !== null && $at !== $previous) {
                $gap = min($gap, abs($at - $previous));
            }
            $previous = $at;
        }

        return $gap;
    }

    public function fraction(float $value): float
    {
        $range = $this->high - $this->low;
        $at = ($this->transform($value) - $this->low) / $range;
        $at = ($at + $this->padding) / (1 + 2 * $this->padding);

        $invert = $this->axis === 'y' && $this->type === 'category';

        return ($this->options['reverse'] ?? false) !== $invert ? 1 - $at : $at;
    }

    private function transform(float $value): float
    {
        if ($this->type === 'logarithmic') {
            return log10($value);
        }
        if ($this->times === []) {
            return $value;
        }
        $lo = 0;
        $hi = count($this->times) - 1;
        while ($hi - $lo > 1) {
            $mid = intdiv($lo + $hi, 2);
            if ($this->times[$mid] > $value) {
                $hi = $mid;
            } else {
                $lo = $mid;
            }
        }

        return $lo + ($value - $this->times[$lo]) / ($this->times[$hi] - $this->times[$lo]);
    }

    public function ticks(): array
    {
        $ticks = [];
        foreach ($this->ticks as [$value, $text]) {
            $at = $this->fraction($value);
            if ($at >= -1e-8 && $at <= 1 + 1e-8) {
                $ticks[] = ['at' => max(0, min(1, $at)), 'label' => (string) $text];
            }
        }

        return $ticks;
    }

    private function isTime(): bool
    {
        return in_array($this->type, ['time', 'timeseries'], true);
    }

    private static function label(float $n): string
    {
        return sprintf('%.12g', $n);
    }
}
