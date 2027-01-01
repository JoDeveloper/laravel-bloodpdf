<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Renderers\Prepared;

use DomainException;
use JoDeveloper\LaravelPdf\RenderException;

/**
 * @internal A batch-local plan for BloodPDF's own classic, untagged text PDFs.
 * Only decoded text literals may vary. Geometry, resources and every other
 * byte of the object bodies must agree in both renders.
 */
final class PreparedPdf
{
    public const MAX_BYTES = 262144;

    /** @var array<int, array{bool, string, array<int, int>}> Object ID to stream flag, bytes and bindings. */
    private array $objects = [];

    private function __construct(
        private readonly string $header,
        private readonly string $trailer,
    ) {}

    /** @param array<string, int> $fields Original/probe token pairs to HTML byte offsets. */
    public static function learn(string $first, string $probe, array $fields, string $probeHtml, int $deadline): ?self
    {
        try {
            [$header, $parts, $trailer] = self::decode($first, $deadline, verifyCompression: true);
            [$otherHeader, $otherParts, $otherTrailer] = self::decode($probe, $deadline, verifyCompression: false);
            self::expect($header === $otherHeader && $trailer === $otherTrailer && array_keys($parts) === array_keys($otherParts));
            $plan = new self($header, $trailer);
            $seen = [];
            $remaining = 12000;
            foreach ($parts as $id => [$stream, $bytes]) {
                self::checkDeadline($deadline);
                [$otherStream, $other] = $otherParts[$id];
                self::expect($stream === $otherStream && strlen($bytes) === strlen($other));
                $bindings = [];
                if ($bytes !== $other) {
                    $pattern = $stream ? '~^\((.*)\) Tj$~m' : '~^<< /Title \((.*)\) /(?:Parent|Creator) ~m';
                    $offset = 0;
                    $predicted = $bytes;
                    while (preg_match($pattern, $bytes, $literal, PREG_OFFSET_CAPTURE, $offset)) {
                        [$text, $start] = $literal[1];
                        $offset = $start + strlen($text) + 1;
                        $at = 0;
                        while (preg_match(NumericTemplate::NUMBER, $text, $number, PREG_OFFSET_CAPTURE, $at)) {
                            [$value, $index] = $number[0];
                            $at = $index + strlen($value);
                            $index += $start;
                            $marker = substr($other, $index, strlen($value));
                            if ($value === $marker) {
                                continue;
                            }
                            $key = $value.':'.$marker;
                            self::expect(isset($fields[$key]));
                            // A heading may also have an outline entry. Reject
                            // ambiguous matches within either kind of output.
                            $kind = $stream ? 1 : 2;
                            self::expect((($seen[$key] ?? 0) & $kind) === 0);
                            $seen[$key] = ($seen[$key] ?? 0) | $kind;
                            for ($i = 0; $i < strlen($value); $i++) {
                                if ($value[$i] !== $marker[$i]) {
                                    self::expect(--$remaining >= 0);
                                    $bindings[$index + $i] = $fields[$key] + $i;
                                    $predicted[$index + $i] = $marker[$i];
                                }
                            }
                        }
                    }
                    self::expect($predicted === $other);
                }
                $plan->objects[$id] = [$stream, $bytes, $bindings];
            }
            // Reject missing fields, unfamiliar serializers and partial zlib blocks.
            self::expect(count($fields) === count($seen));
            self::expect($plan->render($probeHtml, $deadline) === $probe);

            return $plan;
        } catch (DomainException) {
            return null;
        }
    }

