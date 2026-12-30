<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Charts;

use InvalidArgumentException;

/** Build and validate local PNG or JPEG image paints for native charts. */
final class ChartImage
{
    private const MAX_BYTES = 524_288;

    private const MAX_DIMENSION = 4096;

    private const MAX_PIXELS = 4_194_304;

    /**
     * Turn image bytes into a validated chart pattern descriptor.
     *
     * @return array{type: 'pattern', image: string, width: int, height: int, repeat: string}
     */
    public static function pattern(string $bytes, ?int $width = null, ?int $height = null, string $repeat = 'repeat'): array
    {
        [$mime, $intrinsicWidth, $intrinsicHeight] = self::inspect($bytes, '$bytes');
        self::validateRepeat($repeat, '$repeat');
        [$width, $height] = self::dimensions($intrinsicWidth, $intrinsicHeight, $width, $height, '$width', '$height');

        return [
            'type' => 'pattern',
            'image' => 'data:'.$mime.';base64,'.base64_encode($bytes),
            'width' => $width,
            'height' => $height,
            'repeat' => $repeat,
        ];
    }

    /**
     * Validate a serialized image pattern descriptor and fill its dimensions.
     *
     * @return array{type: 'pattern', image: string, width: int, height: int, repeat: string}
     */
    public static function normalize(array $descriptor, string $path): array
    {
        foreach (array_keys($descriptor) as $key) {
            if (! is_string($key) || ! in_array($key, ['type', 'image', 'width', 'height', 'repeat'], true)) {
                throw new InvalidArgumentException("Unsupported chart image option $path.$key.");
            }
        }
        if (($descriptor['type'] ?? null) !== 'pattern') {
            throw new InvalidArgumentException("$path.type must be pattern.");
        }
        $image = $descriptor['image'] ?? null;
        if (! is_string($image) || $image === '') {
            throw new InvalidArgumentException("$path.image must be a PNG or JPEG data URI.");
        }
        if (preg_match('/^data:(image\/(?:png|jpeg));base64,([A-Za-z0-9+\/]*={0,2})$/D', $image, $match) !== 1) {
            throw new InvalidArgumentException("$path.image must be a strict image/png or image/jpeg base64 data URI.");
        }
        $encoded = $match[2];
        if ($encoded === '' || strlen($encoded) % 4 !== 0) {
            throw new InvalidArgumentException("$path.image contains invalid base64 data.");
        }
        $bytes = base64_decode($encoded, true);
        if ($bytes === false || base64_encode($bytes) !== $encoded) {
            throw new InvalidArgumentException("$path.image contains invalid base64 data.");
        }
        [$mime, $intrinsicWidth, $intrinsicHeight] = self::inspect($bytes, "$path.image");
        if ($mime !== $match[1]) {
            throw new InvalidArgumentException("$path.image MIME type does not match its image bytes.");
        }

        $width = self::optionalDimension($descriptor['width'] ?? null, "$path.width");
        $height = self::optionalDimension($descriptor['height'] ?? null, "$path.height");
        [$width, $height] = self::dimensions($intrinsicWidth, $intrinsicHeight, $width, $height, "$path.width", "$path.height");
        $repeat = $descriptor['repeat'] ?? 'repeat';
        if (! is_string($repeat)) {
            throw new InvalidArgumentException("$path.repeat must be a repeat, repeat-x, repeat-y or no-repeat value.");
        }
        self::validateRepeat($repeat, "$path.repeat");

        return ['type' => 'pattern', 'image' => $image, 'width' => $width, 'height' => $height, 'repeat' => $repeat];
    }

    /** @return array{0: int, 1: int} */
    private static function dimensions(int $intrinsicWidth, int $intrinsicHeight, ?int $width, ?int $height, string $widthPath, string $heightPath): array
    {
        if ($width === null && $height === null) {
            return [$intrinsicWidth, $intrinsicHeight];
        }
        if ($width === null) {
            $width = max(1, (int) round($intrinsicWidth * $height / $intrinsicHeight, 0, PHP_ROUND_HALF_UP));
        } elseif ($height === null) {
            $height = max(1, (int) round($intrinsicHeight * $width / $intrinsicWidth, 0, PHP_ROUND_HALF_UP));
        }
        self::validateDimension($width, $widthPath);
        self::validateDimension($height, $heightPath);

        return [$width, $height];
    }

