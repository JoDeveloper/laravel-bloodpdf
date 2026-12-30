<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use InvalidArgumentException;
use JoDeveloper\LaravelPdf\Charts\ChartImage;
use PHPUnit\Framework\TestCase;

final class ChartImageTest extends TestCase
{
    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=';

    public const JPEG = '/9j//gAQTGF2YzYzLjI0LjEwMAD/2wBDAAgKCgsKCw0NDQ0NDRAPEBAQEBAQEBAQEBASEhIVFRUSEhIQEBISFBQVFRcXFxUVFRUXFxkZGR4eHBwjIyQrKzP/xABkAAEAAAAAAAAAAAAAAAAAAAAGAQEBAAAAAAAAAAAAAAAAAAAGABAAAwEAAgIDAQAAAAAAAAAAAQIDBAUABrNzNCIxEQADAQACAgEFAQAAAAAAAAACAwEEBQARMXOydDWzNAb/wAARCAADAAIDARIAAhIAAxIA/9oADAMBAAIRAxEAPwAXo8g5PJeueNZLOLvKYObM5CIxVQWeLOxAA/TEsf6T0/yP3tfz29h6147/AB/Ab8OTXox0nac6XtIdGpQ1jVwzorU4FhKVvgAERH0Mk6w4L8Nxn2WX9IdPqgaFLc5SGsaIsYw0qIzM55IiKh5pFbbbfd7Y/wCXP8S/pnf/2Q==';

    public function test_pattern_encodes_png_with_intrinsic_dimensions(): void
    {
        $bytes = base64_decode(self::PNG, true);
        self::assertIsString($bytes);
        $pattern = ChartImage::pattern($bytes);

        self::assertSame('pattern', $pattern['type']);
        self::assertSame('data:image/png;base64,'.self::PNG, $pattern['image']);
        self::assertSame(1, $pattern['width']);
        self::assertSame(1, $pattern['height']);
        self::assertSame('repeat', $pattern['repeat']);
    }

    public function test_jpeg_dimensions_preserve_aspect_when_one_dimension_is_given(): void
    {
        $bytes = base64_decode(self::JPEG, true);
        self::assertIsString($bytes);
        self::assertSame([200, 300], [ChartImage::pattern($bytes, 200)['width'], ChartImage::pattern($bytes, 200)['height']]);
        self::assertSame([100, 150], [ChartImage::pattern($bytes, null, 150, 'repeat-x')['width'], ChartImage::pattern($bytes, null, 150, 'repeat-x')['height']]);
    }

    public function test_normalize_accepts_only_matching_strict_data_uris(): void
    {
        $image = 'data:image/png;base64,'.self::PNG;
        self::assertSame([
            'type' => 'pattern', 'image' => $image, 'width' => 40, 'height' => 40, 'repeat' => 'no-repeat',
        ], ChartImage::normalize(['type' => 'pattern', 'image' => $image, 'width' => 40, 'repeat' => 'no-repeat'], 'options.series[0].image'));

        foreach ([
            ['type' => 'pattern'],
            ['type' => 'pattern', 'image' => '/tmp/logo.png'],
            ['type' => 'pattern', 'image' => 'https://example.org/texture.jpg'],
            ['type' => 'pattern', 'image' => 'data:image/jpeg;base64,'.self::PNG],
            ['type' => 'pattern', 'image' => 'data:image/png;base64,'.$image.'!'],
            ['type' => 'pattern', 'image' => $image, 'repeat' => 'space'],
            ['type' => 'image', 'image' => $image],
        ] as $invalid) {
            try {
                ChartImage::normalize($invalid, 'options.series[0].image');
                self::fail('Invalid image descriptor was accepted.');
            } catch (InvalidArgumentException $exception) {
                self::assertStringContainsString('options.series[0].image', $exception->getMessage());
            }
        }
    }

    public function test_rejects_corrupt_truncated_and_oversized_inputs(): void
    {
        $decoded = base64_decode(self::PNG, true);
        self::assertIsString($decoded);
        $jpeg = base64_decode(self::JPEG, true);
        $badCrc = $decoded;
        $badCrc[29] = chr(ord($badCrc[29]) ^ 1);
        foreach ([
            substr($decoded, 0, -1), $badCrc, str_repeat('x', 524289),
            "\x89PNG\r\n\x1a\n".str_repeat('x', 20),
            substr($jpeg, 0, -2), $jpeg.'trailing data',
        ] as $bytes) {
            try {
                ChartImage::pattern($bytes);
                self::fail('Corrupt image data was accepted.');
            } catch (InvalidArgumentException) {
                self::assertTrue(true);
            }
        }
    }

    public function test_repeat_and_dimension_limits_are_strict(): void
    {
        foreach ([['width' => 0], ['height' => 5000], ['width' => 1, 'height' => 1, 'repeat' => 'repeat-z']] as $options) {
            try {
                ChartImage::normalize(['type' => 'pattern', 'image' => 'data:image/png;base64,'.self::PNG] + $options, 'chart');
                self::fail('Invalid image dimensions or repeat were accepted.');
            } catch (InvalidArgumentException) {
                self::assertTrue(true);
            }
        }
    }
}
