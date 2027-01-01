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
        for ($i = 0; $i < 165; $i++) {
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
            $expected = pack('V2P2', 0x89ABCDEF, 0, PHP_INT_MIN, PHP_INT_MAX);
            Engine\__store24($end - 24, PHP_INT_MAX, PHP_INT_MIN, 0x89ABCDEF);
            self::assertSame($expected, Engine\__mem_read($end - 24, 24));
            try {
                Engine\__zero24($end - 23);
                self::fail('An out-of-bounds write must trap.');
            } catch (\RuntimeException $exception) {
                self::assertStringContainsString('out of bounds memory access', $exception->getMessage());
            }
            try {
                Engine\__storeI64($end - 7, 0);
                self::fail('An out-of-bounds zero store must trap.');
            } catch (\RuntimeException $exception) {
                self::assertStringContainsString('out of bounds memory access', $exception->getMessage());
            }
            self::assertSame($expected, Engine\__mem_read($end - 24, 24));
            Engine\__storeI64($end - 8, 0);
            self::assertSame(substr($expected, 0, 16).str_repeat("\0", 8), Engine\__mem_read($end - 24, 24));
            Engine\__zero24($end - 24);
            self::assertSame(str_repeat("\0", 24), Engine\__mem_read($end - 24, 24));
        } finally {
            Engine\__reset();
        }
    }

    public function test_php_inline_strings_preserve_binary_data_and_ascii_whitespace_rules(): void
    {
        require_once __DIR__.'/../resources/php/engine/runtime.php';

        try {
            Engine\__init();
            $end = $GLOBALS['__bloodpdfEngineN'];
            $src = $end - 48;
            $dst = $end - 24;
            $packed = static fn (string $value) => str_pad($value, 23, "\0").chr(128 + strlen($value));
            foreach ([0, 1, 7, 8, 15, 16, 22, 23] as $length) {
                $text = substr("A\0ZÉabcdeFGHIJKLMNOPQRS", 0, $length);
                Engine\__mem_write($src, $text);
                self::assertTrue(Engine\__packText($dst, $src, $length));
                self::assertSame($packed($text), Engine\__mem_read($dst, 24));
                self::assertTrue(Engine\__inlineText($dst, $dst, false));
                self::assertSame($packed(strtolower($text)), Engine\__mem_read($dst, 24));
            }
            Engine\__mem_write($src, $packed(" \t\n\f\r\vA\0 \r"));
            self::assertTrue(Engine\__inlineText($dst, $src, true));
            self::assertSame($packed("\vA\0"), Engine\__mem_read($dst, 24));

            Engine\__mem_write($src, str_repeat("\0", 24));
            self::assertFalse(Engine\__inlineText($dst, $src, false));
            self::assertFalse(Engine\__inlineText($dst, $dst + 1, true));
            self::assertFalse(Engine\__packText($dst, $src, 24));
            self::assertFalse(Engine\__packText($dst, $end, 1));
            self::assertFalse(Engine\__packText($dst + 1, $src, 1));
            self::assertSame($packed("\vA\0"), Engine\__mem_read($dst, 24));
        } finally {
            Engine\__reset();
        }
    }

    public function test_php_memory_copies_preserve_overlaps_across_windows_and_guard_bytes(): void
    {
        require_once __DIR__.'/../resources/php/engine/runtime.php';

        try {
            Engine\__init();
            $bytes = str_repeat("\0\0\0\0\x80A\0B\xff", 16000).str_repeat("\xa5", 8);
            foreach ([0, 127, 128, 8191, 8192, 8193, 65535, 65536, 65537] as $length) {
                $end = strlen($bytes) - 8 - $length;
                foreach ([[0, 1], [1, 0], [0, 8193], [8193, 0], [$end, 0], [0, $end]] as [$to, $from]) {
                    $memory = $bytes;
                    Engine\__copy($memory, $to, $from, $length);
                    self::assertSame(substr_replace($bytes, substr($bytes, $from, $length), $to, $length), $memory);
                }
                foreach ([0, 0xFF, 0x141] as $value) {
                    $memory = $bytes;
                    Engine\__fill($memory, $end, $value, $length);
                    self::assertSame(substr_replace($bytes, str_repeat(chr($value & 255), $length), $end, $length), $memory);
                }
            }
        } finally {
            Engine\__reset();
        }
    }

    public function test_php_memory_operations_check_bounds_and_deadline_before_writing(): void
    {
        require_once __DIR__.'/../resources/php/engine/runtime.php';

        try {
            Engine\__init();
            $memory = $original = str_repeat('a', 128).str_repeat('b', 128).'guard123';
            foreach ([[129, 0], [0, 129], [-1, 0], [0, -1]] as [$to, $from]) {
                try {
                    Engine\__copy($memory, $to, $from, 128);
                    self::fail('Expected out-of-bounds copy to fail.');
                } catch (\RuntimeException $e) {
                    self::assertStringContainsString('out of bounds', $e->getMessage());
                }
            }
            try {
                Engine\__fill($memory, 129, 0, 128);
                self::fail('Expected out-of-bounds fill to fail.');
            } catch (\RuntimeException $e) {
                self::assertStringContainsString('out of bounds', $e->getMessage());
            }
            $GLOBALS['__bloodpdfEngineDeadline'] = 0;
            foreach (['copy', 'fill'] as $operation) {
                try {
                    if ($operation === 'copy') {
                        Engine\__copy($memory, 128, 0, 128);
                    } else {
                        Engine\__fill($memory, 128, 0, 128);
                    }
                    self::fail('Expected expired deadline to fail.');
                } catch (\RuntimeException $e) {
                    self::assertStringContainsString('timed out', $e->getMessage());
                }
            }
            self::assertSame($original, $memory);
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
