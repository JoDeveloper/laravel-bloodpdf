<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use JoDeveloper\LaravelPdf\Renderers\BrowserRenderer;
use JoDeveloper\LaravelPdf\RenderException;
use JoDeveloper\LaravelPdf\RenderOptions;
use PHPUnit\Framework\TestCase;

final class BrowserRendererTest extends TestCase
{
    public function test_it_rejects_invalid_timeout_configuration(): void
    {
        $this->expectException(RenderException::class);
        $this->expectExceptionMessage('Browser timeout must be a positive number of seconds.');

        new BrowserRenderer(['timeout' => 0]);
    }

    public function test_browser_errors_do_not_expose_input_html(): void
    {
        $secret = 'private-html-token-'.bin2hex(random_bytes(8));
        $renderer = new BrowserRenderer([
            'node_binary' => '/path/that/does/not/exist/node',
            'timeout' => 1,
        ]);

        try {
            $renderer->render('<p>'.$secret.'</p>', false, new RenderOptions);
            self::fail('Expected browser rendering to fail with a missing Node binary.');
        } catch (RenderException $exception) {
            self::assertStringStartsWith('Browser PDF rendering failed (', $exception->getMessage());
            self::assertStringNotContainsString($secret, $exception->getMessage());
            self::assertNull($exception->getPrevious());
        }
    }

    public function test_browser_errors_do_not_expose_url_credentials(): void
    {
        $renderer = new BrowserRenderer([
            'node_binary' => '/path/that/does/not/exist/node',
            'timeout' => 1,
        ]);
        $url = 'https://user:private-token@example.invalid/report';

        try {
            $renderer->screenshot($url, true, new RenderOptions);
            self::fail('Expected browser rendering to fail with a missing Node binary.');
        } catch (RenderException $exception) {
            self::assertStringStartsWith('Browser screenshot rendering failed (', $exception->getMessage());
            self::assertStringNotContainsString('private-token', $exception->getMessage());
            self::assertNull($exception->getPrevious());
        }
    }

    public function test_it_rejects_invalid_viewport_dimensions(): void
    {
        $options = new RenderOptions;
        $options->width = 0;

        try {
            (new BrowserRenderer)->screenshot('<p>test</p>', false, $options);
            self::fail('Expected invalid viewport dimensions to be rejected.');
        } catch (RenderException $exception) {
            self::assertStringStartsWith('Browser screenshot rendering failed (', $exception->getMessage());
        }
    }

    public function test_it_renders_a_pdf_when_chromium_is_configured(): void
    {
        $chromePath = getenv('BLOODPDF_CHROME_PATH');

        if (! is_string($chromePath) || $chromePath === '') {
            self::markTestSkipped('Set BLOODPDF_CHROME_PATH to run browser integration tests.');
        }

        $renderer = new BrowserRenderer($this->browserConfig($chromePath));
        $options = new RenderOptions;
        $options->waitForReady = 'window.reportReady === true';

        $pdf = $renderer->render(
            '<!doctype html><html><head><style>body{background:#123;color:white}</style></head><body><h1>Browser PDF</h1><script>window.reportReady=true</script></body></html>',
            false,
            $options,
        );

        self::assertStringStartsWith('%PDF-', $pdf);
        self::assertMatchesRegularExpression('~/MediaBox\s*\[0 0 59[56](?:\.\d+)? 84[12](?:\.\d+)?\]~', $pdf);
    }

    public function test_an_unfinished_chart_times_out_instead_of_saving_a_blank_report(): void
    {
        $chromePath = getenv('BLOODPDF_CHROME_PATH');
        if (! $chromePath) {
            self::markTestSkipped('Set BLOODPDF_CHROME_PATH to run browser integration tests.');
        }

        $options = new RenderOptions;
        $options->waitForReady = 'window.pdfReady === true';
        $options->waitTimeout = 150;

        $this->expectException(RenderException::class);
        $this->expectExceptionMessage('Browser PDF rendering failed');
        (new BrowserRenderer($this->browserConfig($chromePath)))->render('<canvas></canvas>', false, $options);
    }

    public function test_it_captures_png_at_device_scale_factor_one_when_chromium_is_configured(): void
    {
        $chromePath = getenv('BLOODPDF_CHROME_PATH');

        if (! is_string($chromePath) || $chromePath === '') {
            self::markTestSkipped('Set BLOODPDF_CHROME_PATH to run browser integration tests.');
        }

        $renderer = new BrowserRenderer($this->browserConfig($chromePath));
        $options = new RenderOptions;
        $options->width = 160;
        $options->height = 120;
        $options->fullPage = false;
        $options->waitForReady = 'window.reportReady === true';

        $png = $renderer->screenshot(
            '<!doctype html><html><head><style>*{box-sizing:border-box}body{margin:0;background:#123}main{height:240px}</style></head><body><main></main><script>window.reportReady=true</script></body></html>',
            false,
            $options,
        );

        self::assertStringStartsWith("\x89PNG\r\n\x1a\n", $png);
        self::assertSame(160, unpack('N', substr($png, 16, 4))[1]);
        self::assertSame(120, unpack('N', substr($png, 20, 4))[1]);
    }

    public function test_it_captures_full_page_when_requested_and_chromium_is_configured(): void
    {
        $chromePath = getenv('BLOODPDF_CHROME_PATH');

        if (! is_string($chromePath) || $chromePath === '') {
            self::markTestSkipped('Set BLOODPDF_CHROME_PATH to run browser integration tests.');
        }

        $renderer = new BrowserRenderer($this->browserConfig($chromePath));
        $options = new RenderOptions;
        $options->width = 160;
        $options->height = 120;
        $options->fullPage = true;

        $png = $renderer->screenshot(
            '<!doctype html><html><head><style>body{margin:0}main{height:240px}</style></head><body><main></main></body></html>',
            false,
            $options,
        );

        self::assertStringStartsWith("\x89PNG\r\n\x1a\n", $png);
        self::assertSame(160, unpack('N', substr($png, 16, 4))[1]);
        self::assertGreaterThanOrEqual(240, unpack('N', substr($png, 20, 4))[1]);
    }

    /** @return array{chrome_path: string, node_modules_path?: string} */
    private function browserConfig(string $chromePath): array
    {
        $config = ['chrome_path' => $chromePath];
        $nodeModulesPath = getenv('BLOODPDF_NODE_MODULES_PATH');

        if (is_string($nodeModulesPath) && $nodeModulesPath !== '') {
            $config['node_modules_path'] = $nodeModulesPath;
        }

        return $config;
    }
}
