<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Assets;

use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\RenderException;
use Symfony\Component\Process\Exception\ProcessTimedOutException;
use Symfony\Component\Process\Process;

/** @internal Decode only single TrueType fonts. Let CSS choose another source on failure. */
final class Woff2
{
    private int $attempts = 0;

    public function decode(string $bytes): ?string
    {
        if (strlen($bytes) < 48 || ! str_starts_with($bytes, "wOF2\x00\x01\x00\x00")) {
            return null;
        }

        $binary = BundledBinaries::woff2();
        if ($binary === null || ! is_executable($binary)) {
            return null;
        }
        if (++$this->attempts > 64) {
            throw new RenderException('Too many WOFF2 fonts in the PDF route.');
        }

        $process = new Process([$binary], input: $bytes, timeout: 3);
        try {
            $process->run();
        } catch (ProcessTimedOutException) {
            return null;
        }

        return $process->isSuccessful() ? $process->getOutput() : null;
    }
}
