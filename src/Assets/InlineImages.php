<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Assets;

use Generator;
use JoDeveloper\LaravelPdf\RenderException;

/** @internal Count encoded data URLs before copying large documents to a renderer. */
final class InlineImages
{
    public const MAX_BYTES = 16 * 1024 * 1024;

    private const SOURCE = <<<'REGEX'
        ~(?:\b(?:(?<set>srcset)|src|href)\s*+=|(?<css>\burl\())\s*+(?<quote>['"]?)\s*+~i
        REGEX;

    public static function check(string $html, ?string $header = null, ?string $footer = null): void
    {
        $remaining = self::MAX_BYTES;
        if (strlen($html) + strlen($header ?? '') + strlen($footer ?? '') <= $remaining) {
            return;
        }

        // Scan offsets only. Matching or decoding the entire data URI would
        // itself allocate another copy before the size check.
        foreach ([$html, $header, $footer] as $part) {
            if ($part === null) {
                continue;
            }
            $offset = 0;
            while ($offset < strlen($part)) {
                $found = preg_match(self::SOURCE, $part, $match, PREG_OFFSET_CAPTURE, $offset);
                if ($found === false) {
                    throw new RenderException('Unable to check embedded PDF assets.');
                }
                if ($found === 0) {
                    break;
                }
                $offset = $match[0][1] + strlen($match[0][0]);
                $quote = $match['quote'][0];
                $end = $quote !== '' ? $quote : ($match['css'][0] !== '' ? ')' : " \t\r\n\f>");
                if ($match['set'][0] !== '') {
                    $stop = $offset + strcspn($part, $end, $offset);
                    foreach (self::candidates($part, $offset, $stop) as [, $length, $inline]) {
                        if ($inline) {
                            $remaining -= $length;
                        }
                    }
                    $offset = $stop;
                } elseif (self::isData($part, $offset)) {
                    $length = strcspn($part, $end, $offset);
                    $remaining -= $length;
                    $offset += $length;
                }
                if ($remaining < 0) {
                    throw new RenderException('Embedded data URLs exceed 16 MiB for this PDF.');
                }
            }
        }
    }

    private static function isData(string $html, int $offset): bool
    {
        $prefix = html_entity_decode(substr($html, $offset, 128), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return strncasecmp(ltrim($prefix, " \t\r\n\f\"'"), 'data:', 5) === 0;
    }

    /** @return Generator<int, array{int, int, bool}> URL offset, length and whether it is inline. */
    public static function candidates(string $input, int $offset, int $stop): Generator
    {
        $spaces = " \t\r\n\f";
        while ($offset < $stop) {
            $offset += strspn($input, $spaces.',', $offset, $stop - $offset);
            if ($offset >= $stop) {
                break;
            }
            // Data URLs contain a comma. A trailing comma separates candidates without descriptors.
            $inline = self::isData($input, $offset);
            $length = strcspn($input, $inline ? $spaces : $spaces.',', $offset, $stop - $offset);
            $next = $offset + $length;
            $separator = $input[$next - 1] === ',';
            yield [$offset, $length - (int) $separator, $inline];
            $offset = $separator ? $next : $next + strcspn($input, ',', $next, $stop - $next);
        }
    }
}
