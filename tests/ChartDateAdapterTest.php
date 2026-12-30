<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use InvalidArgumentException;
use JoDeveloper\LaravelPdf\Charts\CalendarDateAdapter;
use JoDeveloper\LaravelPdf\Charts\ChartTime;
use PHPUnit\Framework\TestCase;

final class ChartDateAdapterTest extends TestCase
{
    public function test_default_calendar_adapter_uses_utc_and_existing_display_formats(): void
    {
        $adapter = new CalendarDateAdapter;
        self::assertSame(1704067200000.0, ChartTime::parse('2024-01-01', [], '$.x', $adapter));
        self::assertSame('Jan 2024', $adapter->format(1704067200000, 'month', []));
        self::assertSame('2024-01-01', $adapter->format(1704067200000, 'day', ['displayFormats' => ['day' => 'yyyy-MM-dd']]));
    }

    public function test_named_timezone_preserves_explicit_offsets_and_dst_calendar_days(): void
    {
        $adapter = new CalendarDateAdapter('America/New_York');
        $start = ChartTime::parse('2024-03-10', ['time' => ['round' => 'day']], '$.x', $adapter);
        self::assertSame(1710046800000.0, $start);
        self::assertSame(
            1710129600000.0,
            $adapter->add($start, 'day', 1, []),
            'A local calendar day across the spring DST change is 23 elapsed hours.',
        );
        self::assertSame(82800000.0, $adapter->add($start, 'day', 1, []) - $start);
        self::assertSame('2024-03-11 00:00 -04:00', $adapter->format(
            $adapter->add($start, 'day', 1, []),
            'day',
            ['displayFormats' => ['day' => 'yyyy-MM-dd HH:mm XXX']],
        ));
        self::assertSame(
            1704067200000.0,
            ChartTime::parse('2024-01-01T01:00:00+01:00', [], '$.x', $adapter),
            'Explicit offsets identify an instant and are not interpreted in the named zone.',
        );
    }

    public function test_timezone_adapter_controls_rounding_and_tick_labels(): void
    {
        $adapter = new CalendarDateAdapter('America/New_York');
        $min = ChartTime::parse('2024-03-10', ['time' => ['round' => 'day']], '$.min', $adapter);
        $max = ChartTime::parse('2024-03-12', ['time' => ['round' => 'day']], '$.max', $adapter);
        $ticks = ChartTime::ticks(
            ['time' => ['unit' => 'day'], 'ticks' => ['stepSize' => 1]],
            $min,
            $max,
            [],
            10,
            $adapter,
        );
        self::assertSame(['Mar 10', 'Mar 11', 'Mar 12'], array_column($ticks, 1));
    }

    public function test_non_finite_adapter_results_are_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ChartTime::parse('anything', [], '$.x', new class extends CalendarDateAdapter
        {
            public function parse(mixed $value, array $time, string $path): float
            {
                return INF;
            }
        });
    }

    public function test_non_monotonic_adapter_add_is_rejected_without_an_incomplete_tick_list(): void
    {
        $this->expectExceptionMessage('must return a later timestamp');
        ChartTime::ticks(
            ['time' => ['unit' => 'day']],
            0,
            10 * 86400000,
            [],
            4,
            new class extends CalendarDateAdapter
            {
                public function add(float $milliseconds, string $unit, int $step, array $time): float
                {
                    return $milliseconds;
                }
            },
        );
    }
}
