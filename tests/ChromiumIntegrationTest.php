<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use JoDeveloper\LaravelPdf\Renderers\BrowserRenderer;
use JoDeveloper\LaravelPdf\RenderException;
use JoDeveloper\LaravelPdf\RenderOptions;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Process\Process;

final class ChromiumIntegrationTest extends TestCase
{
    public function test_it_loads_a_local_url_with_chromium(): void
    {
        $renderer = $this->browserRenderer();

        $server = $this->startHttpFixture();
        try {
            $pdf = $renderer->render(
                'http://127.0.0.1:'.$server['port'].'/invoice.blade.php',
                true,
                new RenderOptions,
            );
        } finally {
            $server['process']->stop();
        }

        self::assertStringStartsWith('%PDF-', $pdf);
        self::assertStringContainsString('/Title (Invoice)', $pdf);
    }

    public function test_a_non_success_url_does_not_expose_its_path_or_query(): void
    {
        $renderer = $this->browserRenderer();

        $server = $this->startHttpFixture();
        $path = 'private-path-'.bin2hex(random_bytes(8));
        $query = 'private-query-'.bin2hex(random_bytes(8));

        try {
            $renderer->render(
                'http://127.0.0.1:'.$server['port'].'/'.$path.'?token='.$query,
                true,
                new RenderOptions,
            );
            self::fail('Expected a non-success HTTP response to fail rendering.');
        } catch (RenderException $exception) {
            self::assertStringStartsWith('Browser PDF rendering failed (', $exception->getMessage());
            self::assertStringNotContainsString($path, $exception->getMessage());
            self::assertStringNotContainsString($query, $exception->getMessage());
            self::assertNull($exception->getPrevious());
        } finally {
            $server['process']->stop();
        }
    }

    public function test_it_prints_landscape_letter_with_tags_and_an_outline(): void
    {
        $options = new RenderOptions;
        $options->format = 'Letter';
        $options->landscape = true;
        $options->tagged = true;
        $options->documentOutline = true;

        $pdf = $this->browserRenderer()->render('<h1>Sales</h1><p>Quarterly report</p>', false, $options);

        self::assertMatchesRegularExpression('~/MediaBox\s*\[0 0 792 612\]~', $pdf);
        self::assertStringContainsString('/StructTreeRoot', $pdf);
        self::assertStringContainsString('/Outlines', $pdf);
    }

    public function test_browser_uses_the_requested_paper_unless_css_page_size_is_preferred(): void
    {
        $renderer = $this->browserRenderer();
        $options = new RenderOptions;
        $options->format = 'Letter';
        $html = '<style>@page { size: 4in 6in }</style>Label';

        self::assertMatchesRegularExpression('~/MediaBox\s*\[0 0 612 792\]~', $renderer->render($html, false, $options));

        $options->preferCssPageSize = true;
        self::assertMatchesRegularExpression('~/MediaBox\s*\[0 0 288 432\]~', $renderer->render($html, false, $options));
    }

    public function test_it_applies_paper_size_margins_and_page_ranges(): void
    {
        $options = new RenderOptions;
        $options->paperSize = ['width' => 100, 'height' => 150, 'unit' => 'mm'];
        $options->margins = ['top' => 15, 'right' => 10, 'bottom' => 15, 'left' => 10, 'unit' => 'mm'];
        $options->pageRanges = '2';

        $pdf = $this->browserRenderer()->render(
            '<!doctype html><style>body{margin:0}section{height:65mm;break-inside:avoid}</style>'
                .'<section>First page</section><section>Second page</section>',
            false,
            $options,
        );

        self::assertSame(1, preg_match_all('~/Type\s*/Page\b~', $pdf));
        self::assertMatchesRegularExpression('~/MediaBox\s*\[0 0 28[34](?:\.\d+)? 42[56](?:\.\d+)?\]~', $pdf);
    }

    public function test_it_omits_a_white_page_caused_by_padding_below_a_chart(): void
    {
        $pdf = $this->browserRenderer()->render(<<<'HTML'
            <!doctype html>
            <body style="margin:0;background:white">
            <main style="display:flex;padding:10px">
                <div style="min-height:246px">
                    Sales
                    <svg width="380" height="190"><rect width="80" height="150" fill="teal"/></svg>
                </div>
            </main>
            HTML, false, $this->shortPaper());

        self::assertSame(1, preg_match_all('~/Type\s*/Page\b~', $pdf));
        self::assertMatchesRegularExpression('~/MediaBox\s*\[0 0 600 19[45](?:\.\d+)?\]~', $pdf);
        self::assertStringContainsString('/StructTreeRoot', $pdf);
    }

