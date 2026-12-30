<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Charts;

/**
 * PHP implementation of the date operations needed by a static time scale.
 *
 * An adapter always exchanges Unix milliseconds with the chart layer. This
 * keeps the native Blood worker independent of time-zone databases and PHP
 * date libraries while allowing an application to provide its own calendar.
 */
interface ChartDateAdapter
{
    /** Convert an input value to Unix milliseconds. */
    public function parse(mixed $value, array $time, string $path): float|int;

    /** Format Unix milliseconds for a tick label. */
    public function format(float $milliseconds, string $unit, array $time): string;

    /** Return the beginning of a calendar unit as Unix milliseconds. */
    public function startOf(float $milliseconds, string $unit, array $time): float|int;

    /** Add a positive number of calendar units and return Unix milliseconds. */
    public function add(float $milliseconds, string $unit, int $step, array $time): float|int;
}
