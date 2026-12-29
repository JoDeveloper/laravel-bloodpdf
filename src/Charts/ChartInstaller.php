<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Charts;

use Illuminate\Http\Client\Factory;
use JoDeveloper\LaravelPdf\BundledBinaries;
use RuntimeException;

final class ChartInstaller
{
    public function __construct(
        ?Factory $http = null,
        private readonly ?string $checksumsPath = null,
    ) {}

    /** Keeps the previous entry point while verifying the bundled helper offline. */
    public function install(): bool
    {
        $this->verify();

        return false;
    }

    /** Verifies the platform binary shipped with the package. */
    public function verify(): string
    {
        $binary = BundledBinaries::charts();
        if ($binary === null || ! is_executable($binary)) {
            throw new RuntimeException('The bundled chart renderer is missing or not executable. Check the Composer install and set BLOODPDF_CHARTS_BINARY to a compatible executable if needed.');
        }

        $checksum = $this->checksumFor(basename($binary));
        $actualChecksum = hash_file('sha256', $binary);
        if (! is_string($actualChecksum) || ! hash_equals($checksum, $actualChecksum)) {
            throw new RuntimeException('The bundled chart renderer failed its SHA-256 check. Reinstall the package or set BLOODPDF_CHARTS_BINARY to a compatible executable.');
        }

        return $binary;
    }

    /** Returns the release asset name for a supported platform. */
    public static function assetFor(string $osFamily, string $machine): string
    {
        $platform = BundledBinaries::platform($osFamily, $machine);
        if ($platform === null) {
            throw new RuntimeException("Chart binaries are not available for {$osFamily} {$machine}.");
        }

        return 'bloodpdf-echarts-'.$platform['os'].'-'.$platform['architecture'].$platform['suffix'];
    }

    private function checksumFor(string $asset): string
    {
        $path = $this->checksumsPath ?? __DIR__.'/../../resources/charts/SHA256SUMS';
        $lines = @file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            throw new RuntimeException('The chart binary checksum manifest is unavailable. Reinstall the package.');
        }

        foreach ($lines as $line) {
            if (preg_match('/^([a-fA-F0-9]{64})  (.+)$/', $line, $matches) === 1 && $matches[2] === $asset) {
                return strtolower($matches[1]);
            }
        }

        throw new RuntimeException("No pinned checksum is available for {$asset}. Reinstall the package.");
    }
}
