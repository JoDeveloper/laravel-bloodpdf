<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Charts;

use Illuminate\Http\Client\Factory;
use RuntimeException;
use Throwable;

final class ChartInstaller
{
    private const RELEASE_URL = 'https://github.com/JoDeveloper/laravel-bloodpdf/releases/download/v1.1.0/';

    public function __construct(
        private readonly Factory $http,
        private readonly ?string $checksumsPath = null,
    ) {}

    /** Installs the pinned platform binary, returning false when it is already current. */
    public function install(): bool
    {
        $asset = self::assetFor(PHP_OS_FAMILY, php_uname('m'));
        $checksum = $this->checksumFor($asset);
        $destination = ECharts::defaultBinary();

        if (is_file($destination) && hash_file('sha256', $destination) === $checksum) {
            if (PHP_OS_FAMILY !== 'Windows' && ! is_executable($destination) && ! chmod($destination, 0755)) {
                throw new RuntimeException('Could not make the chart binary executable.');
            }

            return false;
        }

        $response = $this->http
            ->withOptions(['allow_redirects' => ['protocols' => ['https']]])
            ->connectTimeout(15)
            ->timeout(180)
            ->get(self::RELEASE_URL.$asset);

        if (! $response->ok()) {
            throw new RuntimeException("Chart binary download failed with HTTP status {$response->status()}.");
        }

        $binary = $response->body();
        if (! hash_equals($checksum, hash('sha256', $binary))) {
            throw new RuntimeException('Downloaded chart binary did not match its pinned SHA-256 checksum.');
        }

        $directory = dirname($destination);
        if (! is_dir($directory) && ! @mkdir($directory, 0755, true) && ! is_dir($directory)) {
            throw new RuntimeException('Could not create the chart binary directory.');
        }

        $temporary = tempnam($directory, '.bloodpdf-echarts-');
        if ($temporary === false) {
            throw new RuntimeException('Could not create a temporary chart binary file.');
        }

        try {
            $written = file_put_contents($temporary, $binary, LOCK_EX);
            if ($written !== strlen($binary)) {
                throw new RuntimeException('Could not write the downloaded chart binary.');
            }

            if (PHP_OS_FAMILY !== 'Windows' && ! chmod($temporary, 0755)) {
                throw new RuntimeException('Could not make the chart binary executable.');
            }

            if (! @rename($temporary, $destination)) {
                throw new RuntimeException('Could not install the chart binary.');
            }
        } catch (Throwable $exception) {
            @unlink($temporary);
            throw $exception;
        }

        return true;
    }

    /** Returns the release asset name for a supported platform. */
    public static function assetFor(string $osFamily, string $machine): string
    {
        $os = match (strtolower($osFamily)) {
            'linux' => 'linux',
            'darwin', 'macos' => 'macos',
            'windows' => 'windows',
            default => null,
        };
        $architecture = match (strtolower($machine)) {
            'x86_64', 'amd64', 'x64' => 'x64',
            'aarch64', 'arm64' => 'arm64',
            default => null,
        };

        if ($os === null || $architecture === null || $os === 'windows' && $architecture !== 'x64') {
            throw new RuntimeException("Chart binaries are not available for {$osFamily} {$machine}.");
        }

        return 'bloodpdf-echarts-'.$os.'-'.$architecture.($os === 'windows' ? '.exe' : '');
    }

    private function checksumFor(string $asset): string
    {
        $path = $this->checksumsPath ?? __DIR__.'/../../resources/charts/SHA256SUMS';
        $lines = @file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            throw new RuntimeException('The chart binary checksum manifest is unavailable.');
        }

        foreach ($lines as $line) {
            if (preg_match('/^([a-fA-F0-9]{64})  (.+)$/', $line, $matches) === 1 && $matches[2] === $asset) {
                return strtolower($matches[1]);
            }
        }

        throw new RuntimeException("No pinned checksum is available for {$asset}.");
    }
}
