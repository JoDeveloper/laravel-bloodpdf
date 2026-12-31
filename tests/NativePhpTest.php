<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use Illuminate\Support\Facades\Event;
use JoDeveloper\LaravelPdf\Events\NativeImageWarning;
use JoDeveloper\LaravelPdf\Facades\Pdf;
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
