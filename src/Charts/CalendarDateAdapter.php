<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Charts;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use InvalidArgumentException;

/** Default PHP calendar adapter used by static time and timeseries scales. */
class CalendarDateAdapter implements ChartDateAdapter
{
    private const UTC = 'UTC';

    private readonly DateTimeZone $timezone;

    public function __construct(string $timezone = self::UTC)
    {
        try {
            $this->timezone = new DateTimeZone($timezone);
        } catch (\Exception $exception) {
            throw new InvalidArgumentException("Unknown date adapter timezone '$timezone'.", 0, $exception);
        }
    }

    public function parse(mixed $value, array $time, string $path): float|int
    {
        if (is_int($value) || is_float($value)) {
            if (! is_finite((float) $value) || abs((float) $value) > 8.64e15) {
                throw new InvalidArgumentException($path.' must be a finite Unix millisecond timestamp.');
            }

            return $value;
        }
        if (! is_string($value) || trim($value) === '') {
            throw new InvalidArgumentException($path.' must be an ISO date, a parser-compatible date, or Unix milliseconds.');
        }

        return $this->milliseconds($this->parseString(trim($value), $time, $path));
    }

    public function format(float $milliseconds, string $unit, array $time): string
    {
        $date = $this->dateFromMilliseconds($milliseconds);
        $formats = $time['displayFormats'] ?? [];
        $format = is_array($formats) && is_string($formats[$unit] ?? null)
            ? $formats[$unit]
            : [
                'millisecond' => 'HH:mm:ss.SSS', 'second' => 'HH:mm:ss', 'minute' => 'HH:mm',
                'hour' => 'HH:mm', 'day' => 'MMM d', 'week' => 'MMM d', 'month' => 'MMM yyyy',
                'quarter' => 'QQQ yyyy', 'year' => 'yyyy',
            ][$unit] ?? 'yyyy-MM-dd HH:mm:ss';
        if ($unit === 'quarter' && str_contains($format, 'Q')) {
            $format = str_replace(['QQQQ', 'QQQ', 'QQ', 'Q'], '@@@', $format);
            $rendered = $date->format(self::phpFormat($format));
            $quarter = (string) (int) floor(((int) $date->format('n') - 1) / 3 + 1);

            return str_replace('@@@', 'Q'.$quarter, $rendered);
        }

        return $date->format(self::phpFormat($format));
    }

    public function startOf(float $milliseconds, string $unit, array $time): float|int
    {
        $date = $this->dateFromMilliseconds($milliseconds);
        $date = match ($unit) {
            'millisecond' => $date,
            'second' => $date->setTime((int) $date->format('H'), (int) $date->format('i'), (int) $date->format('s')),
            'minute' => $date->setTime((int) $date->format('H'), (int) $date->format('i')),
            'hour' => $date->setTime((int) $date->format('H'), 0),
            'day' => $date->setTime(0, 0),
            'week' => $this->startOfWeek($date, $time['isoWeekday'] ?? true),
            'month' => $date->setDate((int) $date->format('Y'), (int) $date->format('n'), 1)->setTime(0, 0),
            'quarter' => $date->setDate((int) $date->format('Y'), ((int) floor(((int) $date->format('n') - 1) / 3) * 3) + 1, 1)->setTime(0, 0),
            'year' => $date->setDate((int) $date->format('Y'), 1, 1)->setTime(0, 0),
            default => throw new InvalidArgumentException("Unsupported calendar unit '$unit'."),
        };

        return $this->milliseconds($date);
    }

    public function add(float $milliseconds, string $unit, int $step, array $time): float|int
    {
        if ($step < 1) {
            throw new InvalidArgumentException('Calendar adapter steps must be positive integers.');
        }
        $date = $this->dateFromMilliseconds($milliseconds);
        if ($unit === 'millisecond') {
            return $milliseconds + $step;
        }
        $amount = $step * ($unit === 'quarter' ? 3 : 1);
        $name = $unit === 'quarter' ? 'month' : $unit;
        $next = $date->modify("+$amount $name");
        if ($next === false) {
            throw new InvalidArgumentException("Unable to add '$unit' to the calendar value.");
        }

        return $this->milliseconds($next);
    }

