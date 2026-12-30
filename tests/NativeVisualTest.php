<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use HeadlessChromium\BrowserFactory;
use HeadlessChromium\Communication\Message;
use JoDeveloper\LaravelPdf\Facades\Pdf;

final class NativeVisualTest extends TestCase
{
    public function test_compiled_tailwind_and_css_against_chromium_print_preview(): void
    {
        $path = getenv('BLOODPDF_CHROME_PATH');
        if (! $path || ! extension_loaded('gd')) {
            self::markTestSkipped('Set BLOODPDF_CHROME_PATH and enable GD for visual comparisons.');
        }

        $cases = json_decode(file_get_contents(__DIR__.'/Fixtures/css/cases.json'), true, flags: JSON_THROW_ON_ERROR);
        $tailwind = file_get_contents(__DIR__.'/Fixtures/css/tailwind.css');
        $browser = (new BrowserFactory($path))->createBrowser([
            'customFlags' => ['--force-color-profile=srgb', '--force-device-scale-factor=1'],
        ]);

        try {
            $page = $browser->createPage();
            $page->getSession()->sendMessageSync(new Message('Emulation.setEmulatedMedia', [
                'media' => 'print',
                'features' => [
                    ['name' => 'prefers-color-scheme', 'value' => 'light'],
                    ['name' => 'prefers-reduced-motion', 'value' => 'no-preference'],
                    ['name' => 'forced-colors', 'value' => 'none'],
                ],
            ]));
            $failures = [];
            foreach ($cases as $name => $case) {
                $width = $case['w'] ?? 320;
                $css = $case['css'] ?? '';
                $html = '<!doctype html><html lang="en"><head><meta charset="utf-8">'
                    ."<style>{$tailwind}</style><style>body{margin:0;padding:32px;background:white}{$css}</style>"
                    ."</head><body>{$case['body']}</body></html>";
                $pdf = Pdf::html($html)->native()->paperSize($width, 144, 'px')->margin(0)->output();
                $pages = preg_match_all('~/Type\s*/Page\b~', $pdf);
                if ($pages !== 1) {
                    $failures[] = "{$name} produced {$pages} pages";

                    continue;
                }
                $pixels = $this->rasterize($pdf, $width, 144);

                $page->setViewport($width, 144)->await();
                $page->setHtml($html);
                $reference = imagecreatefromstring($page->screenshot()->getRawBinary());
                self::assertSame([$width, 144], [imagesx($reference), imagesy($reference)], $name);
                $error = $this->meanError($pixels, $reference);
                if (getenv('BLOODPDF_VISUAL_REPORT')) {
                    fwrite(STDOUT, sprintf("%6.2f  %s\n", $error, $name));
                }
                if ($error > ($case['tolerance'] ?? 2.0)) {
                    $failures[] = sprintf('%s differs by %.2f', $name, $error);
                }
            }
            self::assertSame([], $failures);
        } finally {
            $browser->close();
        }
    }

    // Mean absolute error in 8-bit RGB channels, including the page margins.
    private function meanError(string $pixels, \GdImage $reference): float
    {
        $total = $offset = 0;
        $width = imagesx($reference);
        $height = imagesy($reference);
        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                $rgb = imagecolorat($reference, $x, $y);
                $total += abs(ord($pixels[$offset++]) - (($rgb >> 16) & 255))
                    + abs(ord($pixels[$offset++]) - (($rgb >> 8) & 255))
                    + abs(ord($pixels[$offset++]) - ($rgb & 255));
            }
        }

        return $total / strlen($pixels);
    }
}
