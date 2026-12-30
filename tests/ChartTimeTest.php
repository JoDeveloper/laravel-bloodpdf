<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use InvalidArgumentException;
use JoDeveloper\LaravelPdf\Charts\ChartTime;
use PHPUnit\Framework\TestCase;

final class ChartTimeTest extends TestCase
{
    public function test_parses_iso_dates_as_utc_and_preserves_explicit_offsets(): void
    {
        self::assertSame(1704067200000.0, ChartTime::parse('2024-01-01', [], '$.data[0].x'));
        self::assertSame(1704112496123.0, ChartTime::parse('2024-01-01T14:34:56.123+02:00', [], '$.data[0].x'));
        self::assertSame(1704112496123.0, ChartTime::parse('2024-01-01T12:34:56.123Z', [], '$.data[0].x'));
    }

    public function test_parses_milliseconds_and_rounds_to_calendar_units(): void
    {
        $value = 1704112496123.0;
        self::assertSame($value, ChartTime::parse($value, [], '$.x'));
        self::assertSame(1704067200000.0, ChartTime::parse($value, ['time' => ['round' => 'day']], '$.x'));
        self::assertSame(1704067200000.0, ChartTime::parse($value, ['time' => ['round' => 'week', 'isoWeekday' => 1]], '$.x'));
        self::assertSame(1706745600000.0, ChartTime::parse('2024-02-29T20:00:00Z', ['time' => ['round' => 'month']], '$.x'));
        self::assertSame($value, ChartTime::parse($value, ['time' => ['round' => false]], '$.x'));
    }

    public function test_preserves_fractional_milliseconds_before_the_epoch(): void
    {
        self::assertSame(-500.0, ChartTime::parse('1969-12-31T23:59:59.500Z', [], '$.x'));

        $ticks = ChartTime::ticks(
            ['time' => ['unit' => 'millisecond'], 'ticks' => ['stepSize' => 1000]],
            -500.0,
            500.0,
            [],
            10,
        );
        self::assertSame(['23:59:59.500', '00:00:00.500'], array_column($ticks, 1));
    }

    public function test_week_rounding_accepts_sunday_and_monday_starts(): void
    {
        $date = '2024-01-03T20:00:00Z';
        self::assertSame(
            ChartTime::parse('2023-12-31', [], '$.x'),
            ChartTime::parse($date, ['time' => ['round' => 'week', 'isoWeekday' => false]], '$.x'),
        );
        self::assertSame(
            ChartTime::parse('2024-01-01', [], '$.x'),
            ChartTime::parse($date, ['time' => ['round' => 'week', 'isoWeekday' => true]], '$.x'),
        );
    }

    public function test_parser_accepts_date_fns_style_format_and_rejects_bad_values(): void
    {
        self::assertSame(
            1706659200000.0,
            ChartTime::parse('01/31/2024', ['time' => ['parser' => 'MM/dd/yyyy']], '$.data[1].x'),
        );
        self::assertSame(
            1706659200000.0,
            ChartTime::parse('2024-01-31 00:00:00', ['time' => ['parser' => 'yyyy-MM-dd HH:mm:ss']], '$.data[2].x'),
        );
        self::assertSame(
            1706659200000.0,
            ChartTime::parse('on 01/31/2024', ['time' => ['parser' => '[on] MM/dd/yyyy']], '$.data[3].x'),
        );

        foreach (['2024-02-30', 'next monday', 'not-a-date', INF, "\xff"] as $value) {
            try {
                ChartTime::parse($value, [], '$.data.bad');
                self::fail('Invalid time value was accepted.');
            } catch (InvalidArgumentException $exception) {
                self::assertStringContainsString('$.data.bad', $exception->getMessage());
            }
        }
    }

    public function test_ticks_use_calendar_boundaries_and_display_formats(): void
    {
        $min = ChartTime::parse('2024-01-31', [], '$.min');
        $max = ChartTime::parse('2024-05-02', [], '$.max');
        $ticks = ChartTime::ticks([
            'time' => ['unit' => 'month', 'displayFormats' => ['month' => 'MMM yyyy']],
        ], $min, $max, [], 12);

        self::assertSame(['Feb 2024', 'Mar 2024', 'Apr 2024', 'May 2024'], array_column($ticks, 1));
        self::assertSame(
            [
                ChartTime::parse('2024-02-01', [], '$.x'),
                ChartTime::parse('2024-03-01', [], '$.x'),
                ChartTime::parse('2024-04-01', [], '$.x'),
                ChartTime::parse('2024-05-01', [], '$.x'),
            ],
            array_column($ticks, 0),
        );
    }

    public function test_ticks_honor_iso_weekday_step_size_and_source_values(): void
    {
        $min = ChartTime::parse('2024-01-01', [], '$.min');
        $max = ChartTime::parse('2024-02-01', [], '$.max');
        $weekly = ChartTime::ticks([
            'time' => ['unit' => 'week', 'isoWeekday' => 0],
            'ticks' => ['stepSize' => 2],
        ], $min, $max, [], 20);
        self::assertSame('Jan 14', $weekly[0][1]);
        self::assertSame('Jan 28', $weekly[1][1]);

        $values = [
            ChartTime::parse('2024-01-03', [], '$.x'),
            ChartTime::parse('2024-01-01', [], '$.x'),
            ChartTime::parse('2024-01-03', [], '$.x'),
        ];
        $data = ChartTime::ticks(['ticks' => ['source' => 'data']], $min, $max, $values, 20);
        self::assertSame(['Jan 1', 'Jan 3'], array_column($data, 1));
        self::assertCount(2, ChartTime::ticks(['ticks' => ['source' => 'labels']], $min, $max, $values, 20));
    }

    public function test_ticks_select_minimum_unit_and_quarter_labels(): void
    {
        $min = ChartTime::parse('2024-01-01', [], '$.min');
        $max = ChartTime::parse('2024-01-10', [], '$.max');
        $ticks = ChartTime::ticks(['time' => ['minUnit' => 'day']], $min, $max, [], 20);
        self::assertSame('Jan 1', $ticks[0][1]);
        self::assertSame('Jan 10', $ticks[count($ticks) - 1][1]);

        $quarters = ChartTime::ticks(['time' => ['unit' => 'quarter']], $min, ChartTime::parse('2025-01-01', [], '$.max'), [], 20);
        self::assertSame(['Q1 2024', 'Q2 2024', 'Q3 2024', 'Q4 2024', 'Q1 2025'], array_column($quarters, 1));
    }

    public function test_invalid_tick_configuration_has_a_precise_error(): void
    {
        $this->expectExceptionMessage('time.unit');
        ChartTime::ticks(['time' => ['unit' => 'fortnight']], 0, 1000, [], 10);
    }

    public function test_rejects_pathological_tick_steps(): void
    {
        $this->expectExceptionMessage('stepSize');
        ChartTime::ticks(['ticks' => ['stepSize' => 1_000_001]], 0, 1000, [], 10);
    }
}
