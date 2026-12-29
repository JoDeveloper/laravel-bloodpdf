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
