<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use PHPUnit\Framework\Attributes\DataProvider;

final class NativeCompatibilityTest extends TestCase
{
    public function test_print_scale_changes_the_artwork_without_resizing_the_sheet(): void
    {
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }

        $html = '<style>body{margin:0}</style><div style="width:120px;height:80px;background:black"></div>';
        foreach ([0.5, 1.0, 2.0] as $scale) {
            $pdf = Pdf::html($html)->paperSize('320px 160px')->margin(0)->scale($scale)->output();
            $pixels = $this->rasterize($pdf);
            $edge = (int) (120 * $scale);
            self::assertSame("\x00\x00\x00", $this->pixel($pixels, $edge - 1, 20));
            self::assertSame("\xff\xff\xff", $this->pixel($pixels, $edge, 20));
        }
    }

    public function test_native_mode_handles_modern_css_colors_container_queries_and_escaped_classes(): void
    {
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }

        $html = <<<'HTML'
        <!doctype html><style>
            @page { margin: 0 }
            body { margin: 0 }
            section { width: 480px; height: 64px }
            div { width: 100%; height: 64px; background: #ee4455 }
            .mixed { background: color-mix(in srgb, #1e40af 60%, white) }
            .w-1\/2 { width: 50%; background: #118855 }
            .wrap { container-type: inline-size }
            @container (min-width: 400px) { .responsive { background: #2563eb } }
        </style>
        <section><div class="mixed"></div></section>
        <section><div class="w-1/2"></div></section>
        <section class="wrap"><div class="responsive"></div></section>
        HTML;

        $pdf = Pdf::html($html)->native()->paperSize(480, 192, 'px')->margin(0)->output();
        $pixels = $this->rasterize($pdf, 480, 192);

        self::assertSame("\x78\x8c\xcf", $this->pixel($pixels, 100, 32, 480));
        self::assertSame("\x11\x88\x55", $this->pixel($pixels, 100, 96, 480));
        self::assertSame("\xff\xff\xff", $this->pixel($pixels, 390, 96, 480));
        self::assertSame("\x25\x63\xeb", $this->pixel($pixels, 100, 160, 480));
    }

    public function test_native_mode_preserves_body_flex_and_attributes_when_injecting_page_size(): void
    {
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }

        $html = <<<'HTML'
        <style>
            body { margin: 0 }
            div { display: block; width: 80px; height: 80px }
        </style>
        <body style="display:flex">
            <div style="background:#d23f18"></div>
            <div style="background:#636363"></div>
            <div style="background:#077c71"></div>
            <div style="background:#2563eb"></div>
        </body>
        HTML;

        $pdf = Pdf::html($html)->native()->paperSize(320, 160, 'px')->margin(0)->output();
        self::assertSame(1, preg_match_all('~/Type\s*/Page\b~', $pdf));

        $pixels = $this->rasterize($pdf, 320, 160);
        foreach ([
            40 => "\xd2\x3f\x18",
            120 => "\x63\x63\x63",
            200 => "\x07\x7c\x71",
            280 => "\x25\x63\xeb",
        ] as $x => $expected) {
            self::assertSame($expected, $this->pixel($pixels, $x, 40, 320));
        }
    }

    public function test_print_margins_and_css_page_margins_round_separately(): void
    {
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }

        $html = '<style>body{margin:0}</style><div style="height:20px;background:black"></div>';
        foreach (['' => 56, '<style>@page{margin:15mm}</style>' => 57] as $css => $edge) {
            $pdf = Pdf::html($css.$html)->native()->paperSize(320, 160, 'px')->margin(15)->output();
            $pixels = $this->rasterize($pdf);

            self::assertSame("\xff\xff\xff", $this->pixel($pixels, $edge - 1, $edge));
            self::assertSame("\xff\xff\xff", $this->pixel($pixels, $edge, $edge - 1));
            self::assertSame("\x00\x00\x00", $this->pixel($pixels, $edge, $edge));
        }
    }

    public function test_missing_logos_use_the_alt_text_and_respect_explicit_dimensions(): void
    {
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }

        $html = <<<'HTML'
        <style>body{margin:0;font:16px/24px sans-serif}img{display:block}div{height:8px;background:black}</style>
        <img src="missing.png" alt=""><div></div>
        <img src="missing.png"><div></div>
        <img src="missing.png" height="32" width="100" alt=""><div></div>
        <img src="missing.png" alt="Acme invoice"><div></div>
        HTML;

        $pdf = Pdf::html($html)->native()->paperSize(320, 160, 'px')->margin(0)->output();
        self::assertSame(['Acme invoice'], $this->pageTexts($pdf));
        $pixels = $this->rasterize($pdf);
        foreach ([0, 24, 64, 96] as $edge) {
            self::assertSame("\x00\x00\x00", $this->pixel($pixels, 200, $edge));
            self::assertSame("\xff\xff\xff", $this->pixel($pixels, 200, $edge + 8));
        }
    }

    public function test_native_mode_honors_page_breaks_between_invoice_table_bodies(): void
    {
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }

        $html = <<<'HTML'
        <!doctype html><html><head><style>
            @page { margin: 0 }
            body { margin: 0; font: 18px/24px Arial, sans-serif }
            table { border-collapse: collapse; width: 100% }
            td, th { padding: 6px 12px; border: 1px solid #999; text-align: left }
            th { background: #e2e8ff }
            tbody + tbody { break-before: page }
        </style></head><body><table>
            <thead><tr><th>Invoice</th><th>Amount</th></tr></thead>
            <tbody><tr><td>First group</td><td>100</td></tr></tbody>
            <tbody><tr><td>Second group</td><td>200</td></tr></tbody>
        </table></body></html>
        HTML;

        $pdf = Pdf::html($html)->native()->paperSize(320, 160, 'px')->margin(0)->output();
        self::assertSame(2, preg_match_all('~/Type\s*/Page\b~', $pdf));

        $pages = explode("\f", $this->extractText($pdf));

        self::assertCount(2, array_filter($pages, static fn (string $page): bool => trim($page) !== ''));
        self::assertStringContainsString('Invoice', $pages[0]);
        self::assertStringContainsString('Invoice', $pages[1]);
        self::assertStringContainsString('First group', $pages[0]);
        self::assertStringNotContainsString('Second group', $pages[0]);
        self::assertStringContainsString('Second group', $pages[1]);
        self::assertStringNotContainsString('First group', $pages[1]);
    }

    #[DataProvider('firstTableRowBreakCases')]
    public function test_native_mode_handles_first_row_page_breaks_in_tables(string $html, array $expectedPages): void
    {
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }

        $pdf = Pdf::html($html)->native()->paperSize(320, 240, 'px')->margin(0)->output();
        self::assertSame(count($expectedPages), preg_match_all('~/Type\s*/Page\b~', $pdf));
        self::assertSame($expectedPages, $this->pageTexts($pdf));
    }

    public static function firstTableRowBreakCases(): iterable
    {
        yield 'first row of the second body' => [
            '<style>tr.b{break-before:page}</style><table><tbody><tr><td>one</td></tr></tbody><tbody><tr class="b"><td>x</td></tr><tr><td>two</td></tr></tbody></table>',
            ['one', 'x two'],
        ];
        yield 'empty first row of the second body' => [
            '<style>tr.b{break-before:page}</style><table><tbody><tr><td>one</td></tr></tbody><tbody><tr class="b"></tr><tr><td>two</td></tr></tbody></table>',
            ['one', 'two'],
        ];
        yield 'second body avoids internal breaks' => [
            '<style>tbody{break-inside:avoid}tr.b{break-before:page}</style><table><tbody><tr><td>one</td></tr></tbody><tbody><tr class="b"><td>x</td></tr><tr><td>two</td></tr></tbody></table>',
            ['one', 'x two'],
        ];
        yield 'repeats table header after the break' => [
            '<style>tr.b{break-before:page}</style><table><thead><tr><th>H</th></tr></thead><tbody><tr><td>one</td></tr></tbody><tbody><tr class="b"><td>x</td></tr><tr><td>two</td></tr></tbody></table>',
            ['H one', 'H x two'],
        ];
        yield 'first body row breaks after preceding content without a header' => [
            '<style>tr.b{break-before:page}</style><p>Before</p><table><tbody><tr class="b"><td>x</td></tr><tr><td>two</td></tr></tbody></table>',
            ['Before', 'x two'],
        ];
        yield 'first body row with a header does not break after preceding content' => [
            '<style>tr.b{break-before:page}</style><p>Before</p><table><thead><tr><th>H</th></tr></thead><tbody><tr class="b"><td>x</td></tr><tr><td>two</td></tr></tbody></table>',
            ['Before H x two'],
        ];
        yield 'break on the first row does not create an empty first page' => [
            '<style>tr.b{break-before:page}</style><table><tbody><tr class="b"><td>x</td></tr><tr><td>two</td></tr></tbody></table>',
            ['x two'],
        ];
    }
}
