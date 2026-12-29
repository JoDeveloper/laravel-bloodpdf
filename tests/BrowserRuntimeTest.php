<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use HeadlessChromium\AutoDiscover;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use JoDeveloper\LaravelPdf\Browser\BrowserRuntime;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use JoDeveloper\LaravelPdf\RenderException;
use PHPUnit\Framework\Attributes\DataProvider;
use ZipArchive;

final class BrowserRuntimeTest extends TestCase
{
    private string $scratch;

    protected function setUp(): void
    {
        parent::setUp();
        $this->scratch = sys_get_temp_dir().'/bloodpdf-browser-runtime-'.bin2hex(random_bytes(6));
        mkdir($this->scratch, 0700, true);
        $this->beforeApplicationDestroyed(fn () => File::deleteDirectory($this->scratch));
    }

    #[DataProvider('supportedPlatforms')]
    public function test_maps_supported_platforms(string $family, string $machine, string $platform): void
    {
        self::assertSame($platform, BrowserRuntime::platform($family, $machine));
        $manifest = json_decode(file_get_contents(__DIR__.'/../resources/browser.json'), true, flags: JSON_THROW_ON_ERROR);
        self::assertMatchesRegularExpression('/^[a-f0-9]{64}$/D', $manifest['platforms'][$platform]['sha256']);
        self::assertGreaterThan(0, $manifest['platforms'][$platform]['size']);
    }

    public static function supportedPlatforms(): array
    {
        return [
            'Linux x64' => ['Linux', 'x86_64', 'linux64'],
            'Linux ARM64' => ['Linux', 'aarch64', 'linux-arm64'],
            'macOS Intel' => ['Darwin', 'x86_64', 'mac-x64'],
            'macOS Apple Silicon' => ['Darwin', 'arm64', 'mac-arm64'],
            'Windows x64' => ['Windows', 'AMD64', 'win64'],
        ];
    }

    public function test_returns_null_for_unsupported_platforms(): void
    {
        self::assertNull(BrowserRuntime::platform('FreeBSD', 'x86_64'));
        self::assertNull(BrowserRuntime::platform('Windows', 'arm64'));
    }

    public function test_explicit_path_wins_even_when_it_does_not_exist(): void
    {
        $discovery = $this->createMock(AutoDiscover::class);
        $discovery->expects(self::never())->method('guessChromeBinaryPath');
        $runtime = new BrowserRuntime(null, new Factory, $discovery);

        self::assertSame('/configured/chrome', $runtime->resolve('/configured/chrome'));
    }

    public function test_detected_executable_wins_over_managed_download(): void
    {
        $chrome = PHP_BINARY;
        $discovery = $this->createStub(AutoDiscover::class);
        $discovery->method('guessChromeBinaryPath')->willReturn($chrome);
        $runtime = new BrowserRuntime(null, new Factory, $discovery);

        self::assertSame($chrome, $runtime->resolve());
    }

    public function test_download_disabled_reports_how_to_prepare_the_browser(): void
    {
        $http = $this->http();
        $this->app->instance(BrowserRuntime::class, $this->runtime($http));
        config(['bloodpdf.browser.chrome_path' => null, 'bloodpdf.browser.auto_download' => false]);

        try {
            Pdf::html('<p>Offline</p>')->browser()->output();
            self::fail('Expected the disabled download to fail.');
        } catch (RenderException $exception) {
            self::assertStringContainsString('disabled', $exception->getMessage());
            self::assertStringContainsString('bloodpdf:prepare-browser', $exception->getMessage());
        }
        $http->assertNothingSent();
    }

    public function test_rejects_a_missing_checksum_before_downloading(): void
    {
        $http = $this->http();
        $runtime = $this->runtime($http, ['size' => 100]);

        try {
            $runtime->prepare();
            self::fail('Expected the invalid browser manifest to fail.');
        } catch (RenderException $exception) {
            self::assertStringContainsString('checksums', $exception->getMessage());
        }
        $http->assertNothingSent();
    }

    public function test_downloads_verifies_and_caches_the_browser_archive(): void
    {
        if (! class_exists(ZipArchive::class)) {
            self::markTestSkipped('PHP zip is required to exercise browser extraction.');
        }

        [$archive, $platform] = $this->archive();
        $http = $this->http($archive);
        $runtime = $this->runtime($http, [
            'sha256' => hash('sha256', $archive),
            'size' => strlen($archive),
        ]);

        $this->app->instance(BrowserRuntime::class, $runtime);
        $this->artisan('bloodpdf:prepare-browser')
            ->expectsOutput('BloodPDF browser is ready.')
            ->assertSuccessful();
        $path = $runtime->prepare(false);
        self::assertFileExists($path);
        self::assertTrue(is_executable($path));
        self::assertStringContainsString('chrome-headless-shell-'.$platform, $path);
        $http->assertSentCount(1);
        $http->assertSent(fn ($request) => $request->url() === "https://storage.googleapis.com/chrome-for-testing-public/123.0.0.1/{$platform}/chrome-headless-shell-{$platform}.zip");

        // A prepared cache entry is reused without making another HTTP request.
        self::assertSame($path, $runtime->resolve(null, false));
        $http->assertSentCount(1);
    }