    private function parseString(string $value, array $time, string $path): DateTimeImmutable
    {
        $parser = $time['parser'] ?? null;
        if ($parser !== null) {
            if (! is_string($parser) || $parser === '') {
                throw new InvalidArgumentException($path.'.time.parser must be a non-empty date format string.');
            }
            $date = $this->fromFormat(self::phpFormat($parser), $value);
            if ($date !== null) {
                return $date;
            }
            throw new InvalidArgumentException($path.' does not match time.parser.');
        }
        if (! preg_match('/^\d{4}-\d{2}-\d{2}(?:[T ]\d{2}:\d{2}(?::\d{2}(?:\.\d{1,6})?)?(?:Z|[+-]\d{2}:?\d{2})?)?$/D', $value)) {
            throw new InvalidArgumentException($path.' must use an ISO-8601 date or set time.parser.');
        }
        try {
            $date = new DateTimeImmutable($value, $this->timezone);
        } catch (\Exception $exception) {
            throw new InvalidArgumentException($path.' is not a valid date.', 0, $exception);
        }
        $errors = DateTimeImmutable::getLastErrors();
        if (is_array($errors) && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)) {
            throw new InvalidArgumentException($path.' is not a valid date.');
        }

        return $date;
    }

    private function fromFormat(string $format, string $value): ?DateTimeImmutable
    {
        $date = DateTimeImmutable::createFromFormat('!'.$format, $value, $this->timezone);
        $errors = DateTimeImmutable::getLastErrors();
        if ($date === false || is_array($errors) && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)) {
            return null;
        }

        return $date;
    }

    /** Translate common date-fns tokens used by Chart.js displayFormats. */
    private static function phpFormat(string $format): string
    {
        $result = '';
        $length = strlen($format);
        for ($i = 0; $i < $length;) {
            if ($format[$i] === '[') {
                $end = strpos($format, ']', $i + 1);
                if ($end !== false) {
                    $result .= self::escapeLiteral(substr($format, $i + 1, $end - $i - 1));
                    $i = $end + 1;

                    continue;
                }
            }
            if ($format[$i] === "'") {
                $end = strpos($format, "'", $i + 1);
                if ($end !== false) {
                    $result .= self::escapeLiteral(substr($format, $i + 1, $end - $i - 1));
                    $i = $end + 1;

                    continue;
                }
            }
            $matched = false;
            foreach ([
                'yyyy' => 'Y', 'MMMM' => 'F', 'MMM' => 'M', 'MM' => 'm', 'dd' => 'd', 'HH' => 'H',
                'hh' => 'h', 'mm' => 'i', 'ss' => 's', 'SSS' => 'v', 'EEEE' => 'l', 'EEE' => 'D',
                'XXX' => 'P', 'xxx' => 'P', 'xx' => 'O', 'yy' => 'y', 'aa' => 'A',
                'd' => 'j', 'M' => 'n', 'H' => 'G', 'h' => 'g', 'm' => 'i', 's' => 's', 'a' => 'A',
            ] as $token => $replacement) {
                if (substr($format, $i, strlen($token)) === $token) {
                    $result .= $replacement;
                    $i += strlen($token);
                    $matched = true;
                    break;
                }
            }
            if (! $matched) {
                $char = $format[$i++];
                $result .= in_array($char, str_split('dDjlNSwzWFmMntLoYyaABgGhHisueIOPTZcrUv')) ? '\\'.$char : $char;
            }
        }

        return $result;
    }

    private static function escapeLiteral(string $literal): string
    {
        $result = '';
        for ($i = 0, $length = strlen($literal); $i < $length; $i++) {
            $result .= '\\'.$literal[$i];
        }

        return $result;
    }

    private function startOfWeek(DateTimeImmutable $date, mixed $isoWeekday): DateTimeImmutable
    {
        $target = $isoWeekday === true ? 1 : ($isoWeekday === false ? 0 : (is_int($isoWeekday) ? $isoWeekday : 1));
        $target = max(0, min(6, $target));
        $current = (int) $date->format('w');
        $days = ($current - $target + 7) % 7;

        return $date->modify("-$days days")->setTime(0, 0);
    }

    private function dateFromMilliseconds(float $milliseconds): DateTimeImmutable
    {
        $seconds = floor($milliseconds / 1000.0);
        $microseconds = (int) round(($milliseconds - ($seconds * 1000.0)) * 1000.0);
        if ($microseconds >= 1_000_000) {
            $seconds++;
            $microseconds -= 1_000_000;
        }
        $date = DateTimeImmutable::createFromFormat(
            '!U.u',
            sprintf('%d.%06d', (int) $seconds, $microseconds),
            new DateTimeZone(self::UTC),
        );
        if ($date === false) {
            throw new InvalidArgumentException('Time value is outside PHP date range.');
        }

        return $date->setTimezone($this->timezone);
    }

    private static function milliseconds(DateTimeInterface $date): float
    {
        return ((float) $date->format('U') * 1000.0) + ((float) $date->format('u') / 1000.0);
    }
}
