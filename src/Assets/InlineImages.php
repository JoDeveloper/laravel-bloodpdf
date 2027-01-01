<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Assets;

use JoDeveloper\LaravelPdf\RenderException;

/** @internal Count encoded data URLs before copying large documents to a renderer. */
final class InlineImages
{
    private const SOURCE = <<<'REGEX'
        ~(?:\b(?:src|href)\s*+=|(?<css>\burl\())\s*+(?<quote>['"]?)\s*+~i
        REGEX;

    public static function check(string $html, ?string $header = null, ?string $footer = null): void
    {
        $remaining = PublicAssets::MAX_BYTES;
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
                $prefix = html_entity_decode(substr($part, $offset, 128), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                if (strncasecmp(ltrim($prefix, " \t\r\n\f\"'"), 'data:', 5) !== 0) {
                    continue;
                }
                $quote = $match['quote'][0];
                $end = $quote !== '' ? $quote : ($match['css'][0] !== '' ? ')' : " \t\r\n\f>");
                $length = strcspn($part, $end, $offset);
                $remaining -= $length;
                if ($remaining < 0) {
                    throw new RenderException('Embedded data URLs exceed 16 MiB for this PDF.');
                }
                $offset += $length;
            }
        }
    }
}
