<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use Illuminate\Support\HtmlString;
use InvalidArgumentException;
use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use JoDeveloper\LaravelPdf\NativeRuntime;
use JoDeveloper\LaravelPdf\RenderException;
use PHPUnit\Framework\Attributes\DataProvider;

final class EChartsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->app['config']->set('bloodpdf.charts.timeout', 1);
    }

    public function test_facade_returns_inline_html_string_from_renderer(): void
    {
        $this->setRenderer('<svg width="320" height="180" xmlns="http://www.w3.org/2000/svg"><circle cx="10" cy="10" r="2"/></svg>');

        $chart = Pdf::chart(['series' => [['type' => 'bar', 'data' => [1, 2]]]], 320, 180);

        self::assertInstanceOf(HtmlString::class, $chart);
        self::assertStringStartsWith('<svg ', $chart->toHtml());
        self::assertStringContainsString('<circle', $chart->toHtml());
    }

    public function test_bundled_chart_binary_renders_without_environment_overrides(): void
    {
        if (BundledBinaries::charts() === null) {
            self::markTestSkipped('No chart renderer is bundled for this platform.');
        }

        config(['bloodpdf.binary' => null]);
        $chart = Pdf::chart(['series' => [['type' => 'pie', 'data' => [['value' => 1], ['value' => 2]]]]], 320, 180);

        self::assertStringStartsWith('<svg', $chart->toHtml());
        self::assertStringContainsString('width="320"', $chart->toHtml());
    }

    public function test_php_chart_output_matches_the_worker_and_can_be_embedded_in_a_pdf_view(): void
    {
        config(['bloodpdf.runtime' => 'auto', 'bloodpdf.binary' => null]);
        $option = [
            'type' => 'line',
            'data' => [
                'labels' => ['North', 'South', 'West'],
                'datasets' => [[
                    'label' => 'Orders',
                    'data' => [4, 9, 6],
                    'borderColor' => '#1367ae',
                    'backgroundColor' => 'rgba(19, 103, 174, 0.2)',
                    'pointRadius' => 3,
                ]],
            ],
            'options' => [
                'plugins' => ['title' => ['display' => true, 'text' => 'Regional orders']],
                'scales' => ['y' => ['beginAtZero' => true]],
            ],
        ];

        $nativeSvg = Pdf::chart($option, 320, 160)->toHtml();
        $nativePdf = Pdf::view('chart', compact('option'))->paperSize('320px 160px')->margin(0)->output();

        config(['bloodpdf.runtime' => 'php']);
        $phpSvg = Pdf::chart($option, 320, 160)->toHtml();
        $phpPdf = Pdf::view('chart', compact('option'))->paperSize('320px 160px')->margin(0)->output();

        self::assertSame($nativeSvg, $phpSvg);
        self::assertSame($nativePdf, $phpPdf);
        self::assertStringContainsString('Regional orders', $phpSvg);
        self::assertStringContainsString('North', $phpSvg);
        self::assertStringContainsString('Orders', $phpSvg);
    }

    #[DataProvider('supportedSeries')]
    public function test_accepts_supported_chart_types(string $type): void
    {
        $this->setRenderer('<svg width="1" height="1"></svg>');
        self::assertInstanceOf(HtmlString::class, Pdf::chart(['series' => [['type' => $type]]], 1, 1));
    }

    public static function supportedSeries(): array
    {
        return ['bar' => ['bar'], 'line' => ['line'], 'pie and doughnut' => ['pie']];
    }

    public function test_rejects_unsupported_series_before_running_binary(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Pdf::chart(['series' => [['type' => 'unknown']]], 10, 10);
    }

    #[DataProvider('invalidDimensions')]
    public function test_rejects_dimensions_outside_supported_range(int $width, int $height): void
    {
        $this->expectException(InvalidArgumentException::class);
        Pdf::chart(['series' => [['type' => 'line']]], $width, $height);
    }

    public static function invalidDimensions(): array
    {
        return ['zero width' => [0, 10], 'oversize height' => [10, 4097], 'negative' => [-1, 10]];
    }

    public function test_rejects_payload_over_one_mib(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Pdf::chart(['series' => [['type' => 'line', 'data' => str_repeat('x', 1_048_576)]]], 10, 10);
    }

    #[DataProvider('invalidOptions')]
    public function test_rejects_invalid_chart_data_before_starting_a_process(mixed $value): void
    {
        $this->app['config']->set('bloodpdf.binary', '/missing');
        $this->expectException(InvalidArgumentException::class);
        Pdf::chart(['series' => [['type' => 'pie', 'data' => [$value]]]], 320, 160);
    }

    public static function invalidOptions(): array
    {
        return [
            'object' => [new \stdClass],
            'infinite number' => [INF],
            'invalid UTF-8' => ["\xff"],
            'prototype key' => [['__proto__' => []]],
        ];
    }

    public function test_renderer_failure_is_generic_and_does_not_leak_process_output(): void
    {
        $this->setRenderer('', 'sensitive chart data', 1);
        try {
            Pdf::chart(['series' => [['type' => 'line']]], 10, 10);
            self::fail('Expected renderer failure.');
        } catch (RenderException $exception) {
            self::assertSame('The chart renderer failed.', $exception->getMessage());
            self::assertStringNotContainsString('sensitive chart data', $exception->getMessage());
        }
    }

    public function test_invalid_svg_is_rejected(): void
    {
        $this->setRenderer('<svg width="10" height="10"><script>alert(1)</script></svg>');
        $this->expectException(RenderException::class);
        Pdf::chart(['series' => [['type' => 'pie']]], 10, 10);
    }

    #[DataProvider('unsafeSvg')]
    public function test_rejects_inline_svg_with_active_or_external_content(string $svg): void
    {
        $this->setRenderer($svg);
        $this->expectException(RenderException::class);
        Pdf::chart(['series' => [['type' => 'line']]], 10, 10);
    }

    public static function unsafeSvg(): array
    {
        return [
            'external href' => ['<svg width="10" height="10"><a href="https://example.com">x</a></svg>'],
            'unrequested tile' => ['<svg width="10" height="10"><pattern id="bp-fake"><image href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAIAAAACCAIAAAD91JpzAAAAEklEQVR42mMQDJ38PlWVAUIBACFaBOUBF1CyAAAAAElFTkSuQmCC"/></pattern></svg>'],
            'image outside pattern' => ['<svg width="10" height="10"><image href="#local"/></svg>'],
            'external css reference' => ['<svg width="10" height="10"><path fill="url(https://example.com/a.svg#x)"/></svg>'],
            'event handler' => ['<svg width="10" height="10"><path onload="alert(1)"/></svg>'],
            'doctype' => ['<!DOCTYPE svg><svg width="10" height="10"></svg>'],
        ];
    }

    public function test_renderer_timeout_is_reported_without_child_output(): void
    {
        $this->setRenderer('<svg width="10" height="10"></svg>', 'private child output', 0, 2_000_000);
        $this->app['config']->set('bloodpdf.charts.timeout', 0.1);
        try {
            Pdf::chart(['series' => [['type' => 'line']]], 10, 10);
            self::fail('Expected renderer timeout.');
        } catch (RenderException $exception) {
            self::assertSame('The chart renderer timed out.', $exception->getMessage());
            self::assertStringNotContainsString('private child output', $exception->getMessage());
        }
    }

    public function test_missing_binary_uses_generic_error(): void
    {
        if (! NativeRuntime::allowsProcesses()) {
            self::markTestSkipped('The PHP runtime does not use a configured executable.');
        }

        $this->app['config']->set('bloodpdf.binary', '/no/such/private/path');
        try {
            Pdf::chart(['series' => [['type' => 'line']]], 10, 10);
            self::fail('Expected missing binary failure.');
        } catch (RenderException $exception) {
            self::assertStringContainsString('BLOODPDF_BINARY', $exception->getMessage());
            self::assertStringNotContainsString('/no/such/private/path', $exception->getMessage());
        }
    }

    public function test_identical_chart_requests_reuse_the_cached_svg(): void
    {
        if (! NativeRuntime::allowsProcesses()) {
            self::markTestSkipped('This test uses a custom worker process.');
        }
        if (PHP_OS_FAMILY === 'Windows') {
            self::markTestSkipped('The test renderer uses a POSIX executable script.');
        }
        $path = tempnam(sys_get_temp_dir(), 'bloodpdf-chart-');
        $counter = $path.'.count';
        self::assertNotFalse($path);
        $script = '#!/usr/bin/env php'."\n".'<?php'."\n";
        $script .= '$counter = '.var_export($counter, true).';'."\n";
        $script .= 'file_put_contents($counter, (int) @file_get_contents($counter) + 1);'."\n";
        $script .= 'fwrite(STDOUT, '.var_export('<svg width="10" height="10"></svg>', true).');'."\n";
        file_put_contents($path, $script);
        chmod($path, 0700);
        $this->app['config']->set('bloodpdf.binary', $path);
        $this->beforeApplicationDestroyed(static function () use ($path, $counter): void {
            @unlink($path);
            @unlink($counter);
        });

        $option = ['series' => [['type' => 'line']]];
        $first = Pdf::chart($option, 10, 10);
        $second = Pdf::chart($option, 10, 10);
        self::assertSame($first->toHtml(), $second->toHtml());
        self::assertSame('1', trim((string) file_get_contents($counter)));

        Pdf::chart(['series' => [['type' => 'line', 'data' => [1]]]], 10, 10);
        self::assertSame('2', trim((string) file_get_contents($counter)));
    }

    private function setRenderer(string $output, string $error = '', int $exitCode = 0, int $delayMicros = 0): void
    {
        if (! NativeRuntime::allowsProcesses()) {
            self::markTestSkipped('This test uses a custom worker process.');
        }
        if (PHP_OS_FAMILY === 'Windows') {
            self::markTestSkipped('The test renderer uses a POSIX executable script.');
        }
        $path = tempnam(sys_get_temp_dir(), 'bloodpdf-chart-');
        self::assertNotFalse($path);
        $script = '#!/usr/bin/env php'."\n".'<?php'."\n";
        $script .= '$input = stream_get_contents(STDIN);'."\n";
        $script .= 'fwrite(STDERR, '.var_export($error, true).');'."\n";
        $script .= 'usleep('.$delayMicros.');'."\n";
        $script .= 'fwrite(STDOUT, '.var_export($output, true).');'."\n";
        $script .= 'exit('.$exitCode.');'."\n";
        file_put_contents($path, $script);
        chmod($path, 0700);
        $this->app['config']->set('bloodpdf.binary', $path);
        $this->beforeApplicationDestroyed(static fn () => @unlink($path));
    }
}
