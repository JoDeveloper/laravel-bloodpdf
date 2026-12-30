<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

final class NativeCompatibilityTest extends TestCase
{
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

        $binary = (new ExecutableFinder)->find('pdftotext');
        if (! $binary) {
            self::markTestSkipped('Install Poppler to verify invoice text placement across pages.');
        }

        // Git for Windows ships Xpdf, which requires a file for the input PDF.
        $files = new Filesystem;
        $input = $files->tempnam(sys_get_temp_dir(), 'bloodpdf-', '.pdf');
        $output = $input.'.txt';
        try {
            $files->dumpFile($input, $pdf);
            (new Process([$binary, '-layout', $input, $output]))->mustRun();
            $pages = explode("\f", file_get_contents($output));
        } finally {
            $files->remove([$input, $output]);
        }

        self::assertCount(2, array_filter($pages, static fn (string $page): bool => trim($page) !== ''));
        self::assertStringContainsString('Invoice', $pages[0]);
        self::assertStringContainsString('Invoice', $pages[1]);
        self::assertStringContainsString('First group', $pages[0]);
        self::assertStringNotContainsString('Second group', $pages[0]);
        self::assertStringContainsString('Second group', $pages[1]);
        self::assertStringNotContainsString('First group', $pages[1]);
    }
}
