<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use InvalidArgumentException;
use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\NativeRuntime;
use JoDeveloper\LaravelPdf\Renderers\NativeRenderer;
use JoDeveloper\LaravelPdf\Renderers\NativeWorker;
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

    public function test_explicit_path_to_the_bundled_worker_reuses_it(): void
    {
        $binary = BundledBinaries::bloodpdf();
        if ($binary === null || ! NativeRuntime::canExecute($binary) || ! NativeWorker::supports([], '')) {
            self::markTestSkipped('Requires the bundled executable and selectable process pipes.');
        }

        $worker = new NativeWorker;
        $calls = 0;
        $renderer = new NativeRenderer($binary, 60, [], null, static function () use ($worker, &$calls): NativeWorker {
            $calls++;

            return $worker;
        });
        $options = new RenderOptions;
        $first = $renderer->render('<p>First</p>', $options);
        $second = $renderer->render('<p>Second</p>', $options);
        self::assertSame(2, $calls);
        self::assertSame((new NativeRenderer)->render('<p>First</p>', $options), $first);
        self::assertSame((new NativeRenderer)->render('<p>Second</p>', $options), $second);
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
        self::assertStringContainsString('/MediaBox [0 0 595.92 841.92]', $pdf);
    }

    public function test_custom_paper_size_uses_bloodpdf_print_options_and_css_preference(): void
    {
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }

        $html = '<!doctype html><style>@page{size:50mm 100mm}body{margin:0}</style><p>Paper size</p>';
        $options = new RenderOptions;
        $options->paperSize = ['width' => 100, 'height' => 50, 'unit' => 'mm'];
        $options->margins = ['top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'mm'];

        $renderer = new NativeRenderer;
        $cssWins = $renderer->render($html, $options);
        self::assertMatchesRegularExpression('~/MediaBox\s*\[0 0 142\.08 282\.96\]~', $cssWins);

        $options->preferCssPageSize = false;
        $paperWins = $renderer->render($html, $options);
        self::assertMatchesRegularExpression('~/MediaBox\s*\[0 0 283\.92 142\.08\]~', $paperWins);

        $batch = iterator_to_array($renderer->renderBatch([$html, '<p>No stylesheet</p>'], $options));
        self::assertSame($paperWins, $batch[0]);
        self::assertStringContainsString('/MediaBox [0 0 283.92 142.08]', $batch[1]);
    }

    public function test_custom_paper_size_landscape_swaps_the_explicit_dimensions(): void
    {
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }

        $options = new RenderOptions;
        $options->paperSize = ['width' => 800, 'height' => 280, 'unit' => 'px'];
        $options->landscape = true;
        $options->margins = ['top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'mm'];

        $pdf = (new NativeRenderer)->render('<p>Landscape label</p>', $options);

        self::assertStringContainsString('/MediaBox [0 0 210 600]', $pdf);
    }

    public function test_native_renderer_supports_additional_named_paper_sizes(): void
    {
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }

        $expected = [
            'Tabloid' => '792 1224',
            'Ledger' => '1224 792',
            'A0' => '2383.92 3371.04',
            'A1' => '1684.08 2383.92',
            'A2' => '1191.12 1684.08',
            'A6' => '298.08 420',
        ];
        $options = new RenderOptions;
        $options->margins = ['top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'mm'];

        foreach ($expected as $format => $dimensions) {
            $options->format = $format;
            $pdf = (new NativeRenderer)->render('<p>'.$format.'</p>', $options);
            self::assertStringContainsString('/MediaBox [0 0 '.$dimensions.']', $pdf, $format);
        }
    }
}