    public function test_it_keeps_both_printed_pages_when_only_trailing_whitespace_reaches_a_third(): void
    {
        $pdf = $this->browserRenderer()->render(
            '<!doctype html><body style="margin:0"><div style="height:260px">First</div>'
                .'<div style="height:266px">Second</div>',
            false,
            $this->shortPaper(),
        );

        self::assertSame(2, preg_match_all('~/Type\s*/Page\b~', $pdf));
    }

    public function test_it_keeps_one_pixel_of_color_on_the_next_sheet(): void
    {
        $pdf = $this->browserRenderer()->render(
            '<!doctype html><body style="margin:0"><div style="height:261px;background:teal">Sales</div>',
            false,
            $this->shortPaper(),
        );

        self::assertSame(2, preg_match_all('~/Type\s*/Page\b~', $pdf));
    }

    public function test_it_keeps_an_unpainted_link_on_the_next_sheet(): void
    {
        $pdf = $this->browserRenderer()->render(
            '<!doctype html><body style="margin:0"><div style="height:260px">Sales</div>'
                .'<a href="https://example.org/" style="display:block;height:6px"></a>',
            false,
            $this->shortPaper(),
        );

        self::assertSame(2, preg_match_all('~/Type\s*/Page\b~', $pdf));
        self::assertStringContainsString('/Annots', $pdf);
    }

    public function test_it_preserves_an_explicit_blank_page_break(): void
    {
        $pdf = $this->browserRenderer()->render(
            '<!doctype html><body style="margin:0"><div style="height:260px">Sales</div>'
                .'<div style="break-before:page;height:6px"></div>',
            false,
            $this->shortPaper(),
        );

        self::assertSame(2, preg_match_all('~/Type\s*/Page\b~', $pdf));
    }

    public function test_it_preserves_a_positioned_element_beyond_the_body(): void
    {
        $pdf = $this->browserRenderer()->render(
            '<!doctype html><body style="margin:0;height:266px">Sales'
                .'<div style="position:absolute;top:262px;width:10px;height:1px;background:teal"></div>',
            false,
            $this->shortPaper(),
        );

        self::assertSame(2, preg_match_all('~/Type\s*/Page\b~', $pdf));
    }

    public function test_it_honors_an_explicit_range_including_a_blank_last_page(): void
    {
        $options = $this->shortPaper();
        $options->pageRanges = '1-2';
        $pdf = $this->browserRenderer()->render(
            '<!doctype html><body style="margin:0"><div style="height:266px">Sales</div>',
            false,
            $options,
        );

        self::assertSame(2, preg_match_all('~/Type\s*/Page\b~', $pdf));
    }

    private function shortPaper(): RenderOptions
    {
        $options = new RenderOptions;
        $options->width = 800;
        $options->height = 260;
        $options->paperSize = ['width' => 800, 'height' => 260, 'unit' => 'px'];

        return $options;
    }

    private function browserRenderer(): BrowserRenderer
    {
        $path = getenv('BLOODPDF_CHROME_PATH');
        if (! is_string($path) || $path === '') {
            self::markTestSkipped('Set BLOODPDF_CHROME_PATH to run Chromium integration tests.');
        }

        return new BrowserRenderer(['chrome_path' => $path]);
    }

    /** @return array{process: Process, port: int} */
    private function startHttpFixture(): array
    {
        $socket = stream_socket_server('tcp://127.0.0.1:0', $errorCode, $errorMessage);
        self::assertIsResource($socket, $errorMessage.' ('.$errorCode.').');
        $address = stream_socket_get_name($socket, false);
        fclose($socket);
        self::assertIsString($address);
        $port = (int) substr(strrchr($address, ':'), 1);

        $process = new Process([
            PHP_BINARY,
            '-S',
            '127.0.0.1:'.$port,
            '-t',
            __DIR__.'/Fixtures',
        ]);
        $process->start();

        $deadline = microtime(true) + 5;
        do {
            if (! $process->isRunning()) {
                $output = trim($process->getErrorOutput());
                self::fail('The loopback fixture server exited before starting. '.$output);
            }

            $probe = @fsockopen('127.0.0.1', $port, $probeError, $probeMessage, 0.05);
            if (is_resource($probe)) {
                fclose($probe);

                return ['process' => $process, 'port' => $port];
            }

            usleep(20_000);
        } while (microtime(true) < $deadline);

        $process->stop();
        self::fail('The loopback fixture server did not start.');
    }
}