    public function render(string $html, int $deadline): string
    {
        $pdf = $this->header;
        $offsets = [];
        foreach ($this->objects as $id => [$stream, $bytes, $bindings]) {
            self::checkDeadline($deadline);
            foreach ($bindings as $dest => $source) {
                $bytes[$dest] = $html[$source];
            }
            $offsets[$id] = strlen($pdf);
            if ($stream) {
                $packed = BloodDeflate::compress($bytes);
                $pdf .= "$id 0 obj\n<< /Filter /FlateDecode /Length ".strlen($packed)." >>\nstream\n".$packed."\nendstream\nendobj\n";
            } else {
                $pdf .= $bytes;
            }
        }
        $count = count($this->objects);
        $xref = strlen($pdf);
        $pdf .= "xref\n0 ".($count + 1)."\n0000000000 65535 f \n";
        for ($i = 1; $i <= $count; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        self::checkDeadline($deadline);

        return $pdf.$this->trailer.$xref."\n%%EOF\n";
    }

    /**
     * Use writer offsets and declared stream lengths. Compressed bytes can
     * themselves contain object delimiters. Both input and expansion are bounded.
     *
     * @return array{string, array<int, array{bool, string}>, string}
     */
    private static function decode(string $pdf, int $deadline, bool $verifyCompression): array
    {
        self::expect(strlen($pdf) <= self::MAX_BYTES && str_starts_with($pdf, "%PDF-1.7\n")
            && preg_match('~startxref\n([0-9]+)\n%%EOF\n\z~', $pdf, $match));
        $xref = (int) $match[1];
        $table = substr($pdf, $xref);
        self::expect(preg_match('~\Axref\n0 ([0-9]+)\n0000000000 65535 f \n~', $table, $match) === 1);
        $count = (int) $match[1];
        self::expect($count > 1 && $count <= 256);
        $at = strlen($match[0]);
        $positions = [];
        for ($id = 1; $id < $count; $id++, $at += 20) {
            self::expect(preg_match('~\G([0-9]{10}) 00000 n \n~', $table, $entry, 0, $at) === 1);
            $positions[$id] = (int) $entry[1];
        }
        asort($positions);
        $header = substr($pdf, 0, reset($positions));
        $trailer = substr($table, $at, strpos($table, "startxref\n") + 10 - $at);
        self::expect($trailer === "trailer\n<< /Size $count /Root 1 0 R /Info 3 0 R >>\nstartxref\n");
        $objects = [];
        $remaining = self::MAX_BYTES;
        $end = $xref;
        $fonts = 0;
        foreach (array_reverse($positions, true) as $id => $pos) {
            self::checkDeadline($deadline);
            self::expect($pos > 0 && $pos < $end);
            $obj = substr($pdf, $pos, $end - $pos);
            self::expect(str_starts_with($obj, "$id 0 obj\n") && str_ends_with($obj, "\nendobj\n"));
            $end = $pos;
            if (preg_match('~\A[0-9]+ 0 obj\n<< /Filter /FlateDecode /Length ([0-9]+) >>\nstream\n~', $obj, $match)) {
                $length = (int) $match[1];
                self::expect($length > 0 && $length <= strlen($obj)
                    && substr($obj, strlen($match[0]) + $length) === "\nendstream\nendobj\n");
                $compressed = substr($obj, strlen($match[0]), $length);
                // A large valid page can trigger a zlib warning or slightly
                // exceed max_length. Both cases require the ordinary renderer.
                $bytes = @gzuncompress($compressed, BloodDeflate::MAX_STREAM_BYTES);
                self::expect(is_string($bytes) && strlen($bytes) <= min($remaining, BloodDeflate::MAX_STREAM_BYTES)
                    && ! str_contains($bytes, '/ActualText'));
                if ($verifyCompression) {
                    self::expect(BloodDeflate::compress($bytes) === $compressed);
                }
                $remaining -= strlen($bytes);
                $objects[$id] = [true, $bytes];
            } else {
                self::expect(! str_contains($obj, "\nstream\n") || $obj === "$id 0 obj\n<< /Length 0 >>\nstream\n\nendstream\nendobj\n");
                if (str_contains($obj, '/Type /Font')) {
                    self::expect(preg_match('~\A[0-9]+ 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica(?:-Bold)? /Encoding /WinAnsiEncoding >>\nendobj\n\z~', $obj) === 1);
                    $fonts++;
                }
                $objects[$id] = [false, $obj];
            }
        }
        self::expect($fonts > 0);

        return [$header, array_reverse($objects, true), $trailer];
    }

    private static function expect(bool $supported): void
    {
        if (! $supported) {
            throw new DomainException('Unsupported prepared PDF layout.');
        }
    }

    private static function checkDeadline(int $deadline): void
    {
        if (hrtime(true) > $deadline) {
            throw new RenderException('PHP rendering timed out.');
        }
    }
}
