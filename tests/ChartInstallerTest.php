<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use JoDeveloper\LaravelPdf\Charts\ChartInstaller;
use JoDeveloper\LaravelPdf\Charts\ECharts;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;

final class ChartInstallerTest extends TestCase
{
    private string $storagePath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->storagePath = sys_get_temp_dir().'/bloodpdf-chart-test-'.bin2hex(random_bytes(6));
        self::assertTrue(mkdir($this->storagePath, 0755, true));
        $this->app->useStoragePath($this->storagePath);
        $this->beforeApplicationDestroyed(function (): void {
            File::deleteDirectory($this->storagePath);
        });
    }

    #[DataProvider('supportedPlatforms')]
    public function test_resolves_supported_platform_assets(string $family, string $machine, string $asset): void
    {
        self::assertSame($asset, ChartInstaller::assetFor($family, $machine));
    }

    public static function supportedPlatforms(): array
    {
        return [
            'linux x64' => ['Linux', 'x86_64', 'bloodpdf-echarts-linux-x64'],
            'linux arm64' => ['Linux', 'aarch64', 'bloodpdf-echarts-linux-arm64'],
            'macOS x64' => ['Darwin', 'x86_64', 'bloodpdf-echarts-macos-x64'],
            'macOS arm64' => ['Darwin', 'arm64', 'bloodpdf-echarts-macos-arm64'],
            'Windows x64' => ['Windows', 'AMD64', 'bloodpdf-echarts-windows-x64.exe'],
        ];
    }

    #[DataProvider('unsupportedPlatforms')]
    public function test_rejects_unsupported_platforms(string $family, string $machine): void
    {
        $this->expectException(RuntimeException::class);
        ChartInstaller::assetFor($family, $machine);
    }

    public static function unsupportedPlatforms(): array
    {
        return [
            'unknown operating system' => ['FreeBSD', 'x86_64'],
            'unknown architecture' => ['Linux', 'riscv64'],
            'Windows arm64' => ['Windows', 'arm64'],
        ];
    }

    public function test_installs_verified_binary_from_release_asset(): void
    {
        $fixture = "chart-renderer test fixture\0\xFF";
        $asset = ChartInstaller::assetFor(PHP_OS_FAMILY, php_uname('m'));
        $installer = $this->installerFor($asset, $fixture);
        $url = $this->releaseUrl($asset);
        $this->app->instance(ChartInstaller::class, $installer);
        Http::fake([$url => Http::response($fixture, 200)]);

        $this->artisan('bloodpdf:install-charts')->assertSuccessful();
        self::assertSame($fixture, file_get_contents(ECharts::defaultBinary()));
        if (PHP_OS_FAMILY !== 'Windows') {
            self::assertSame(0755, fileperms(ECharts::defaultBinary()) & 0777);
        }
        Http::assertSent(fn (Request $request): bool => $request->url() === $url);
    }

    public function test_release_pins_every_supported_platform(): void
    {
        $manifest = file_get_contents(__DIR__.'/../resources/charts/SHA256SUMS');
        foreach (self::supportedPlatforms() as [, , $asset]) {
            self::assertMatchesRegularExpression('/^[a-f0-9]{64}  '.preg_quote($asset, '/').'$/m', $manifest);
        }
    }

    public function test_skips_download_when_existing_default_binary_matches_pinned_checksum(): void
    {
        $fixture = 'verified chart binary fixture';
        $asset = ChartInstaller::assetFor(PHP_OS_FAMILY, php_uname('m'));
        $this->writeDefaultBinary($fixture);
        $installer = $this->installerFor($asset, $fixture);
        Http::fake();

        self::assertFalse($installer->install());
        Http::assertNothingSent();
    }

    public function test_checksum_failure_preserves_existing_binary(): void
    {
        $existing = 'existing chart binary';
        $asset = ChartInstaller::assetFor(PHP_OS_FAMILY, php_uname('m'));
        $this->writeDefaultBinary($existing);
        $installer = $this->installerFor($asset, 'expected fixture bytes');
        Http::fake([$this->releaseUrl($asset) => Http::response('tampered bytes', 200)]);

        try {
            $installer->install();
            self::fail('Expected a checksum error.');
        } catch (RuntimeException $exception) {
            self::assertStringContainsString('SHA-256', $exception->getMessage());
        }

        self::assertSame($existing, file_get_contents(ECharts::defaultBinary()));
    }

    public function test_http_failure_preserves_existing_binary(): void
    {
        $existing = 'existing chart binary';
        $asset = ChartInstaller::assetFor(PHP_OS_FAMILY, php_uname('m'));
        $this->writeDefaultBinary($existing);
        $installer = $this->installerFor($asset, 'expected fixture bytes');
        Http::fake([$this->releaseUrl($asset) => Http::response('', 404)]);

        try {
            $installer->install();
            self::fail('Expected an HTTP error.');
        } catch (RuntimeException $exception) {
            self::assertStringContainsString('HTTP status 404', $exception->getMessage());
        }

        self::assertSame($existing, file_get_contents(ECharts::defaultBinary()));
    }

    private function installerFor(string $asset, string $fixture): ChartInstaller
    {
        $manifest = $this->storagePath.'/SHA256SUMS';
        file_put_contents($manifest, hash('sha256', $fixture).'  '.$asset."\n");

        return new ChartInstaller(app(Factory::class), $manifest);
    }

    private function writeDefaultBinary(string $contents): void
    {
        $path = ECharts::defaultBinary();
        self::assertTrue(mkdir(dirname($path), 0755, true) || is_dir(dirname($path)));
        file_put_contents($path, $contents);
    }

    private function releaseUrl(string $asset): string
    {
        return 'https://github.com/JoDeveloper/laravel-bloodpdf/releases/download/v1.1.0/'.$asset;
    }
}
