<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\NativeRuntime;
use JoDeveloper\LaravelPdf\Renderers\NativeWorker;
use JoDeveloper\LaravelPdf\RenderException;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

final class NativeWorkerTest extends TestCase
{
    protected function setUp(): void
    {
        if (! NativeWorker::supports([], '') || ! NativeRuntime::canExecute(BundledBinaries::bloodpdf())) {
            self::markTestSkipped('Requires a bundled executable and selectable process pipes.');
        }
    }

    public function test_worker_rotates_at_document_and_byte_limits(): void
    {
        $worker = new NativeWorker;
        $command = [BundledBinaries::bloodpdf(), '--stdin', '--output', '-'];
        for ($i = 0; $i <= NativeWorker::MAX_DOCUMENTS; $i++) {
            self::assertSame($i % NativeWorker::MAX_DOCUMENTS, $worker->render($command, "<p>$i</p>", 10)[2]);
        }

        $html = '<!--'.str_repeat('x', NativeWorker::MAX_BYTES / 2).'--><p>Long</p>';
        self::assertSame(1, $worker->render($command, $html, 10)[2]);
        self::assertSame(0, $worker->render($command, $html, 10)[2]);
        self::assertSame(0, $worker->render([...$command, '--tagged'], '<p>New settings</p>', 10)[2]);
    }

    public function test_large_binary_responses_are_read_to_the_frame_boundary(): void
    {
        $worker = new NativeWorker;
        $script = <<<'PHP'
        for ($i = 0; $i < 2; $i++) {
            fread(STDIN, 4);
            $pdf = '%PDF-'.fread(STDIN, 1).str_repeat("\x00\xff", 100000).'%%EOF';
            echo pack('N', strlen($pdf)), $pdf;
        }
        PHP;
        foreach (['a', 'b'] as $index => $html) {
            $response = $worker->render([PHP_BINARY, '-n', '-r', $script, '--'], $html, 10);
            self::assertSame(['%PDF-'.$html.str_repeat("\x00\xff", 100000).'%%EOF', '', $index], $response);
        }
    }

    #[TestWith(['echo "abc";', 'incomplete worker response'])]
    #[TestWith(['echo pack("N", 500), "short";', 'incomplete worker response'])]
    #[TestWith(['echo pack("N", 3), "bad";', 'invalid or incomplete PDF'])]
    #[TestWith(['fwrite(STDERR, "render failed"); exit(2);', 'render failed'])]
    #[TestWith(['sleep(10);', 'timed out'])]
    public function test_failed_frame_raises_an_error_and_discards_the_worker(string $failure, string $message): void
    {
        $worker = new NativeWorker;
        try {
            $worker->render([PHP_BINARY, '-n', '-r', 'fread(STDIN, 4); '.$failure, '--'], 'test', 1);
            self::fail('Expected the worker to fail.');
        } catch (RenderException $exception) {
            self::assertStringContainsString($message, $exception->getMessage());
        }

        [$pdf, $warnings, $index] = $worker->render([BundledBinaries::bloodpdf(), '--stdin', '--output', '-'], 'ok', 10);
        self::assertStringStartsWith('%PDF-', $pdf);
        self::assertSame('', $warnings);
        self::assertSame(0, $index);
    }
}
