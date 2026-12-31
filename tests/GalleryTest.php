<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Facades\Pdf;

final class GalleryTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }

        config(['bloodpdf.binary' => null, 'bloodpdf.fonts' => []]);
        app('view')->addNamespace('gallery', __DIR__.'/../examples/gallery');
    }

    public function test_gallery_pages_are_single_page_tagged_vector_pdfs(): void
    {
        $examples = [
            'report' => ['Monthly trail report', '18.6 km', '124', '37'],
            'invoice' => ['Invoice', '$3,700.00', '-$1,200.00', '$2,500.00'],
            'dashboard' => ['Sales dashboard', '$146,600', '4,840', '$30.29', 'Completed orders by month', 'Feb', 'Orders by channel', '2,455'],
        ];

        foreach ($examples as $view => $labels) {
            $pdf = Pdf::view("gallery::$view")
                ->format('A4')
                ->margin(0)
                ->tagged()
                ->output();

            $published = file_get_contents(__DIR__."/../docs/demos/$view.pdf");
            foreach (['generated' => $pdf, 'published' => $published] as $source => $document) {
                $sample = "$source $view";
                self::assertSame(1, preg_match_all('~/Type\s*/Page\b~', $document), $sample);
                self::assertStringContainsString('/StructTreeRoot', $document, $sample);
                self::assertStringNotContainsString('/Subtype /Image', $document, $sample);
                self::assertStringNotContainsString('/JavaScript', $document, $sample);

                $text = $this->extractText($document);
                foreach ($labels as $label) {
                    self::assertStringContainsString($label, $text, "$sample is missing {$label}");
                }
            }
        }
    }

    public function test_published_webfonts_boarding_pass_is_tagged_single_page_with_embedded_fonts(): void
    {
        $pdf = file_get_contents(__DIR__.'/../docs/demos/webfonts.pdf');

        self::assertSame(1, preg_match_all('~/Type\\s*/Page\\b~', $pdf));
        self::assertStringContainsString('/StructTreeRoot', $pdf);
        self::assertStringContainsString('/FontFile2', $pdf);
        self::assertStringContainsString('IBMPlexSans', $pdf);
        self::assertStringContainsString('NotoSansArabic', $pdf);

        $text = $this->extractText($pdf);
        foreach (['Boarding pass', 'Samira Haddad', 'AMM', 'BEY'] as $label) {
            self::assertStringContainsString($label, $text);
        }
    }

    public function test_dashboard_handles_months_without_orders(): void
    {
        $sales = array_fill_keys(['Jan', 'Feb', 'Mar'], [
            'revenue' => 0, 'shop' => 0, 'web' => 0, 'trade' => 0,
        ]);

        $pdf = Pdf::view('gallery::dashboard', ['sales' => $sales])->format('A4')->margin(0)->output();
        $text = $this->extractText($pdf);
        self::assertStringContainsString('No orders in this period.', $text);
        self::assertStringContainsString('N/A', $text);
    }

    public function test_invoice_accepts_application_data_and_recalculates_totals(): void
    {
        $pdf = Pdf::view('gallery::invoice', [
            'reference' => 'INV-CUSTOM',
            'client' => 'Alpine Press',
            'items' => [
                ['description' => 'Editing', 'hours' => 2, 'rateCents' => 15000],
                ['description' => 'Proofreading', 'hours' => 3, 'rateCents' => 10000],
            ],
            'depositCents' => 12500,
        ])
            ->format('A4')
            ->margin(0)
            ->output();

        $text = $this->extractText($pdf);
        self::assertStringContainsString('INV-CUSTOM', $text);
        self::assertStringContainsString('Alpine Press', $text);
        self::assertStringContainsString('$600.00', $text);
        self::assertStringContainsString('-$125.00', $text);
        self::assertStringContainsString('$475.00', $text);
    }
}
