<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Browser;

/** @internal Recognizes only the flat page tree and content streams emitted by Chromium. */
final class ChromiumPdf
{
    private const PAGE = <<<'REGEX'
        ~\A<</Type /Page
        /Resources <</ProcSet \[/PDF /Text /ImageB /ImageC /ImageI\](?:\n/ExtGState <</G\d+ \d+ 0 R>>)?>>
        /MediaBox \[0 0 [\d.]+ [\d.]+\]
        /Contents (\d+) 0 R
        /Tabs /S
        /Parent \d+ 0 R>>
        endobj~
        REGEX;

    private const WHITE_BACKGROUND = <<<'REGEX'
        ~\A[\d.]+ 0 0 -[\d.]+ 0 [\d.]+ cm
        q
        [\d.]+ 0 0 [\d.]+ 0 0 cm
        1 1 1 RG 1 1 1 rg
        /G\d+ gs
        0 0 [\d.]+ [\d.]+ re
        f
        Q\n\z~
        REGEX;

    private int $entries;

    public function __construct(private readonly string $pdf) {}

    /** Return the number of pages to keep only when the last sheet is provably blank. */
    public function pagesBeforeBlankTail(): ?int
    {
        if (! preg_match('~/Root (\d+) 0 R\n/Info \d+ 0 R>>\nstartxref\n(\d+)\n%%EOF\s*\z~', substr($this->pdf, -128), $trailer)
            || ! preg_match('~^xref\n0 \d+\n~', substr($this->pdf, (int) $trailer[2], 32), $xref)) {
            return null;
        }

        // Follow the cross-reference table. User-supplied text and image data can resemble PDF objects.
        $this->entries = (int) $trailer[2] + strlen($xref[0]);
        if (! preg_match('~^<</Type /Catalog\n/Pages (\d+) 0 R\n~', $this->object($trailer[1]), $catalog)
            || ! preg_match('~^<</Type /Pages\n/Count (\d+)\n/Kids \[(\d+ 0 R(?: \d+ 0 R)+)\]>>\nendobj~', $this->object($catalog[1]), $tree)) {
            return null;
        }

        $kids = explode(' 0 R ', substr($tree[2], 0, -4));
        if (count($kids) !== (int) $tree[1]) {
            return null;
        }

        // Reject annotations, tagged content, images, fonts and any unfamiliar page dictionary.
        if (! preg_match(self::PAGE, $this->object(end($kids)), $page)) {
            return null;
        }

        return $this->isBlank($this->object($page[1])) ? count($kids) - 1 : null;
    }

    private function object(string $id): string
    {
        // Classic xref entries are 20 bytes. Bound the read to the small objects we recognize.
        $entry = substr($this->pdf, $this->entries + 20 * (int) $id, 20);
        if (! preg_match('~^\d{10} 00000 n \n\z~', $entry)) {
            return '';
        }

        $object = substr($this->pdf, (int) $entry, 1024);
        $prefix = "$id 0 obj\n";

        return str_starts_with($object, $prefix) ? substr($object, strlen($prefix)) : '';
    }

    private function isBlank(string $stream): bool
    {
        if (str_starts_with($stream, "<</Length 0>> stream\n\nendstream\nendobj")) {
            return true;
        }

        if (! function_exists('gzuncompress')
            || ! preg_match('~^<</Filter /FlateDecode\n/Length (\d{1,3})>> stream\n~', $stream, $header)) {
            return false;
        }

        // With a white body background Skia paints a single white rectangle on every sheet.
        $paint = @gzuncompress(substr($stream, strlen($header[0]), (int) $header[1]), 512);

        return is_string($paint) && preg_match(self::WHITE_BACKGROUND, $paint) === 1;
    }
}
