<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Charts;

use InvalidArgumentException;

/** Resolve Chart.js time values through a PHP calendar adapter. */
final class ChartTime
{
    /** @var array<string, int> */
    private const UNITS = [
        'millisecond' => 0, 'second' => 1, 'minute' => 2, 'hour' => 3, 'day' => 4,
        'week' => 5, 'month' => 6, 'quarter' => 7, 'year' => 8,
    ];

    /** @var array<string, float> */
    private const UNIT_MILLISECONDS = [
        'millisecond' => 1.0, 'second' => 1_000.0, 'minute' => 60_000.0,
        'hour' => 3_600_000.0, 'day' => 86_400_000.0, 'week' => 604_800_000.0,
        'month' => 2_629_800_000.0, 'quarter' => 7_889_400_000.0, 'year' => 31_556_952_000.0,
    ];

    private static ?CalendarDateAdapter $defaultAdapter = null;

    /** @param array<string,mixed> $scale */
    public static function parse(mixed $value, array $scale, string $path, ?ChartDateAdapter $adapter = null): float
    {
        $adapter ??= self::defaultAdapter();
        $time = self::timeOptions($scale, $path);
        try {
            $milliseconds = self::adapterMilliseconds($adapter->parse($value, $time, $path), $path);
        } catch (InvalidArgumentException $exception) {
            throw $exception;
        } catch (\Throwable $exception) {
            throw new InvalidArgumentException("Date adapter failed to parse $path.", 0, $exception);
        }
        $round = $time['round'] ?? null;
        if ($round === null || $round === false) {
            return $milliseconds;
        }
        $unit = self::unit($round, $path.'.time.round');

        return self::adapterStartOf($adapter, $milliseconds, $unit, $time);
    }

    /**
     * @param  array<string,mixed>  $scale
     * @param  array<int,float|int>  $values
     * @return list<array{0:float,1:string}>
     */
    public static function ticks(array $scale, float $min, float $max, array $values, int $limit = 11, ?ChartDateAdapter $adapter = null): array
    {
        if (! is_finite($min) || ! is_finite($max) || $max < $min) {
            throw new InvalidArgumentException('Time scale bounds must be finite and ordered.');
        }
        $adapter ??= self::defaultAdapter();
        $limit = max(1, min(4096, $limit));
        $time = self::timeOptions($scale, 'Time scale');
        $unit = self::unit($time['unit'] ?? null, 'time.unit');
        $minUnit = self::unit($time['minUnit'] ?? 'millisecond', 'time.minUnit');
        if (self::UNITS[$minUnit] > self::UNITS[$unit ?? $minUnit] && $unit !== null) {
            throw new InvalidArgumentException('time.minUnit cannot be larger than time.unit.');
        }
        $ticks = $scale['ticks'] ?? [];
        if (! is_array($ticks)) {
            throw new InvalidArgumentException('Time scale ticks must be an object.');
        }
        $source = $ticks['source'] ?? 'auto';
        if (! in_array($source, ['auto', 'data', 'labels'], true)) {
            throw new InvalidArgumentException('options.scales.time.ticks.source must be auto, data or labels.');
        }
        $sourceValues = self::uniqueValues($values, $min, $max);
        if ($source !== 'auto') {
            return self::labelValues($sourceValues, $time, $unit ?? self::chooseUnit($min, $max, $limit, $minUnit), $limit, $adapter);
        }

        $unit ??= self::chooseUnit($min, $max, $limit, $minUnit);
        $step = self::positiveStep($ticks['stepSize'] ?? null) ?? 1;
        while (! array_key_exists('stepSize', $ticks)
            && self::tickCount($min, $max, $unit, $step, $time, $adapter, $limit) > $limit
            && $step < 1_000_000) {
            $step = self::nextStep($step);
        }
        $cursor = self::adapterStartOf($adapter, $min, $unit, $time);
        $result = [];
        $guard = 0;
        while ($guard++ < min(4096, $limit + 1)) {
            $stamp = $cursor;
            if ($stamp >= $min - 0.5 && $stamp <= $max + 0.5) {
                $result[] = [$stamp, self::formatMilliseconds($stamp, $unit, $time, $adapter)];
            }
            if ($stamp > $max || count($result) >= $limit) {
                break;
            }
            $next = self::adapterAdd($adapter, $cursor, $unit, $step, $time);
            if ($next <= $cursor) {
                throw new InvalidArgumentException("Date adapter add('$unit') must return a later timestamp.");
            }
            $cursor = $next;
        }
        if ($result === []) {
            $result[] = [$min, self::formatMilliseconds($min, $unit, $time, $adapter)];
        }

        return $result;
    }

    private static function defaultAdapter(): CalendarDateAdapter
    {
        return self::$defaultAdapter ??= new CalendarDateAdapter;
    }

    /** @param array<string,mixed> $scale */
    private static function timeOptions(array $scale, string $path): array
    {
        $time = $scale['time'] ?? [];
        if (! is_array($time)) {
            throw new InvalidArgumentException($path.'.time must be an object.');
        }

        return $time;
    }

