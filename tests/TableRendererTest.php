<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use JoDeveloper\LaravelPdf\NativeRuntime;
use JoDeveloper\LaravelPdf\Renderers\NativeRenderer;
use JoDeveloper\LaravelPdf\Renderers\Table\TableRenderer;
use JoDeveloper\LaravelPdf\RenderException;
use JoDeveloper\LaravelPdf\RenderOptions;

final class TableRendererTest extends TestCase
{
    public function test_regular_php_tables_match_the_general_engine_byte_for_byte(): void
    {
        config(['bloodpdf.runtime' => 'php']);
        $renderer = new NativeRenderer;
        $options = new RenderOptions;
        foreach ([$this->report(160), str_replace(['12mm', '4pt', '<h1>Stock</h1>'], ['10mm', '2pt', ''], $this->report(127))] as $html) {
            [$expected] = NativeRuntime::renderPdf($html, $options, null, null, [], 60);
            self::assertSame($expected, TableRenderer::render($html, hrtime(true) + 60000000000));
            self::assertSame($expected, $renderer->render($html, $options));
        }
        $options->tagged = true;
        [$expected] = NativeRuntime::renderPdf($html, $options, null, null, [], 60);
        self::assertSame($expected, $renderer->render($html, $options));
    }

    public function test_short_php_tables_match_the_general_engine_byte_for_byte(): void
    {
        config(['bloodpdf.runtime' => 'php']);
        $renderer = new NativeRenderer;
        $options = new RenderOptions;
        $documents = [
            $this->report(2),
            $this->report(33),
            $this->report(71),
            str_replace(['12mm', '4pt'], ['30mm', '1pt'], $this->report(5)),
            str_replace(['<h1>Stock</h1>', '<p>Region A</p>', '<p class="qty"><strong>End of report</strong></p>'], '', $this->report(5)),
        ];
        foreach ($documents as $html) {
            [$expected] = NativeRuntime::renderPdf($html, $options, null, null, [], 60);
            self::assertSame($expected, TableRenderer::render($html, hrtime(true) + 60000000000));
            self::assertSame($expected, $renderer->render($html, $options));
        }
    }

    public function test_declines_unsupported_content_and_layout(): void
    {
        $html = $this->report(160);
        foreach ([$this->report(2048), str_replace('10pt', '9pt', $html),
            str_replace('Stock', 'A &amp; B', $html), str_replace('Stock', '<img src="data:,">', $html),
            str_replace('Stock', str_repeat('W', 90), $html), str_replace('</style>', 'p {position: fixed}</style>', $html),
            str_replace('4pt', '0pt', $html), $html.'extra'] as $input) {
            self::assertNull(TableRenderer::render($input, hrtime(true) + 60000000000));
        }
    }

    public function test_honors_deadline(): void
    {
        $this->expectException(RenderException::class);
        TableRenderer::render($this->report(160), hrtime(true) - 1);
    }

    public function test_honors_deadline_on_short_tables(): void
    {
        $this->expectException(RenderException::class);
        TableRenderer::render($this->report(2), hrtime(true) - 1);
    }

    private function report(int $count): string
    {
        $rows = '';
        for ($i = 0; $i < $count; $i++) {
            $rows .= '<tr><td>Stock (Bin '.$i.')</td><td class="qty">'.($i * 3).'</td></tr>';
        }

        return <<<HTML
        <html><head><title>Warehouse</title><style>
        @page { margin: 12mm; size: A4 }
        body { margin: 0; font-family: sans-serif; font-size: 10pt }
        h1 { font-size: 20pt }
        table { width: 100%; border-collapse: collapse }
        td, th { padding: 4pt; text-align: left; border-bottom: 1px solid #cccccc }
        th { background-color: #eeeeee }
        .qty { text-align: right }
        </style></head><body><h1>Stock</h1><p>Region A</p>
        <table><tr><th>Location</th><th class="qty">Units</th></tr>$rows</table>
        <p class="qty"><strong>End of report</strong></p></body></html>
        HTML;
    }
}
