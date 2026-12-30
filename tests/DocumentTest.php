<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use JoDeveloper\LaravelPdf\Mode;
use JoDeveloper\LaravelPdf\Renderer;
use JoDeveloper\LaravelPdf\RenderOptions;
use PHPUnit\Framework\Attributes\DataProvider;

final class DocumentTest extends TestCase
{
    public function test_prefer_css_page_size_is_forwarded_to_the_render_options(): void
    {
        $renderer = $this->createMock(Renderer::class);
        $renderer->expects(self::once())->method('render')
            ->with(self::anything(), false, Mode::Native, self::callback(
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
            ->willReturnCallback(function ($source, $isUrl, $mode, $options) use (&$calls) {
                $calls[] = [$source, $isUrl, $mode, $options];

                return '%PDF-test';
            });
        $this->app->instance(Renderer::class, $renderer);

        $original = Pdf::view('invoice', ['number' => '12 < 25'])->native()->format('A4')->margin(4);
        (clone $original)->browser()->landscape()->waitUntilReady()->output();
        $original->output();
        Pdf::url('https://example.test/report')->exact()->viewport(960, 600)->fullPage(false)->output();

        self::assertStringContainsString('Invoice 12 &lt; 25', $calls[0][0]);
        self::assertFalse($calls[0][1]);
        self::assertSame(Mode::Browser, $calls[0][2]);
        self::assertTrue($calls[0][3]->landscape);
        self::assertSame('window.pdfReady === true', $calls[0][3]->waitForReady);
        self::assertSame(Mode::Native, $calls[1][2]);
        self::assertFalse($calls[1][3]->landscape);
        self::assertSame(4.0, $calls[1][3]->margins['left']);
        self::assertTrue($calls[2][1]);
        self::assertSame(Mode::Exact, $calls[2][2]);
        self::assertNull($calls[2][3]->margins);
        self::assertFalse($calls[2][3]->fullPage);
        self::assertSame(960, $calls[2][3]->width);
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
            ->with('<p>Report body</p>', false, Mode::Native, self::callback(function (RenderOptions $options): bool {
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

    public function test_configurable_default_and_explicit_mode_selection(): void
    {
        config(['bloodpdf.default' => 'exact']);
        $renderer = $this->createStub(Renderer::class);
        $renderer->method('render')->willReturnCallback(fn (string $html, bool $url, Mode $mode, RenderOptions $options) => $mode->value);
        $this->app->instance(Renderer::class, $renderer);

        self::assertSame('exact', Pdf::html('hello')->output());
        self::assertSame('browser', Pdf::url('https://example.test')->output());
        self::assertSame('native', Pdf::html('hi')->native()->output());
    }

    #[DataProvider('invalidRequests')]
    public function test_rejects_invalid_inputs_before_launching_a_process(callable $request): void
    {
        $this->expectException(InvalidArgumentException::class);
        $request();
    }

    public static function invalidRequests(): iterable
    {
        yield 'file URL' => [fn () => Pdf::url('file:///etc/hosts')];
        yield 'URL with credentials' => [fn () => Pdf::url('https://admin:x@example.test')];
        yield 'invalid URL' => [fn () => Pdf::url('something')];
        yield 'native URL' => [fn () => Pdf::url('https://example.test')->native()->output()];
        yield 'native JS' => [fn () => Pdf::html('test')->native()->waitUntilReady()->output()];
        yield 'invalid dimensions' => [fn () => Pdf::html('test')->paperSize(NAN, 23)->output()];
        yield 'invalid unit' => [fn () => Pdf::html('test')->margin(1, 'invalid')->output()];
        yield 'negative margins' => [fn () => Pdf::html('test')->margin(-1)->output()];
        yield 'invalid viewport' => [fn () => Pdf::html('test')->browser()->viewport(0, 425)->output()];
        yield 'invalid timeout' => [fn () => Pdf::html('test')->browser()->waitUntilReady('true', 0)->output()];
        yield 'font in browser' => [fn () => Pdf::html('test')->browser()->font('Arial', 'a.ttf')->output()];
        yield 'printed snapshot' => [fn () => Pdf::html('test')->exact()->format('A4')->output()];
        yield 'snapshot CSS page preference' => [fn () => Pdf::html('test')->exact()->preferCssPageSize(false)->output()];
        yield 'snapshot with margins' => [fn () => Pdf::html('test')->exact()->margin(1)->output()];
        yield 'undersized viewport' => [fn () => Pdf::html('test')->exact()->viewport(95, 500)->output()];
        yield 'undersized pixel size' => [fn () => Pdf::html('test')->exact()->paperSize(600, 95, 'px')->output()];
        yield 'fractional pixels' => [fn () => Pdf::html('test')->exact()->paperSize(300.5, 400, 'px')->output()];
        yield 'filename injection' => [fn () => Pdf::html('test')->download("x\r\ny.pdf")];
        yield 'exact header' => [fn () => Pdf::html('test')->exact()->headerHtml('header')->output()];
        yield 'exact footer view' => [fn () => Pdf::html('test')->exact()->footerView('pdf-footer')->output()];
    }
}
