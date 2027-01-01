<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use JoDeveloper\LaravelPdf\Renderers\Prepared\BloodDeflate;
use LengthException;
use PHPUnit\Framework\Attributes\DataProvider;

final class PreparedDeflateTest extends TestCase
{
    #[DataProvider('streams')]
    public function test_streams_round_trip_with_a_stable_zlib_header(string $input): void
    {
        $compressed = BloodDeflate::compress($input);

        self::assertStringStartsWith("\x78\x9c", $compressed);
        self::assertSame($input, gzuncompress($compressed));
    }

    public function test_streams_larger_than_the_single_block_limit_are_rejected(): void
    {
        $this->expectException(LengthException::class);

        BloodDeflate::compress(str_repeat('x', 64001));
    }

    /** @return iterable<string, array{string}> */
    public static function streams(): iterable
    {
        foreach ([0, 1, 7, 8, 63, 64, 255, 4096, 32768, 64000] as $length) {
            yield 'zeroes-'.$length => [str_repeat("\0", $length)];
        }

        yield 'repeated text' => [str_repeat("Invoice row 000000 amount 0000.00\n", 1800)];
        yield 'alternating bytes' => [str_repeat("\0\xff", 32000)];
        yield 'high bytes' => [str_repeat("\x80\x81\xfe\xff", 16000)];
        yield 'deterministic near-random bytes' => [self::bytes(64000)];
    }

    private static function bytes(int $length): string
    {
        $state = 0x12345678;
        $bytes = '';
        while (strlen($bytes) < $length) {
            $state = ($state * 1664525 + 1013904223) & 0xFFFFFFFF;
            $bytes .= pack('V', $state);
        }

        return substr($bytes, 0, $length);
    }
}
