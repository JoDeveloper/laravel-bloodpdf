<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Browser;

use HeadlessChromium\AutoDiscover;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory;
use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\RenderException;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Filesystem\Path;
use Throwable;
use ZipArchive;

final class BrowserRuntime
{
    public function __construct(
        private readonly ?string $cachePath,
        private readonly ?Factory $http = null,
        private readonly AutoDiscover $discovery = new AutoDiscover,
        private readonly string $manifestPath = __DIR__.'/../../resources/browser.json',
        private readonly int $downloadTimeout = 180,
    ) {}

    public function resolve(?string $chromePath = null, bool $autoDownload = true): string
    {
        if ($chromePath !== null && $chromePath !== '') {
            return $chromePath;
        }

        $detected = $this->discovery->guessChromeBinaryPath();
        if ($detected !== '' && $detected === ($_SERVER['CHROME_PATH'] ?? null)) {
            return $detected;
        }
        if (Path::isAbsolute($detected) && is_file($detected) && is_executable($detected)) {
            return $detected;
        }

        return $this->prepare($autoDownload);
    }

    public static function platform(string $osFamily, string $machine): ?string
    {
        $target = BundledBinaries::platform($osFamily, $machine);
        if ($target === null) {
            return null;
        }

        return match ($target['os']) {
            'linux' => $target['architecture'] === 'x64' ? 'linux64' : 'linux-arm64',
            'macos' => 'mac-'.$target['architecture'],
            'windows' => 'win64',
        };
    }

    /** Prepare the private browser independently of any installed desktop browser. */
    public function prepare(bool $allowDownload = true): string
    {
        $platform = self::platform(PHP_OS_FAMILY, php_uname('m'));
        if ($platform === null) {
            throw new RenderException('No managed browser is available for this platform. Set BLOODPDF_CHROME_PATH.');
        }

        if (! $this->cachePath || ! Path::isAbsolute($this->cachePath) || str_contains($this->cachePath, '://')) {
            throw new RenderException('Set BLOODPDF_BROWSER_CACHE to an absolute, private directory or set BLOODPDF_CHROME_PATH.');
        }

        try {
            [$version, $build] = $this->release($platform);
            $name = 'chrome-headless-shell-'.$platform;
            $binary = 'chrome-headless-shell'.($platform === 'win64' ? '.exe' : '');
            $target = $this->cachePath.'/'.$version.'/'.$name;
            $path = $target.'/'.$binary;

            if ($this->ready($path)) {
                return $path;
            }
            if (! $allowDownload) {
                throw new RenderException('Browser download is disabled. Run php artisan bloodpdf:prepare-browser or set BLOODPDF_CHROME_PATH.');
            }
            if (! class_exists(ZipArchive::class)) {
                throw new RenderException('Enable PHP zip to prepare the browser or set BLOODPDF_CHROME_PATH.');
            }
            if ($this->downloadTimeout < 1) {
                throw new RenderException('BLOODPDF_BROWSER_DOWNLOAD_TIMEOUT must be a positive number of seconds.');
            }

            $files = new Filesystem;
            $files->mkdir(dirname($target), 0700);
            $lock = fopen($target.'.lock', 'c');
            if (! $lock || ! flock($lock, LOCK_EX)) {
                throw new RenderException('Cannot lock the browser cache. Check BLOODPDF_BROWSER_CACHE permissions.');
            }

            try {
                // Another worker may have completed the same download while we waited.
                clearstatcache();
                if (! $this->ready($path)) {
                    $url = "https://storage.googleapis.com/chrome-for-testing-public/{$version}/{$platform}/{$name}.zip";
                    $this->install($files, $url, $build, $target, $binary);
                }
            } finally {
                fclose($lock);
            }

            return $path;
        } catch (RenderException $exception) {
            throw $exception;
        } catch (ConnectionException) {
            throw new RenderException('Browser download interrupted. Check access to storage.googleapis.com and BLOODPDF_BROWSER_DOWNLOAD_TIMEOUT, then retry php artisan bloodpdf:prepare-browser.');
        } catch (Throwable) {
            throw new RenderException('Cannot prepare the browser. Check the private cache permissions and network access to storage.googleapis.com, or set BLOODPDF_CHROME_PATH.');
        }
    }

    /** @return array{string, array{sha256: string, size: int}} */
    private function release(string $platform): array
    {
        $manifest = json_decode((string) @file_get_contents($this->manifestPath), true);
        $version = $manifest['version'] ?? '';
        $build = $manifest['platforms'][$platform] ?? [];
        if (! preg_match('/^\d+\.\d+\.\d+\.\d+$/D', $version)
            || ! preg_match('/^[a-f0-9]{64}$/D', $build['sha256'] ?? '')
            || ! is_int($build['size'] ?? null) || $build['size'] < 1) {
            throw new RenderException('Missing or invalid browser checksums. Reinstall the package or set BLOODPDF_CHROME_PATH.');
        }

        return [$version, $build];
    }

    private function ready(string $path): bool
    {
        if (! is_dir(dirname($path))) {
            return false;
        }

        if (is_link(dirname($path)) || is_link($path) || ! is_file($path) || ! is_executable($path)) {
            throw new RenderException('The cached browser is incomplete or not executable. Check BLOODPDF_BROWSER_CACHE or set BLOODPDF_CHROME_PATH.');
        }

        return true;
    }

    /** @param array{sha256: string, size: int} $build */
    private function install(Filesystem $files, string $url, array $build, string $target, string $binary): void
    {
        $stage = $target.'.tmp-'.bin2hex(random_bytes(8));
        $files->mkdir($stage, 0700);
        try {
            $archive = $stage.'/browser.zip';
            $response = ($this->http ?? new Factory)->withoutRedirecting()->connectTimeout(10)->timeout($this->downloadTimeout)
                ->withOptions(['progress' => static function ($total, $received) use ($build): void {
                    if (max($total, $received) > $build['size']) {
                        throw new RenderException('Browser download exceeds the expected archive size.');
                    }
                }])
                ->sink($archive)->get($url);

            // Close the download handle before extraction and cleanup on Windows.
            $response->close();
            if (! $response->ok()) {
                throw new RenderException('Browser download failed (HTTP '.$response->status().'). Retry php artisan bloodpdf:prepare-browser or set BLOODPDF_CHROME_PATH.');
            }
            if (filesize($archive) !== $build['size'] || ! hash_equals($build['sha256'], hash_file('sha256', $archive))) {
                throw new RenderException('Browser download failed its size or SHA-256 check. No browser was installed.');
            }

            $zip = new ZipArchive;
            if ($zip->open($archive, ZipArchive::RDONLY) !== true) {
                throw new RenderException('Cannot open the verified browser archive.');
            }
            try {
                if (! $zip->extractTo($stage)) {
                    throw new RenderException('Cannot extract the verified browser archive.');
                }
            } finally {
                $zip->close();
            }

            $source = $stage.'/'.basename($target);
            if (PHP_OS_FAMILY !== 'Windows') {
                $files->chmod($source.'/'.$binary, 0700);
            }
            if (! $this->ready($source.'/'.$binary) || ! rename($source, $target)) {
                throw new RenderException('Cannot prepare the private browser executable. Check BLOODPDF_BROWSER_CACHE permissions.');
            }
        } finally {
            $files->remove($stage);
        }
    }
}
