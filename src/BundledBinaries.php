<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf;

/** Resolves the native helpers shipped with the Composer package. */
final class BundledBinaries
{
    public static function bloodpdf(): ?string
    {
        return self::path('bloodpdf');
    }

    public static function charts(): ?string
    {
        return self::path('bloodpdf-echarts');
    }

    /** @return array{os: string, architecture: string, suffix: string}|null */
    public static function platform(?string $osFamily = null, ?string $machine = null): ?array
    {
        $osFamily ??= PHP_OS_FAMILY;
        $machine ??= php_uname('m');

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
            return null;
        }

        return [
            'os' => $os,
            'architecture' => $architecture,
            'suffix' => $os === 'windows' ? '.exe' : '',
        ];
    }

    private static function path(string $name): ?string
    {
        $platform = self::platform();
        if ($platform === null) {
            return null;
        }

        $path = dirname(__DIR__).'/resources/bin/'.$name.'-'.$platform['os'].'-'.$platform['architecture'].$platform['suffix'];

        return is_file($path) ? $path : null;
    }
}