    private static function adapterMilliseconds(mixed $value, string $path): float
    {
        if ((! is_int($value) && ! is_float($value)) || ! is_finite((float) $value) || abs((float) $value) > 8.64e15) {
            throw new InvalidArgumentException($path.' date adapter must return a finite Unix millisecond timestamp.');
        }

        return (float) $value;
    }

    private static function adapterStartOf(ChartDateAdapter $adapter, float $milliseconds, string $unit, array $time): float
    {
        try {
            $value = $adapter->startOf($milliseconds, $unit, $time);
        } catch (\Throwable $exception) {
            throw new InvalidArgumentException("Date adapter failed to start '$unit'.", 0, $exception);
        }

        return self::adapterMilliseconds($value, 'Date adapter startOf');
    }

    private static function adapterAdd(ChartDateAdapter $adapter, float $milliseconds, string $unit, int $step, array $time): float
    {
        try {
            $value = $adapter->add($milliseconds, $unit, $step, $time);
        } catch (\Throwable $exception) {
            throw new InvalidArgumentException("Date adapter failed to add '$unit'.", 0, $exception);
        }

        return self::adapterMilliseconds($value, 'Date adapter add');
    }

    private static function formatMilliseconds(float $milliseconds, string $unit, array $time, ChartDateAdapter $adapter): string
    {
        try {
            $label = $adapter->format($milliseconds, $unit, $time);
        } catch (\Throwable $exception) {
            throw new InvalidArgumentException('Date adapter failed to format a time tick.', 0, $exception);
        }
        if (strlen($label) > 4096 || preg_match('/[\x00-\x1f\x{fffe}\x{ffff}]/u', $label) !== 0) {
            throw new InvalidArgumentException('Date adapter returned an invalid tick label.');
        }

        return $label;
    }

    private static function unit(mixed $unit, string $path): ?string
    {
        if ($unit === null) {
            return null;
        }
        if (! is_string($unit) || ! isset(self::UNITS[$unit])) {
            throw new InvalidArgumentException($path.' must be one of '.implode(', ', array_keys(self::UNITS)).'.');
        }

        return $unit;
    }

    private static function chooseUnit(float $min, float $max, int $limit, string $minUnit): string
    {
        $span = max(1.0, $max - $min);
        foreach (array_keys(self::UNITS) as $candidate) {
            if (self::UNITS[$candidate] >= self::UNITS[$minUnit]
                && $span / self::UNIT_MILLISECONDS[$candidate] <= max(1, $limit)) {
                return $candidate;
            }
        }

        return 'year';
    }

    /** @return list<float> */
    private static function uniqueValues(array $values, float $min, float $max): array
    {
        $unique = [];
        foreach ($values as $value) {
            if ((is_int($value) || is_float($value)) && is_finite((float) $value) && $value >= $min && $value <= $max) {
                $unique[(string) (float) $value] = (float) $value;
            }
        }
        $result = array_values($unique);
        sort($result, SORT_NUMERIC);

        return $result;
    }

    /** @return list<array{0:float,1:string}> */
    private static function labelValues(array $values, array $time, string $unit, int $limit, ChartDateAdapter $adapter): array
    {
        if (count($values) > $limit) {
            $stride = (int) ceil(count($values) / $limit);
            $values = array_values(array_filter($values, static fn (float $_, int $i): bool => $i % $stride === 0, ARRAY_FILTER_USE_BOTH));
        }
        $result = [];
        foreach ($values as $value) {
            $result[] = [$value, self::formatMilliseconds($value, $unit, $time, $adapter)];
        }

        return $result;
    }

    private static function positiveStep(mixed $value): ?int
    {
        if ($value === null) {
            return null;
        }
        if ((! is_int($value) && ! is_float($value)) || ! is_finite((float) $value) || $value <= 0
            || floor((float) $value) !== (float) $value || (float) $value > 1_000_000) {
            throw new InvalidArgumentException('Time scale ticks.stepSize must be a positive integer no larger than 1000000.');
        }

        return (int) $value;
    }

    private static function nextStep(int $step): int
    {
        $power = 10 ** floor(log10(max(1, $step)));
        $normalized = $step / $power;
        $next = $normalized <= 1 ? 2 : ($normalized <= 2 ? 5 : 10);

        return (int) max($step + 1, $next * $power);
    }

    private static function tickCount(float $min, float $max, string $unit, int $step, array $time, ChartDateAdapter $adapter, int $limit): int
    {
        $cursor = self::adapterStartOf($adapter, $min, $unit, $time);
        $count = 0;
        $cap = min(4096, max(1, $limit) + 1);
        while ($cursor <= $max && $count < $cap) {
            $next = self::adapterAdd($adapter, $cursor, $unit, $step, $time);
            if ($next <= $cursor) {
                throw new InvalidArgumentException("Date adapter add('$unit') must return a later timestamp.");
            }
            $cursor = $next;
            $count++;
        }

        return $count;
    }
}
