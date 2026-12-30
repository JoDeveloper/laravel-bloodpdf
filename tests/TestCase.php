<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use JoDeveloper\LaravelPdf\PdfServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [PdfServiceProvider::class, \Spatie\LaravelPdf\PdfServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('view.paths', [__DIR__.'/Fixtures']);
        $app['config']->set('bloodpdf.default', 'native');
    }

    protected function extractText(string $pdf): string
    {
        $binary = (new ExecutableFinder)->find('pdftotext');
        if (! $binary) {
            self::markTestSkipped('Install Poppler to verify PDF text.');
        }

        // Git for Windows ships Xpdf, which requires a file for the input PDF.
        $files = new Filesystem;
        $input = $files->tempnam(sys_get_temp_dir(), 'bloodpdf-', '.pdf');
        $output = $input.'.txt';
        try {
            $files->dumpFile($input, $pdf);
            (new Process([$binary, '-layout', $input, $output]))->mustRun();

            return file_get_contents($output);
        } finally {
            $files->remove([$input, $output]);
        }
    }

    /** @return list<string> */
    protected function pageTexts(string $pdf): array
    {
        // Poppler and Xpdf insert different amounts of whitespace between words.
        $pages = explode("\f", rtrim($this->extractText($pdf), "\r\n\f"));

        return array_map(static fn (string $page): string => preg_replace('/\s+/u', ' ', trim($page)), $pages);
    }

    protected function rasterize(string $pdf, int $width = 320, int $height = 160): string
    {
        $binary = (new ExecutableFinder)->find('pdftoppm');
        if (! $binary) {
            self::markTestSkipped('Install Poppler to compare rendered pixels.');
        }

        $ppm = (new Process([$binary, '-r', '96', '-singlefile', '-']))->setInput($pdf)->mustRun()->getOutput();
        $header = "P6\n{$width} {$height}\n255\n";
        self::assertStringStartsWith($header, $ppm);

        return substr($ppm, strlen($header));
    }

    protected function pixel(string $rgb, int $x, int $y, int $width = 320): string
    {
        return substr($rgb, ($y * $width + $x) * 3, 3);
    }
}
