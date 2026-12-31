<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use Illuminate\Foundation\Vite;
use Illuminate\Support\Facades\Route;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use Symfony\Component\Filesystem\Filesystem;

final class RouteAssetRenderTest extends TestCase
{
    public function test_route_embeds_vite_css_local_images_and_fonts_in_native_output(): void
    {
        if (! extension_loaded('gd')) {
            self::markTestSkipped('Enable GD to create the local image fixture.');
        }

        $font = $this->systemFont();
        if ($font === null) {
            self::markTestSkipped('Install a system TrueType font to verify @font-face embedding.');
        }

        $public = sys_get_temp_dir().'/bloodpdf-route-assets-'.bin2hex(random_bytes(8));
        $filesystem = new Filesystem;

        try {
            $this->app->usePublicPath($public);
            $filesystem->mkdir([$public.'/build/assets', $public.'/images', $public.'/fonts']);

            $css = file_get_contents(__DIR__.'/Fixtures/css/tailwind.css');
            self::assertNotFalse($css);
            $filesystem->dumpFile($public.'/build/assets/app-route-test.css', $css);
            $filesystem->dumpFile($public.'/css/print.css', <<<'CSS'
                @font-face{font-family:RouteAssetTest;src:url('../fonts/RouteAssetTest.ttf') format('truetype')}
                .route-font{font-family:RouteAssetTest,sans-serif}
                .mark{width:32px;height:32px;background-image:url(../images/route-test.png)}
                CSS);
            $filesystem->dumpFile($public.'/build/manifest.json', json_encode([
                'resources/css/app.css' => ['file' => 'assets/app-route-test.css', 'src' => 'resources/css/app.css', 'isEntry' => true],
            ], JSON_THROW_ON_ERROR));
            $filesystem->copy($font, $public.'/fonts/RouteAssetTest.ttf');
            $this->createImage($public.'/images/route-test.png');

            Route::get('/route-assets', function () {
                return '<!doctype html><html><head><meta charset="utf-8">'.app(Vite::class)(['resources/css/app.css'])
                    .'<link rel="stylesheet" href="/css/print.css" media="print">'
                    .'</head><body><div class="w-48 h-16 bg-blue-600"></div>'
                    .'<img src="/images/route-test.png" width="32" height="32" alt="">'
                    .'<div class="mark"></div>'
                    .'<p class="route-font">Route font</p></body></html>';
            })->name('route-assets.show');
            Route::getRoutes()->refreshNameLookups();

            $pdf = Pdf::route('route-assets.show')->paperSize(320, 160, 'px')->margin(0)->output();

            self::assertStringStartsWith('%PDF-', $pdf);
            self::assertStringContainsString('/FontFile2', $pdf);
            $pixels = $this->rasterize($pdf);
            self::assertSame("\x15\x5d\xfc", $this->pixel($pixels, 10, 10), 'Tailwind bg-blue-600 did not render.');
            self::assertSame("\xff\x00\xff", $this->pixel($pixels, 10, 80), 'The local PNG was not embedded.');
            self::assertSame("\xff\x00\xff", $this->pixel($pixels, 10, 110), 'The CSS background did not render.');

            $this->get('/route-assets')->assertOk()
                ->assertSee('/build/assets/app-route-test.css', false)
                ->assertSee('src="/images/route-test.png"', false)
                ->assertDontSee('data:image/png', false);
        } finally {
            $filesystem->remove($public);
        }
    }

    private function systemFont(): ?string
    {
        $candidates = match (PHP_OS_FAMILY) {
            'Windows' => ['C:/Windows/Fonts/arial.ttf', 'C:/Windows/Fonts/calibri.ttf'],
            'Darwin' => ['/System/Library/Fonts/Supplemental/Arial.ttf', '/System/Library/Fonts/Supplemental/Verdana.ttf'],
            default => ['/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf', '/usr/share/fonts/truetype/liberation2/LiberationSans-Regular.ttf'],
        };

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    private function createImage(string $path): void
    {
        $image = imagecreatetruecolor(32, 32);
        self::assertInstanceOf(\GdImage::class, $image);
        imagefill($image, 0, 0, imagecolorallocate($image, 255, 0, 255));
        self::assertTrue(imagepng($image, $path));
    }
}
