<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use InvalidArgumentException;
use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use JoDeveloper\LaravelPdf\Renderers\NativeRenderer;
use JoDeveloper\LaravelPdf\Renderers\NativeWorker;
use JoDeveloper\LaravelPdf\RenderOptions;

final class StandardsTest extends TestCase
{
    private const HTML = '<!DOCTYPE html><html lang="de"><head><title>Fallback title</title></head>'
        .'<body><h1>Invoice 2026-017</h1><p>Total: 49.00 EUR</p></body></html>';

    private const FACTURX = '<?xml version="1.0"?><rsm:CrossIndustryInvoice xmlns:rsm="urn:un:unece:uncefact:data:standard:CrossIndustryInvoice:100"/>';

    private function invoice()
    {
        return Pdf::html(self::HTML)
            ->pdfStandard('pdfa-3b')
            ->lang('de-DE')
            ->title('Invoice 2026-017')
            ->author('Acme GmbH')
            ->creationDate('2026-12-31T10:00:00Z')
            ->attach(self::FACTURX, 'factur-x.xml', 'text/xml', 'alternative', 'Factur-X invoice');
    }

    private function assertInvoiceMarkers(string $pdf): void
    {
        self::assertStringStartsWith('%PDF-', $pdf);
        foreach ([
            '<pdfaid:part>3</pdfaid:part>',
            '<pdfaid:conformance>B</pdfaid:conformance>',
            '<xmp:CreateDate>2026-12-31T10:00:00Z</xmp:CreateDate>',
            '/Title (Invoice 2026-017)',
            '/Author (Acme GmbH)',
            '/Lang (de-DE)',
            '/CreationDate (D:20261231100000Z)',
            '/EmbeddedFiles',
            '/Filespec',
            '/AFRelationship /Alternative',
            'factur-x.xml',
            'Factur-X PDFA Extension Schema',
        ] as $needle) {
            self::assertStringContainsString($needle, $pdf, $needle);
        }
    }

    public function test_pdfa3_invoice_embeds_facturx_metadata_and_attachment(): void
    {
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }

        $this->assertInvoiceMarkers($this->invoice()->output());
    }

    public function test_php_fallback_matches_the_native_worker_for_standards_metadata_and_attachments(): void
    {
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }

        $native = $this->invoice()->output();
        config(['bloodpdf.runtime' => 'php']);
        $php = $this->invoice()->output();

        $this->assertInvoiceMarkers($php);
        self::assertSame($native, $php);
    }

    public function test_php_fallback_renders_pdfua_and_metadata_without_a_binary(): void
    {
        config(['bloodpdf.runtime' => 'php']);
        $pdf = Pdf::html(self::HTML)
            ->pdfStandard('pdfua-1')
            ->lang('de-DE')
            ->title('Invoice 2026-017')
            ->author('Acme GmbH')
            ->creationDate(new \DateTimeImmutable('2026-12-31 11:00:00', new \DateTimeZone('Europe/Berlin')))
            ->output();

        self::assertStringContainsString('<pdfuaid:part>1</pdfuaid:part>', $pdf);
        self::assertStringContainsString('/Lang (de-DE)', $pdf);
        self::assertStringContainsString('/Title (Invoice 2026-017)', $pdf);
        self::assertStringContainsString('/CreationDate (D:20261231100000Z)', $pdf);
        self::assertStringContainsString('/StructTreeRoot', $pdf);
    }

    public function test_templates_and_attachments_reach_batch_documents_in_order(): void
    {
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }

        $options = new RenderOptions;
        $options->headerHtml = '<div style="font-size:10px">Invoice header</div>';
        $options->footerHtml = '<div style="font-size:10px">Page @pageNumber</div>';
        $options->pdfStandard = 'pdfa-3b';
        $options->lang = 'de-DE';
        $options->attachments[] = [
            'bytes' => self::FACTURX,
            'name' => 'factur-x.xml',
            'mime' => 'text/xml',
            'relationship' => 'alternative',
            'description' => 'Factur-X invoice',
        ];

        $documents = [
            'a' => '<!DOCTYPE html><html lang="de"><title>Invoice A</title><body><p>First document</p></body></html>',
            'b' => '<!DOCTYPE html><html lang="de"><title>Invoice B</title><body><p>Second document</p></body></html>',
        ];
        $pages = [...Pdf::nativeBatch($documents, $options)];

        self::assertCount(2, $pages);
        foreach ($pages as $pdf) {
            self::assertStringContainsString('/EmbeddedFiles', $pdf);
            self::assertStringContainsString('factur-x.xml', $pdf);
            self::assertStringContainsString('/Lang (de-DE)', $pdf);
        }
    }

    public function test_reusing_the_worker_keeps_document_options_and_attachments(): void
    {
        $binary = BundledBinaries::bloodpdf();
        if ($binary === null || ! NativeWorker::supports([], '')) {
            self::markTestSkipped('Requires the bundled executable and selectable process pipes.');
        }

        $options = new RenderOptions;
        $options->pdfStandard = 'pdfa-3b';
        $options->lang = 'de-DE';
        $options->attachments[] = [
            'bytes' => self::FACTURX,
            'name' => 'factur-x.xml',
            'mime' => 'text/xml',
            'relationship' => 'alternative',
            'description' => '',
        ];

        $renderer = new NativeRenderer($binary);
        $first = $renderer->render(self::HTML, $options);
        $second = $renderer->render(self::HTML, $options);

        self::assertSame($first, $second);
        self::assertStringContainsString('/EmbeddedFiles', $second);
        self::assertStringContainsString('factur-x.xml', $second);
    }

    public function test_it_rejects_invalid_standard_language_date_and_attachment(): void
    {
        $cases = [
            ['pdfStandard', 'pdfa-9z'],
            ['lang', 'de DE'],
            ['creationDate', 'yesterday'],
            ['attach', ['data', '']],
        ];
        foreach ($cases as [$method, $argument]) {
            try {
                $document = Pdf::html('<p>Invalid</p>');
                $method === 'attach' ? $document->attach(...$argument) : $document->{$method}($argument);
                self::fail("Expected {$method} to reject the value.");
            } catch (InvalidArgumentException) {
                self::addToAssertionCount(1);
            }
        }

        $document = Pdf::html('<p>Invalid</p>');
        $this->expectException(InvalidArgumentException::class);
        $document->attach('data', 'file.txt', 'text/plain', 'parent');
    }

    public function test_it_rejects_invalid_metadata_assigned_directly(): void
    {
        $options = new RenderOptions;
        $options->pdfStandard = 'pdfa-4';

        $this->expectException(InvalidArgumentException::class);
        (new NativeRenderer('/missing/bloodpdf'))->render('<p>Invalid</p>', $options);
    }

    public function test_it_rejects_more_than_256_attachments(): void
    {
        $document = Pdf::html('<p>Too many</p>');
        for ($i = 0; $i < 256; $i++) {
            $document->attach('x', 'file-'.$i.'.txt');
        }

        $this->expectException(InvalidArgumentException::class);
        $document->attach('x', 'overflow.txt');
    }
}
