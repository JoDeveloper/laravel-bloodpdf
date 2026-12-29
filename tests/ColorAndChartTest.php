<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use JoDeveloper\LaravelPdf\Facades\Pdf;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

final class ColorAndChartTest extends TestCase
{
    // oklch(58% 0.19 35) in sRGB
    private const ORANGE = "\xd2\x3f\x18";

    public function test_native_converts_oklch_in_css(): void
    {
        if (! getenv('BLOODPDF_BINARY')) {
            self::markTestSkipped('Set BLOODPDF_BINARY to an OKLCH-capable build of BloodPDF.');
        }

        $html = '<style>body{margin:0}div{height:80px;background:oklch(58% 0.19 35)}</style><div></div>';
        $pdf = Pdf::html($html)->native()->paperSize(320, 160, 'px')->margin(0)->output();
        self::assertSame(self::ORANGE, $this->pixel($this->rasterize($pdf), 60, 30));
    }

    public function test_browser_and_exact_wait_for_the_last_chart_frame(): void
    {
        if (! getenv('BLOODPDF_BINARY') || ! getenv('BLOODPDF_CHROME_PATH')) {
            self::markTestSkipped('Configure Chromium and BloodPDF to verify chart pixels.');
        }

        $html = <<<'HTML'
        <!doctype html>
        <style>body{margin:0}canvas{display:block}</style>
        <canvas width="320" height="160"></canvas>
        <script>
            const ctx = document.querySelector('canvas').getContext('2d');
            ctx.fillStyle = 'black';
            ctx.fillRect(0, 0, 320, 160);
            setTimeout(() => {
                ctx.clearRect(0, 0, 320, 160);
                ctx.fillStyle = 'oklch(58% 0.19 35)';
                ctx.fillRect(10, 10, 120, 50);
                window.pdfReady = true;
            }, 100);
        </script>
        HTML;

        $doc = Pdf::html($html)->viewport(320, 160)->paperSize(320, 160, 'px')->margin(0)->waitUntilReady();
        $browser = $this->rasterize($doc->browser()->output());
        self::assertSame(self::ORANGE, $this->pixel($browser, 60, 30));
        self::assertSame("\xff\xff\xff", $this->pixel($browser, 200, 30));

        // Check every pixel in the captured page including the chart edges.
        $blank = str_repeat("\xff", 320 * 3);
        $bar = str_repeat("\xff", 10 * 3).str_repeat(self::ORANGE, 120).str_repeat("\xff", 190 * 3);
        $expected = str_repeat($blank, 10).str_repeat($bar, 50).str_repeat($blank, 100);
        $exact = $this->rasterize($doc->exact()->output());
        self::assertSame(hash('sha256', $expected), hash('sha256', $exact));
    }

    private function rasterize(string $pdf): string
    {
        $binary = (new ExecutableFinder)->find('pdftoppm');
        if (! $binary) {
            self::markTestSkipped('Install Poppler to compare rendered pixels.');
        }

        $process = new Process([$binary, '-r', '96', '-singlefile', '-']);
        $ppm = $process->setInput($pdf)->mustRun()->getOutput();
        $header = "P6\n320 160\n255\n";
        self::assertStringStartsWith($header, $ppm);

        return substr($ppm, strlen($header));
    }

    private function pixel(string $rgb, int $x, int $y): string
    {
        return substr($rgb, ($y * 320 + $x) * 3, 3);
    }
}