    private static function optionalDimension(mixed $value, string $path): ?int
    {
        if ($value === null) {
            return null;
        }
        if (! is_int($value)) {
            throw new InvalidArgumentException("$path must be an integer between 1 and ".self::MAX_DIMENSION.'.');
        }

        return $value;
    }

    private static function validateDimension(int $value, string $path): void
    {
        if ($value < 1 || $value > self::MAX_DIMENSION) {
            throw new InvalidArgumentException("$path must be between 1 and ".self::MAX_DIMENSION.'.');
        }
    }

    private static function validateRepeat(string $repeat, string $path): void
    {
        if (! in_array($repeat, ['repeat', 'repeat-x', 'repeat-y', 'no-repeat'], true)) {
            throw new InvalidArgumentException("$path must be repeat, repeat-x, repeat-y or no-repeat.");
        }
    }

    /** @return array{0: string, 1: int, 2: int} */
    private static function inspect(string $bytes, string $path): array
    {
        if ($bytes === '' || strlen($bytes) > self::MAX_BYTES) {
            throw new InvalidArgumentException("$path must contain between 1 byte and ".self::MAX_BYTES.' bytes.');
        }
        if (str_starts_with($bytes, "\x89PNG\r\n\x1a\n")) {
            return self::inspectPng($bytes, $path);
        }
        if (str_starts_with($bytes, "\xff\xd8\xff")) {
            return self::inspectJpeg($bytes, $path);
        }

        throw new InvalidArgumentException("$path must contain a supported PNG or JPEG image.");
    }

    /** @return array{0: 'image/png', 1: int, 2: int} */
    private static function inspectPng(string $bytes, string $path): array
    {
        $length = strlen($bytes);
        $offset = 8;
        $width = null;
        $height = null;
        $idat = 0;
        $iend = false;
        while ($offset < $length) {
            if ($length - $offset < 12) {
                throw new InvalidArgumentException("$path is a truncated PNG.");
            }
            $chunkLength = unpack('Nlength', substr($bytes, $offset, 4))['length'] ?? null;
            $type = substr($bytes, $offset + 4, 4);
            if (! is_int($chunkLength) || preg_match('/^[A-Za-z]{4}$/D', $type) !== 1 || $chunkLength > self::MAX_BYTES || $offset + 12 + $chunkLength > $length) {
                throw new InvalidArgumentException("$path contains a corrupt PNG chunk.");
            }
            $chunk = substr($bytes, $offset + 4, 4 + $chunkLength);
            $givenCrc = substr($bytes, $offset + 8 + $chunkLength, 4);
            if (pack('N', crc32($chunk)) !== $givenCrc) {
                throw new InvalidArgumentException("$path contains a PNG checksum error.");
            }
            $data = substr($bytes, $offset + 8, $chunkLength);
            if (($offset === 8) !== ($type === 'IHDR')) {
                throw new InvalidArgumentException("$path contains a misplaced PNG header.");
            }
            if ($type === 'IHDR') {
                if ($chunkLength !== 13 || $width !== null) {
                    throw new InvalidArgumentException("$path contains an invalid PNG header.");
                }
                $header = unpack('Nwidth/Nheight/CbitDepth/CcolorType/Ccompression/Cfilter/Cinterlace', $data);
                if (! is_array($header) || ($header['width'] ?? 0) < 1 || ($header['height'] ?? 0) < 1
                    || ! in_array($header['colorType'] ?? -1, [0, 2, 3, 4, 6], true)
                    || ! in_array($header['bitDepth'], match ($header['colorType']) {
                        0 => [1, 2, 4, 8, 16],
                        3 => [1, 2, 4, 8],
                        default => [8, 16],
                    }, true)
                    || ($header['compression'] ?? 1) !== 0 || ($header['filter'] ?? 1) !== 0 || ($header['interlace'] ?? 2) > 1) {
                    throw new InvalidArgumentException("$path contains an unsupported PNG header.");
                }
                $width = (int) $header['width'];
                $height = (int) $header['height'];
                self::validateIntrinsic($width, $height, $path);
            } elseif ($type === 'IDAT') {
                $idat += $chunkLength;
            } elseif ($type === 'IEND') {
                if ($chunkLength !== 0) {
                    throw new InvalidArgumentException("$path contains an invalid PNG end chunk.");
                }
                $iend = true;
                $offset += 12;
                break;
            }
            $offset += 12 + $chunkLength;
        }
        if ($width === null || $height === null || ! $idat || ! $iend || $offset !== $length) {
            throw new InvalidArgumentException("$path is a truncated or corrupt PNG.");
        }

        return ['image/png', $width, $height];
    }

