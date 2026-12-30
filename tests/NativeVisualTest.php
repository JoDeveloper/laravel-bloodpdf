<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use JoDeveloper\LaravelPdf\Facades\Pdf;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

final class NativeVisualTest extends TestCase
{
    private const HEIGHT = 144;

    public function test_compiled_tailwind_and_css_match_the_native_reference_atlas(): void
    {
        if (! extension_loaded('gd')) {
            self::markTestSkipped('Enable GD for Native visual comparisons.');
        }

        $pdftoppm = (new ExecutableFinder)->find('pdftoppm');
        if (! $pdftoppm) {
            self::markTestSkipped('Install Poppler to compare Native PDF pixels.');
        }

        $cases = json_decode(file_get_contents(__DIR__.'/Fixtures/css/cases.json'), true, flags: JSON_THROW_ON_ERROR);
        $counts = [];
        $rows = [];
        foreach ($cases as $name => $case) {
            $width = $case['w'] ?? 320;
            $counts[$width] ??= 0;
            $rows[] = ['name' => $name, 'width' => $width, 'row' => $counts[$width]++];
        }
        $manifest = ['height' => self::HEIGHT, 'rows' => $rows];
        $export = getenv('BLOODPDF_VISUAL_EXPORT');
        if ($export) {
            // Never replace the committed references or another export in place.
            self::assertDirectoryDoesNotExist($export);
        } else {
            self::assertSame($manifest, json_decode(
                file_get_contents(__DIR__.'/Fixtures/css/native-atlas.json'),
                true,
                flags: JSON_THROW_ON_ERROR,
            ));
        }

        $tailwind = file_get_contents(__DIR__.'/Fixtures/css/tailwind.css');
        $failures = [];
        $atlases = [];
        foreach ($counts as $width => $count) {
            $atlases[$width] = $export
                ? imagecreatetruecolor($width, self::HEIGHT * $count)
                : imagecreatefrompng(__DIR__.'/Fixtures/css/native-atlas-'.$width.'.png');
            self::assertInstanceOf(\GdImage::class, $atlases[$width]);
            self::assertSame([$width, self::HEIGHT * $count], [imagesx($atlases[$width]), imagesy($atlases[$width])]);
        }
        foreach ($rows as ['name' => $name, 'width' => $width, 'row' => $row]) {
            $case = $cases[$name];
            $css = $case['css'] ?? '';
            $html = '<!doctype html><html lang="en"><head><meta charset="utf-8">'
                ."<style>{$tailwind}</style><style>body{margin:0;padding:32px;background:white}{$css}</style>"
                ."</head><body>{$case['body']}</body></html>";
            $pdf = Pdf::html($html)->paperSize($width, self::HEIGHT, 'px')->margin(0)->output();
            self::assertSame(1, preg_match_all('~/Type\s*/Page\b~', $pdf), $name);
            $actual = $this->rasterizePng($pdf, $pdftoppm, $width, self::HEIGHT);
            $top = $row * self::HEIGHT;
            if ($export) {
                self::assertTrue(imagecopy($atlases[$width], $actual, 0, $top, 0, 0, $width, self::HEIGHT));

                continue;
            }
            $error = $this->meanError($actual, $atlases[$width], $top);
            if (getenv('BLOODPDF_VISUAL_REPORT')) {
                fwrite(STDOUT, sprintf('%6.2f  %s'.PHP_EOL, $error, $name));
            }
            if ($error > ($case['tolerance'] ?? 2.0)) {
                $failures[] = sprintf('%s differs by %.2f', $name, $error);
            }
        }

        self::assertSame([], $failures);
        if ($export) {
            self::assertTrue(mkdir($export));
            foreach ($atlases as $width => $atlas) {
                self::assertTrue(imagepng($atlas, $export.'/native-atlas-'.$width.'.png', 9));
            }
            $json = json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
            self::assertNotFalse(file_put_contents($export.'/native-atlas.json', $json.PHP_EOL));
        }
    }

    private function rasterizePng(string $pdf, string $pdftoppm, int $width, int $height): \GdImage
    {
        $process = new Process([$pdftoppm, '-png', '-r', '96', '-singlefile', '-']);
        $process->setInput($pdf)->mustRun();
        $image = imagecreatefromstring($process->getOutput());
        self::assertInstanceOf(\GdImage::class, $image);
        self::assertSame([$width, $height], [imagesx($image), imagesy($image)]);

        return $image;
    }

    private function meanError(\GdImage $actual, \GdImage $atlas, int $top): float
    {
        $width = imagesx($actual);
        $height = imagesy($actual);
        $total = 0;
        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                $a = imagecolorat($actual, $x, $y);
                $r = imagecolorat($atlas, $x, $top + $y);
                $total += abs((($a >> 16) & 255) - (($r >> 16) & 255))
                    + abs((($a >> 8) & 255) - (($r >> 8) & 255))
                    + abs(($a & 255) - ($r & 255));
            }
        }

        return $total / ($width * $height * 3);
    }
}
