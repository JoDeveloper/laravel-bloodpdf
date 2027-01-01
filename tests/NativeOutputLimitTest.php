<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use JoDeveloper\LaravelPdf\NativeRuntime;
use JoDeveloper\LaravelPdf\RenderException;
use JoDeveloper\LaravelPdf\RenderOptions;
use JoDeveloper\LaravelPdf\Renderers\NativeBatchOutput;
use JoDeveloper\LaravelPdf\Renderers\NativeRenderer;
use JoDeveloper\LaravelPdf\Renderers\NativeWorker;
use JoDeveloper\LaravelPdf\Renderers\RenderLimits;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Process\Process;

final class NativeOutputLimitTest extends TestCase
{
    public function test_a_fresh_renderer_stops_when_small_output_chunks_cross_the_pdf_limit(): void
    {
        $this->requireProcessSupport();
        $chunk = 512;
        $iterations = intdiv(RenderLimits::MAX_PDF_BYTES, $chunk) + 1;
        $path = $this->script("for (\$i = 0; \$i < {$iterations}; ++\$i) fwrite(STDOUT, str_repeat('x', {$chunk}));");

        try {
            $this->expectException(RenderException::class);
            $this->expectExceptionMessage('allowed PDF output');
            (new NativeRenderer($path, 5))->render('<p>bounded</p>', new RenderOptions);
        } finally {
            @unlink($path);
        }
    }

    public function test_reusable_worker_rejects_an_oversized_frame_and_recovers_for_the_next_request(): void
    {
        $this->requireProcessSupport();
        $marker = tempnam(sys_get_temp_dir(), 'bloodpdf-limit-marker-');
        self::assertIsString($marker);
        @unlink($marker);
        $path = $this->script(<<<'PHP'
$length = unpack('N', fread(STDIN, 4))[1];
fread(STDIN, $length);
if (! is_file($argv[1])) {
    file_put_contents($argv[1], 'seen');
    fwrite(STDOUT, pack('N', 16777217));
    exit;
}
$pdf = "%PDF-1.7\n%%EOF\n";
fwrite(STDOUT, pack('N', strlen($pdf)).$pdf);
PHP);
        $arguments = [PHP_BINARY, $path, $marker];
        $worker = new NativeWorker;

        try {
            try {
                $worker->render($arguments, '<p>first</p>', 5);
                self::fail('Expected an oversized worker frame to fail.');
            } catch (RenderException $exception) {
                self::assertStringContainsString('oversized PDF', $exception->getMessage());
            }

            $response = $worker->render($arguments, '<p>second</p>', 5);
            self::assertIsArray($response);
            self::assertSame("%PDF-1.7\n%%EOF\n", $response[0]);
        } finally {
            @unlink($path);
            @unlink($marker);
        }
    }

    public function test_batch_output_rejects_an_oversized_frame_header(): void
    {
        $output = new NativeBatchOutput;
        $output(Process::OUT, pack('N', RenderLimits::MAX_PDF_BYTES + 1));

        try {
            iterator_to_array($output->frames(1));
            self::fail('Expected an oversized batch frame to fail.');
        } catch (RenderException $exception) {
            self::assertStringContainsString('oversized PDF', $exception->getMessage());
        }
    }

    public function test_batch_diagnostics_are_bounded(): void
    {
        $output = new NativeBatchOutput;
        $output(Process::ERR, str_repeat('x', RenderLimits::MAX_DIAGNOSTIC_BYTES + 4096));

        self::assertSame(RenderLimits::MAX_DIAGNOSTIC_BYTES, strlen($output->error()));
    }

    private function requireProcessSupport(): void
    {
        if (PHP_OS_FAMILY === 'Windows' || ! NativeRuntime::allowsProcesses()) {
            self::markTestSkipped('The bounded native process tests require POSIX process pipes.');
        }
    }

    private function script(string $body): string
    {
        $path = tempnam(sys_get_temp_dir(), 'bloodpdf-limit-');
        self::assertIsString($path);
        $script = "#!/usr/bin/env php\n<?php\n".$body."\n";
        self::assertSame(strlen($script), file_put_contents($path, $script));
        chmod($path, 0700);

        return $path;
    }
}