    /** @return array{0: 'image/jpeg', 1: int, 2: int} */
    private static function inspectJpeg(string $bytes, string $path): array
    {
        $length = strlen($bytes);
        $offset = 2;
        $width = null;
        $height = null;
        $sawScan = false;
        while ($offset < $length) {
            if (ord($bytes[$offset]) !== 0xFF) {
                throw new InvalidArgumentException("$path contains a corrupt JPEG marker.");
            }
            while ($offset < $length && ord($bytes[$offset]) === 0xFF) {
                $offset++;
            }
            if ($offset >= $length) {
                throw new InvalidArgumentException("$path is a truncated JPEG.");
            }
            $marker = ord($bytes[$offset++]);
            if ($marker === 0xD9) {
                throw new InvalidArgumentException("$path has no complete JPEG scan.");
            }
            if ($marker === 0xDA) {
                if ($offset + 2 > $length) {
                    throw new InvalidArgumentException("$path is a truncated JPEG scan header.");
                }
                $segmentLength = unpack('nlength', substr($bytes, $offset, 2))['length'] ?? 0;
                if ($segmentLength < 6 || $offset + $segmentLength > $length || $width === null) {
                    throw new InvalidArgumentException("$path contains a corrupt JPEG scan.");
                }
                $offset += $segmentLength;
                $sawScan = true;
                // In compressed data a literal FF is escaped, so FF D9 ends the image.
                if ($offset >= $length - 2 || strpos($bytes, "\xff\xd9", $offset) !== $length - 2) {
                    throw new InvalidArgumentException("$path is a truncated or corrupt JPEG.");
                }
                break;
            }
            if (in_array($marker, [0xD8, 0xD9, 0x01, 0xD0, 0xD1, 0xD2, 0xD3, 0xD4, 0xD5, 0xD6, 0xD7], true)) {
                continue;
            }
            if ($offset + 2 > $length) {
                throw new InvalidArgumentException("$path is a truncated JPEG segment.");
            }
            $segmentLength = unpack('nlength', substr($bytes, $offset, 2))['length'] ?? 0;
            if ($segmentLength < 2 || $offset + $segmentLength > $length) {
                throw new InvalidArgumentException("$path contains a corrupt JPEG segment.");
            }
            if (self::isJpegFrame($marker)) {
                if ($segmentLength < 8 || $width !== null || ! in_array(ord($bytes[$offset + 7]), [1, 3, 4], true)) {
                    throw new InvalidArgumentException("$path contains an invalid JPEG frame.");
                }
                $height = unpack('nvalue', substr($bytes, $offset + 3, 2))['value'] ?? 0;
                $width = unpack('nvalue', substr($bytes, $offset + 5, 2))['value'] ?? 0;
                self::validateIntrinsic((int) $width, (int) $height, $path);
            }
            $offset += $segmentLength;
        }
        if ($width === null || $height === null || ! $sawScan) {
            throw new InvalidArgumentException("$path is a truncated or corrupt JPEG.");
        }

        return ['image/jpeg', $width, $height];
    }

    private static function isJpegFrame(int $marker): bool
    {
        return in_array($marker, [0xC0, 0xC1, 0xC2, 0xC3, 0xC5, 0xC6, 0xC7, 0xC9, 0xCA, 0xCB, 0xCD, 0xCE, 0xCF], true);
    }

    private static function validateIntrinsic(int $width, int $height, string $path): void
    {
        if ($width < 1 || $height < 1 || $width > self::MAX_DIMENSION || $height > self::MAX_DIMENSION || $width > intdiv(self::MAX_PIXELS, $height)) {
            throw new InvalidArgumentException("$path dimensions exceed the native chart image limits.");
        }
    }
}