    public function test_auto_download_errors_do_not_leak_input_or_leave_a_partial_browser(): void
    {
        if (! class_exists(ZipArchive::class)) {
            self::markTestSkipped('PHP zip is required for a first download.');
        }

        $http = new Factory;
        $http->fake(['*' => Http::response('private-server-error', 503)]);
        $this->app->instance(BrowserRuntime::class, $this->runtime($http));
        config(['bloodpdf.browser.chrome_path' => null, 'bloodpdf.browser.auto_download' => true]);

        try {
            Pdf::html('private-report')->exact()->output();
            self::fail('The failed download must stop rendering.');
        } catch (RenderException $exception) {
            self::assertStringContainsString('HTTP 503', $exception->getMessage());
            self::assertStringNotContainsString('private-', $exception->getMessage());
            self::assertNull($exception->getPrevious());
        }
        $http->assertSentCount(1);
        self::assertSame([], glob($this->scratch.'/cache/*/*.tmp-*') ?: []);
    }

    public function test_a_dropped_connection_can_be_retried_without_leaving_a_partial_browser(): void
    {
        if (! class_exists(ZipArchive::class)) {
            self::markTestSkipped('PHP zip is required to exercise browser extraction.');
        }

        [$archive] = $this->archive();
        $http = new Factory;
        $http->fake(['*' => Http::sequence()->pushFailedConnection('private-network-error')->push($archive)]);
        $runtime = $this->runtime($http, [
            'sha256' => hash('sha256', $archive),
            'size' => strlen($archive),
        ]);

        try {
            $runtime->prepare();
            self::fail('Expected the connection error to stop extraction.');
        } catch (RenderException $exception) {
            self::assertStringContainsString('BLOODPDF_BROWSER_DOWNLOAD_TIMEOUT', $exception->getMessage());
            self::assertStringNotContainsString('private-network-error', $exception->getMessage());
        }
        self::assertSame([], glob($this->scratch.'/cache/*/*.tmp-*') ?: []);
        self::assertFileExists($runtime->prepare());
    }

    public function test_rejects_an_archive_with_an_invalid_checksum_and_cleans_staging_files(): void
    {
        if (! class_exists(ZipArchive::class)) {
            self::markTestSkipped('PHP zip is required to exercise browser extraction.');
        }

        [$archive] = $this->archive();
        $runtime = $this->runtime($this->http($archive), [
            'sha256' => str_repeat('0', 64),
            'size' => strlen($archive),
        ]);

        try {
            $runtime->prepare();
            self::fail('Expected the invalid checksum to fail.');
        } catch (RenderException $exception) {
            self::assertStringContainsString('SHA-256', $exception->getMessage());
        }

        self::assertSame([], glob($this->scratch.'/cache/*/*.tmp-*') ?: []);
    }

    private function runtime(Factory $http, ?array $build = null): BrowserRuntime
    {
        $platform = BrowserRuntime::platform(PHP_OS_FAMILY, php_uname('m'));
        if ($platform === null) {
            self::markTestSkipped('No managed browser is available for this test platform.');
        }

        $build ??= ['sha256' => str_repeat('a', 64), 'size' => 1];
        $manifest = $this->scratch.'/manifest.json';
        file_put_contents($manifest, json_encode([
            'version' => '123.0.0.1',
            'platforms' => [$platform => $build],
        ], JSON_THROW_ON_ERROR));

        $discovery = $this->createStub(AutoDiscover::class);
        $discovery->method('guessChromeBinaryPath')->willReturn($this->scratch.'/missing');

        return new BrowserRuntime($this->scratch.'/cache', $http, $discovery, $manifest);
    }

    private function http(?string $archive = null): Factory
    {
        $http = new Factory;
        $http->fake(['*' => Http::response($archive ?? '')]);

        return $http;
    }

    /** @return array{string, string} */
    private function archive(): array
    {
        $platform = BrowserRuntime::platform(PHP_OS_FAMILY, php_uname('m'));
        if ($platform === null) {
            self::markTestSkipped('No managed browser is available for this test platform.');
        }

        $binary = 'chrome-headless-shell'.($platform === 'win64' ? '.exe' : '');
        $archivePath = $this->scratch.'/browser.zip';
        $zip = new ZipArchive;
        self::assertTrue($zip->open($archivePath, ZipArchive::CREATE | ZipArchive::OVERWRITE));
        self::assertTrue($zip->addFromString('chrome-headless-shell-'.$platform.'/'.$binary, 'tiny test executable'));
        self::assertTrue($zip->close());

        return [(string) file_get_contents($archivePath), $platform];
    }
}
