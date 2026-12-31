<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use Illuminate\Support\Facades\Event;
use JoDeveloper\LaravelPdf\Events\NativeImageWarning;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use JoDeveloper\LaravelPdf\Generated\Engine;
use JoDeveloper\LaravelPdf\NativeRuntime;
use JoDeveloper\LaravelPdf\RenderException;
use JoDeveloper\LaravelPdf\Tests\Fixtures\InvoiceController;

final class NativePhpTest extends TestCase
{
    protected function defineRoutes($router): void
    {
        $router->get('invoices/{number}', InvoiceController::class)->name('invoices.show');
    }

    protected function setUp(): void
    {
        parent::setUp();
        config(['bloodpdf.runtime' => 'php']);
    }

    public function test_route_download_uses_the_same_print_settings_as_the_executable(): void
    {
        $invoice = static fn () => Pdf::route('invoices.show', ['number' => 42, 'period' => 'June 2026'])
            ->paperSize('6in 8in')->landscape()->margins(15, 8, 15, 8)
            ->preferCssPageSize(false)->precisePaperSize()->tagged()->scale(0.95)
            ->headerHtml('<div>Payment history</div>')->footerView('pdf-footer');
        self::assertFalse(NativeRuntime::allowsProcesses());
        $response = $invoice()->download('invoice.pdf');
        self::assertSame('application/pdf', $response->headers->get('Content-Type'));
        $pdf = $response->getContent();
        self::assertStringContainsString('/StructTreeRoot', $pdf);
        config(['bloodpdf.runtime' => 'auto']);
        self::assertSame($invoice()->output(), $pdf);
    }

    public function test_paged_media_keyword_can_span_two_html_scan_chunks(): void
    {
        $prefix = '<!doctype html><p>Claim<!--';
        $before = '--><span style="float:';
        $after = 'FoOtNoTe">Source</span></p>';
        $padding = str_repeat(' ', 65536 - strlen($prefix.$before) - 4);

        $expected = Pdf::html($prefix.$before.$after)->tagged()->output();
        self::assertSame($expected, Pdf::html($prefix.$padding.$before.$after)->tagged()->output());
    }

    public function test_php_integer_operations_wrap_on_overflow_without_losing_precision(): void
    {
        require_once __DIR__.'/../resources/php/engine/runtime.php';

        self::assertSame(PHP_INT_MAX, Engine\__add64(PHP_INT_MAX - 1, 1));
        self::assertSame(PHP_INT_MIN, Engine\__add64(PHP_INT_MAX, 1));
        self::assertSame(PHP_INT_MAX, Engine\__sub64(PHP_INT_MIN, 1));
        self::assertSame(0, Engine\__sub64(PHP_INT_MIN, PHP_INT_MIN));
        self::assertSame(-2, Engine\__mul64(PHP_INT_MAX, 2));
        self::assertSame(1, Engine\__mul64(PHP_INT_MAX, PHP_INT_MAX));
        self::assertSame(PHP_INT_MIN, Engine\__mul64(PHP_INT_MIN, -1));
    }

    public function test_php_batch_streams_documents_and_preserves_warning_keys(): void
    {
        Event::fake([NativeImageWarning::class]);
        $readSecond = false;
        $documents = static function () use (&$readSecond) {
            yield 'first' => '<p>First customer</p>';
            $readSecond = true;
            yield 'last' => '<img src="/missing.png" alt="Missing">';
        };
        $batch = Pdf::nativeBatch($documents());
        self::assertSame('first', $batch->key());
        self::assertFalse($readSecond);
        $first = $batch->current();
        $batch->next();
        self::assertSame('last', $batch->key());
        self::assertNotSame($first, $batch->current());
        Event::assertDispatchedTimes(NativeImageWarning::class, 1);
        Event::assertDispatched(NativeImageWarning::class, fn ($warning) => $warning->documentKey === 'last'
            && $warning->documentIndex === 1 && $warning->reason === 'image-unresolved');
    }

    public function test_errors_release_the_runtime_before_the_next_document(): void
    {
        $loaders = spl_autoload_functions();
        try {
            Pdf::html('<p>Private</p>')->font('Plex', 'php://input')->output();
            self::fail('PHP stream wrappers must be rejected.');
        } catch (RenderException $e) {
            self::assertStringContainsString('local font', $e->getMessage());
        }
        try {
            NativeRuntime::renderChart('{"series":[]}', 1e-9);
            self::fail('Expected the PHP deadline to expire.');
        } catch (RenderException $e) {
            self::assertStringContainsString('timed out', $e->getMessage());
        }
        self::assertSame($loaders, spl_autoload_functions());
        self::assertArrayNotHasKey('__bloodpdfEngineM', $GLOBALS);
        self::assertStringStartsWith('%PDF-', Pdf::html('<p>Next customer</p>')->output());
    }
}
