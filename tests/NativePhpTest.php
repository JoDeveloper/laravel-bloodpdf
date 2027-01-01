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

    public function test_short_css_labels_keep_their_height_in_both_renderers(): void
    {
        $html = '<style>@page{size:100pt 50pt;margin:0}body{margin:0}</style>Label';
        $pdf = Pdf::html($html)->output();
        self::assertStringContainsString('/MediaBox [0 0 100.08 49.92]', $pdf);

        config(['bloodpdf.runtime' => 'auto']);
        self::assertSame(Pdf::html($html)->output(), $pdf);
    }

    public function test_long_tables_fit_the_php_renderer_stack(): void
    {
        // Explicit document wrappers add layout frames during streaming.
        $html = '<html><body><table>'
            .str_repeat('<tr><td>Invoice item</td><td>35.20</td></tr>', 160)
            .'</table><p>Total 5632.00</p></body></html>';
        $render = static fn () => Pdf::html($html)->format('A4')->margin(12)->output();
        $pdf = $render();
        self::assertGreaterThan(1, preg_match_all('~/Type\s*/Page\b~', $pdf));

        config(['bloodpdf.runtime' => 'auto']);
        self::assertSame($render(), $pdf);
    }

    public function test_streamed_invoices_match_with_escaped_text_and_late_column_widths(): void
    {
        $html = '<style>table{width:100%;border-collapse:collapse}td{border-bottom:1px solid #ccc;padding:4pt}'
            .'.amount{text-align:right;font-variant-numeric:tabular-nums}</style><table><tbody>'
            .str_repeat('<tr><td>Item (A) \\ B</td><td class="amount">35.20</td></tr>', 160)
            .'<tr><td>Café</td><td class="amount">1,000,000.00</td></tr>'
            .'<tr><td colspan="2"><b>End of invoice</b></td></tr></tbody></table>';
        $render = static fn () => Pdf::html($html)->format('A4')->margin(12)->output();
        $pdf = $render();
        self::assertGreaterThan(1, preg_match_all('~/Type\s*/Page\b~', $pdf));

        config(['bloodpdf.runtime' => 'auto']);
        self::assertSame($render(), $pdf);
    }

    public function test_repeated_table_cells_preserve_text_and_border_changes_across_pages(): void
    {
        $html = '<style>table{width:100%;border-collapse:collapse}td{border-bottom:1px solid #aaa;padding:3pt}'
            .'.amount{text-align:right}.subtotal td{border-top:3px solid blue;padding:5pt}'
            .'tr:first-child td{font-weight:bold}</style><table><tbody>';
        for ($i = 0; $i < 165; ++$i) {
            $text = match ($i) {
                35 => str_repeat('Wrapped description ', 10),
                64 => 'A &amp; B (component) \\ 2',
                81 => '',
                126 => '<strong>Café</strong>',
                129 => 'Renée',
                default => 'Item '.$i,
            };
            $html .= ($i % 42 === 40 ? '<tr class="subtotal">' : '<tr>')
                .'<td>'.$text.'</td><td class="amount">'.$i.'.25</td></tr>';
        }
        $html .= '</tbody></table>';

        $render = static fn (string $source) => Pdf::html($source)->format('A4')->margin(12)->output();
        $pdf = $render($html);
        self::assertGreaterThan(1, preg_match_all('~/Type\s*/Page\b~', $pdf));
        config(['bloodpdf.runtime' => 'auto']);
        self::assertSame($render($html), $pdf);
        // Extra attributes force ordinary attribute parsing and CSS resolution.
        self::assertSame($render(str_replace('<td', '<td data-cell=""', $html)), $pdf);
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

    public function test_shared_php_stores_preserve_layout_and_trap_before_writing_past_memory(): void
    {
        require_once __DIR__.'/../resources/php/engine/runtime.php';

        try {
            Engine\__init();
            $end = $GLOBALS['__bloodpdfEngineN'];
            $expected = pack('V2P2', 0x89abcdef, 0, PHP_INT_MIN, PHP_INT_MAX);
            Engine\__store24($end - 24, PHP_INT_MAX, PHP_INT_MIN, 0x89abcdef);
            self::assertSame($expected, Engine\__mem_read($end - 24, 24));
            try {
                Engine\__zero24($end - 23);
                self::fail('An out-of-bounds write must trap.');
            } catch (\RuntimeException $exception) {
                self::assertStringContainsString('out of bounds memory access', $exception->getMessage());
            }
            self::assertSame($expected, Engine\__mem_read($end - 24, 24));
            Engine\__zero24($end - 24);
            self::assertSame(str_repeat("\0", 24), Engine\__mem_read($end - 24, 24));
        } finally {
            Engine\__reset();
        }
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
