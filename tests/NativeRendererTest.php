<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use InvalidArgumentException;
use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Renderers\NativeRenderer;
use JoDeveloper\LaravelPdf\RenderException;
use JoDeveloper\LaravelPdf\RenderOptions;
use PHPUnit\Framework\TestCase;

final class NativeRendererTest extends TestCase
{
    public function test_legacy_config_and_default_renderer_use_the_same_packaged_worker(): void
    {
        if (BundledBinaries::platform() === null) {
            self::markTestSkipped('No packaged build for this platform.');
        }

        $html = '<h1 style="color:oklch(58% .19 35)">Monthly report</h1>';
        $options = new RenderOptions;
        $bundled = (new NativeRenderer)->render($html, $options);
        self::assertSame($bundled, (new NativeRenderer('bloodpdf'))->render($html, $options));
    }

    public function test_it_rejects_invalid_constructor_arguments(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new NativeRenderer('', 60);
    }

    public function test_it_rejects_invalid_configured_fonts(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new NativeRenderer('bloodpdf', 60, [['family' => '']]);
    }

    public function test_it_rejects_invalid_render_font_options_before_starting_process(): void
    {
        $options = new RenderOptions;
        $options->fonts = [['family' => 'Example']];

        $this->expectException(InvalidArgumentException::class);
        (new NativeRenderer('/missing/bloodpdf'))->render('<p>test</p>', $options);
    }

    public function test_it_rejects_invalid_lengths_before_starting_process(): void
    {
        $options = new RenderOptions;
        $options->margins = ['top' => -1, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'mm'];

        $this->expectException(InvalidArgumentException::class);
        (new NativeRenderer('/missing/bloodpdf'))->render('<p>test</p>', $options);
    }

    public function test_it_rejects_units_outside_the_package_contract(): void
    {
        $options = new RenderOptions;
        $options->paperSize = ['width' => 100, 'height' => 100, 'unit' => 'pt'];

        $this->expectException(InvalidArgumentException::class);
        (new NativeRenderer('/missing/bloodpdf'))->render('<p>test</p>', $options);
    }

    public function test_it_rejects_incomplete_or_invalid_png_input_before_starting_process(): void
    {
        $renderer = new NativeRenderer('/missing/bloodpdf');

        try {
            $renderer->renderScreenshot(substr($this->png(96, 96), 0, -12));
            self::fail('Expected invalid PNG input to throw.');
        } catch (InvalidArgumentException $exception) {
            self::assertStringContainsString('complete PNG', $exception->getMessage());
        }
    }

    public function test_it_rejects_screenshot_dimensions_below_bloodpdf_minimum(): void
    {
        $this->expectException(InvalidArgumentException::class);
        (new NativeRenderer('/missing/bloodpdf'))->renderScreenshot($this->png(95, 96));
    }

    public function test_it_reports_process_start_failures_as_render_exceptions(): void
    {
        $this->expectException(RenderException::class);
        (new NativeRenderer('/missing/bloodpdf-binary'))->render('<p>test</p>', new RenderOptions);
    }

    public function test_it_renders_html_with_the_bundled_worker(): void
    {
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }

        $options = new RenderOptions;
        $options->format = 'A4';
        $options->margins = ['top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'mm'];

        $pdf = (new NativeRenderer(null))->render('<!doctype html><h1>BloodPDF native</h1>', $options);

        self::assertStringStartsWith('%PDF-', $pdf);
        self::assertStringContainsString('%%EOF', $pdf);
        self::assertStringContainsString('/MediaBox [0 0 595.28 841.89]', $pdf);
    }

    public function test_it_embeds_browser_png_as_one_page_at_96dpi(): void
    {
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }

        $pdf = (new NativeRenderer(null, 60, [['family' => 'Missing', 'path' => '/missing/font.ttf']]))
            ->renderScreenshot($this->png(960, 600));

        self::assertStringStartsWith('%PDF-', $pdf);
        self::assertStringContainsString('/MediaBox [0 0 720 450]', $pdf);
        self::assertStringContainsString('/Subtype /Image', $pdf);
        self::assertSame(1, preg_match_all('~/Type\s*/Page\b~', $pdf));
    }

    public function test_it_rejects_a_png_that_bloodpdf_cannot_decode(): void
    {
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }

        $png = $this->png(96, 96);
        $png[41] = chr(ord($png[41]) ^ 0xFF);

        $this->expectException(RenderException::class);
        (new NativeRenderer(null))->renderScreenshot($png);
    }

    private function png(int $width, int $height): string
    {
        $pixel = "\xff\x22\x44\xff";
        $row = "\0".str_repeat($pixel, $width);
        $raw = str_repeat($row, $height);
        $ihdr = pack('NNCCCCC', $width, $height, 8, 6, 0, 0, 0);

        return "\x89PNG\r\n\x1a\n"
            .$this->pngChunk('IHDR', $ihdr)
            .$this->pngChunk('IDAT', gzcompress($raw))
            .$this->pngChunk('IEND', '');
    }

    private function pngChunk(string $type, string $data): string
    {
        return pack('N', strlen($data)).$type.$data.pack('N', crc32($type.$data));
    }
}
