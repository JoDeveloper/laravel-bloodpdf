<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use JoDeveloper\LaravelPdf\Renderer;
use JoDeveloper\LaravelPdf\RenderOptions;
use PHPUnit\Framework\Attributes\DataProvider;

final class DocumentTest extends TestCase
{
    public function test_custom_paper_strings_render_like_numeric_dimensions(): void
    {
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }

        $label = Pdf::html('<style>@page{size:A4}</style>Label')->native()->preferCssPageSize(false);
        $expected = (clone $label)->paperSize(4, 6, 'in')->output();
        self::assertStringContainsString('/MediaBox [0 0 288 432]', $expected);

        foreach (['4in 6in', '4in,6in', "  4IN\t 6in  ", '4in , 152.4mm', '384px 6in'] as $size) {
            self::assertSame($expected, (clone $label)->format('Letter')->paperSize($size)->output(), $size);
        }

        self::assertSame(
            (clone $label)->paperSize(100, 50)->landscape()->output(),
            (clone $label)->paperSize('100mm 50mm')->landscape()->output(),
        );
    }

    public function test_precise_paper_size_preserves_physical_dimensions_and_css_priority(): void
    {
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }

        $label = Pdf::html('<style>@page{size:90mm 45mm}</style>Label')->paperSize('100mm 50mm');
        self::assertStringContainsString('/MediaBox [0 0 255.118 127.559]', $label->precisePaperSize()->output());
        $label->preferCssPageSize(false);
        self::assertStringContainsString('/MediaBox [0 0 283.465 141.732]', $label->output());
        self::assertStringContainsString('/MediaBox [0 0 283.92 142.08]', $label->precisePaperSize(false)->output());
    }

    public function test_prefer_css_page_size_is_forwarded_to_the_render_options(): void
    {
        $renderer = $this->createMock(Renderer::class);
        $renderer->expects(self::once())->method('render')
            ->with(self::anything(), self::callback(
                fn (RenderOptions $options): bool => $options->preferCssPageSize === false,
            ))
            ->willReturn('%PDF-test');
        $this->app->instance(Renderer::class, $renderer);

        self::assertSame('%PDF-test', Pdf::html('<p>Preference</p>')->native()->preferCssPageSize(false)->output());
    }

    public function test_blade_is_rendered_and_options_do_not_leak_to_the_next_request(): void
    {
        $renderer = $this->createMock(Renderer::class);
        $calls = [];
        $renderer->expects(self::exactly(3))->method('render')
            ->willReturnCallback(function ($source, $options) use (&$calls) {
                $calls[] = [$source, $options];

                return '%PDF-test';
            });
        $this->app->instance(Renderer::class, $renderer);

        $original = Pdf::view('invoice', ['number' => '12 < 25'])->native()->format('A4')->margin(4);
        (clone $original)->landscape()->tagged()->scale(0.8)->output();
        $original->output();
        Pdf::html('Separate document')->output();

        self::assertStringContainsString('Invoice 12 &lt; 25', $calls[0][0]);
        self::assertTrue($calls[0][1]->landscape);
        self::assertTrue($calls[0][1]->tagged);
        self::assertSame(0.8, $calls[0][1]->scale);
        self::assertFalse($calls[1][1]->landscape);
        self::assertFalse($calls[1][1]->tagged);
        self::assertNull($calls[1][1]->scale);
        self::assertSame(4.0, $calls[1][1]->margins['left']);
        self::assertNull($calls[2][1]->margins);
        self::assertNull($calls[2][1]->format);
    }

    public function test_response_filename_storage_and_inline_output(): void
    {
        $renderer = $this->createStub(Renderer::class);
        $renderer->method('render')->willReturn('%PDF-test');
        $this->app->instance(Renderer::class, $renderer);

        Storage::fake('reports');
        $document = Pdf::html('<p>Example</p>');
        $document->disk('reports')->save('daily/summary.pdf');
        self::assertSame('%PDF-test', Storage::disk('reports')->get('daily/summary.pdf'));

        $response = $document->download('تقرير.pdf');
        self::assertSame('application/pdf', $response->headers->get('Content-Type'));
        self::assertStringContainsString(rawurlencode('تقرير.pdf'), $response->headers->get('Content-Disposition'));
        self::assertStringStartsWith('attachment;', $response->headers->get('Content-Disposition'));
        self::assertSame('%PDF-test', $response->getContent());
        self::assertStringStartsWith('inline;', $document->toResponse(request())->headers->get('Content-Disposition'));
    }

    public function test_header_and_footer_views_are_rendered_and_passed_to_the_renderer(): void
    {
        $renderer = $this->createMock(Renderer::class);
        $renderer->expects(self::once())->method('render')
            ->with('<p>Report body</p>', self::callback(function (RenderOptions $options): bool {
                self::assertSame("<div style=\"font-size: 12px\">Report Quarterly</div>\n", $options->headerHtml);
                self::assertSame("<div style=\"font-size: 12px\">Page <span class=\"pageNumber\"></span> of <span class=\"totalPages\"></span></div>\n", $options->footerHtml);

                return true;
            }))->willReturn('%PDF-test');
        $this->app->instance(Renderer::class, $renderer);

        self::assertSame('%PDF-test', Pdf::html('<p>Report body</p>')
            ->headerView('pdf-header', ['title' => 'Quarterly'])
            ->footerView('pdf-footer')
            ->output());
    }

    public function test_native_keeps_text_links_bookmarks_and_tags_across_printed_sheets(): void
    {
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }

        $html = <<<'HTML'
        <!doctype html><html lang="en"><title>Packing slips</title><body>
        <h1>Order 1042</h1><a href="https://example.com/1042">View order</a>
        <h1 style="break-before:page">Order 1043</h1><a href="https://example.com/1043">View order</a>
        </body></html>
        HTML;

        $pdf = Pdf::html($html)->paperSize('4in 6in')->tagged()->output();
        self::assertSame(2, substr_count($pdf, '/MediaBox [0 0 288 432]'));
        self::assertStringContainsString('/StructTreeRoot', $pdf);
        self::assertStringContainsString('/Lang (en)', $pdf);
        self::assertStringContainsString('/Outlines', $pdf);
        self::assertStringContainsString('/URI (https://example.com/1042)', $pdf);
        self::assertStringContainsString('/URI (https://example.com/1043)', $pdf);
        self::assertStringNotContainsString('/Subtype /Image', $pdf);
        self::assertSame(['Order 1042 View order', 'Order 1043 View order'], $this->pageTexts($pdf));
    }

    #[DataProvider('invalidRequests')]
    public function test_rejects_invalid_inputs_before_launching_a_process(callable $request): void
    {
        $this->expectException(InvalidArgumentException::class);
        $request();
    }

    public static function invalidRequests(): iterable
    {
        foreach (['below minimum' => 0.099, 'above maximum' => 2.01, 'infinite' => INF, 'NaN' => NAN] as $label => $scale) {
            yield 'invalid scale '.$label => [fn () => Pdf::html('test')->scale($scale)->output()];
        }
        yield 'invalid dimensions' => [fn () => Pdf::html('test')->paperSize(NAN, 23)->output()];
        yield 'missing paper height' => [fn () => Pdf::html('test')->paperSize(100)->output()];
        yield 'combined paper arguments' => [fn () => Pdf::html('test')->paperSize('4in 6in', 50)->output()];
        foreach (['4in', '4in,', '4in,,6in', '4in 6in 8in', '4in,6in 8in', '4in 0in', '4in -6in', '1mm 6in', '4in 6em', '4in 6in;'] as $size) {
            yield 'invalid paper '.$size => [fn () => Pdf::html('test')->paperSize($size)->output()];
        }
        yield 'invalid unit' => [fn () => Pdf::html('test')->margin(1, 'invalid')->output()];
        yield 'negative margins' => [fn () => Pdf::html('test')->margin(-1)->output()];
        yield 'filename injection' => [fn () => Pdf::html('test')->download("x\r\ny.pdf")];
    }
}
