<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Http;
use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Charts\ChartInstaller;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;

final class ChartInstallerTest extends TestCase
{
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

    public function test_all_shipped_workers_match_their_checksums(): void
    {
        $resources = __DIR__.'/../resources';
        $charts = file_get_contents($resources.'/charts/SHA256SUMS');
        $workers = file_get_contents($resources.'/SHA256SUMS');
        foreach (self::supportedPlatforms() as [, , $chart]) {
            $worker = str_replace('bloodpdf-echarts-', 'bloodpdf-', $chart);
            foreach ([$chart => $charts, $worker => $workers] as $file => $manifest) {
                $path = $resources.'/bin/'.$file;
                self::assertFileExists($path);
                self::assertStringContainsString(hash_file('sha256', $path).'  '.$file."\n", $manifest);
            }
        }
    }

    public function test_artisan_command_verifies_the_bundled_renderer_without_network_access(): void
    {
        if (BundledBinaries::charts() === null) {
            self::markTestSkipped('No chart renderer is bundled for this platform.');
        }

        $this->artisan('bloodpdf:install-charts')->expectsOutput('BloodPDF chart renderer is ready.')->assertSuccessful();
    }

    public function test_previous_installer_method_now_verifies_offline(): void
    {
        if (BundledBinaries::charts() !== null) {
            Http::fake();
            self::assertFalse(app(ChartInstaller::class)->install());
            Http::assertNothingSent();

            return;
        }

        $this->expectException(RuntimeException::class);
        app(ChartInstaller::class)->install();
    }

    public function test_invalid_checksum_manifest_reports_corrupt_packaged_renderer(): void
    {
        $binary = BundledBinaries::charts();
        if ($binary === null) {
            self::markTestSkipped('No chart renderer is bundled for this platform.');
        }

        $asset = ChartInstaller::assetFor(PHP_OS_FAMILY, php_uname('m'));
        $manifest = tempnam(sys_get_temp_dir(), 'bloodpdf-checksum-');
        self::assertNotFalse($manifest);
        file_put_contents($manifest, str_repeat('0', 64).'  '.$asset."\n");
        $this->beforeApplicationDestroyed(static fn () => @unlink($manifest));

        try {
            (new ChartInstaller(app(Factory::class), $manifest))->verify();
            self::fail('Expected a checksum error.');
        } catch (RuntimeException $exception) {
            self::assertStringContainsString('SHA-256', $exception->getMessage());
            self::assertStringContainsString('BLOODPDF_CHARTS_BINARY', $exception->getMessage());
        }
    }
}
