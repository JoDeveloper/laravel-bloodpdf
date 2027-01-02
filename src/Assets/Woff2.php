<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Assets;

use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Generated\Woff2 as Decoder;
use JoDeveloper\LaravelPdf\NativeRuntime;
use JoDeveloper\LaravelPdf\RenderException;
use Symfony\Component\Process\Exception\ProcessTimedOutException;
use Symfony\Component\Process\Process;
use Throwable;

/** @internal Decode WOFF2 fonts to TrueType for the native PDF renderer. */
final class Woff2
{
    private const MAX_PHP_INPUT_BYTES = 2 * 1024 * 1024;

    private const MAX_PHP_OUTPUT_BYTES = 2 * 1024 * 1024;

    private const CACHE_ENTRIES = 16;

    private const CACHE_BYTES = 4 * 1024 * 1024;

    private int $attempts = 0;

    /** @var array<string, string> */
    private static array $cache = [];

    private static int $cachedBytes = 0;

    public function __construct(private readonly float $timeout = 3.0) {}

    public function decode(string $bytes): ?string
    {
        if (strlen($bytes) < 48 || ! str_starts_with($bytes, "wOF2\x00\x01\x00\x00")) {
            return null;
        }
        if (++$this->attempts > 64) {
            throw new RenderException('Too many WOFF2 fonts in the PDF route.');
        }

        $cache = $this->timeout >= 1.0;
        $key = $cache ? hash('sha256', $bytes) : '';
        if ($cache && isset(self::$cache[$key])) {
            return self::$cache[$key];
        }

        $binary = BundledBinaries::woff2();
        $font = $binary !== null && NativeRuntime::canExecute($binary)
            ? $this->decodeWithBinary($binary, $bytes)
            : $this->decodeWithPhp($bytes);
        if ($font === null || ! $cache) {
            return $font;
        }

        $size = strlen($font);
        if ($size <= self::CACHE_BYTES) {
            while (self::$cache !== [] && (count(self::$cache) >= self::CACHE_ENTRIES || self::$cachedBytes + $size > self::CACHE_BYTES)) {
                $oldest = array_key_first(self::$cache);
                self::$cachedBytes -= strlen(self::$cache[$oldest]);
                unset(self::$cache[$oldest]);
            }
            self::$cache[$key] = $font;
            self::$cachedBytes += $size;
        }

        return $font;
    }

    private function decodeWithBinary(string $binary, string $bytes): ?string
    {
        $process = new Process([$binary], input: $bytes, timeout: $this->timeout);
        try {
            $process->run();
        } catch (ProcessTimedOutException) {
            return null;
        }

        return $process->isSuccessful() ? $process->getOutput() : null;
    }

    private function decodeWithPhp(string $bytes): ?string
    {
        if (strlen($bytes) > self::MAX_PHP_INPUT_BYTES
            || unpack('N', substr($bytes, 16, 4))[1] > self::MAX_PHP_OUTPUT_BYTES) {
            return null;
        }

        require_once __DIR__.'/../../resources/php/woff2/runtime.php';
        if (PHP_INT_SIZE < 8 || isset($GLOBALS['__bloodpdfWoff2M'])) {
            return null;
        }

        try {
            Decoder\__init($this->timeout);
            Decoder\__mem_write(Decoder\BUFFER, $bytes);
            $length = Decoder\__invoke('decode', strlen($bytes));
            Decoder\__deadline();
            if ($length < 12 || $length > self::MAX_PHP_OUTPUT_BYTES) {
                return null;
            }

            $font = Decoder\__mem_read(Decoder\BUFFER, $length);

            return str_starts_with($font, "\x00\x01\x00\x00") ? $font : null;
        } catch (Throwable) {
            return null;
        } finally {
            Decoder\__reset();
        }
    }
}
