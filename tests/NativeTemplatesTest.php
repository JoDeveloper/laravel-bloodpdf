<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use JoDeveloper\LaravelPdf\PdfServiceProvider;
use JoDeveloper\LaravelPdf\RenderOptions;

final class NativeTemplatesTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [PdfServiceProvider::class];
    }

    protected function setUp(): void
    {
        parent::setUp();

        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }
    }

    public function test_blade_page_numbers_work_without_the_spatie_provider(): void
    {
        $pdf = Pdf::html('<p>First</p><p style="break-before:page">Second</p>')
            ->footerView('pdf-footer')
            ->output();

        self::assertSame(['First Page 1 of 2', 'Second Page 2 of 2'], $this->pageTexts($pdf));
    }

    public function test_native_headers_and_footers_render_positions_and_page_numbers(): void
    {
        $pdf = Pdf::html(<<<'HTML'
            <style>body{margin:0;font-size:14px}</style>
            <div>Body one</div>
            <div style="break-before:page">Body two</div>
            <div style="break-before:page">Body three</div>
            HTML)
            ->native()
            ->paperSize(320, 160, 'px')
            ->margins(24, 0, 24, 0, 'px')
            ->headerHtml('<div style="position:absolute;top:3px;left:8px;font-size:10pt">Header <span class="pageNumber"></span> of <span class="totalPages"></span></div>')
            ->footerHtml('<div style="position:fixed;bottom:3px;right:8px;font-size:10pt">Footer <span class="pageNumber"></span> of <span class="totalPages"></span></div>')
            ->output();

        self::assertSame([
            'Header 1 of 3 Body one Footer 1 of 3',
            'Header 2 of 3 Body two Footer 2 of 3',
            'Header 3 of 3 Body three Footer 3 of 3',
        ], $this->pageTexts($pdf));
    }

    public function test_native_batch_templates_restart_page_numbers_for_each_document(): void
    {
        $options = new RenderOptions;
        $options->paperSize = ['width' => 320, 'height' => 160, 'unit' => 'px'];
        $options->margins = ['top' => 24, 'right' => 0, 'bottom' => 24, 'left' => 0, 'unit' => 'px'];
        $options->headerHtml = '<div style="position:absolute;top:3px;left:8px;font-size:10pt">Batch <span class="pageNumber"></span> of <span class="totalPages"></span></div>';
        $options->footerHtml = '<div style="position:fixed;bottom:3px;right:8px;font-size:10pt">End <span class="pageNumber"></span> of <span class="totalPages"></span></div>';
        $documents = [
            'long' => '<div>Long one</div><div style="break-before:page">Long two</div>',
            'short' => '<div>Short one</div>',
        ];

        $pdfs = iterator_to_array(Pdf::nativeBatch($documents, $options));
        self::assertSame(array_keys($documents), array_keys($pdfs));

        self::assertSame([
            'Batch 1 of 2 Long one End 1 of 2',
            'Batch 2 of 2 Long two End 2 of 2',
        ], $this->pageTexts($pdfs['long']));
        self::assertSame(['Batch 1 of 1 Short one End 1 of 1'], $this->pageTexts($pdfs['short']));
    }
}
