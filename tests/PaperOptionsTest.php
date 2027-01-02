<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use InvalidArgumentException;
use JoDeveloper\LaravelPdf\Enums\PaperFormat;
use JoDeveloper\LaravelPdf\Enums\PaperUnit;
use JoDeveloper\LaravelPdf\Enums\PdfStandard;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use JoDeveloper\LaravelPdf\PaperSize;
use JoDeveloper\LaravelPdf\Renderer;
use JoDeveloper\LaravelPdf\RenderOptions;

final class PaperOptionsTest extends TestCase
{
    /** @var list<RenderOptions> */
    private array $rendered = [];

    private function captureDocument(callable $build): RenderOptions
    {
        $renderer = $this->createStub(Renderer::class);
        $renderer->method('render')->willReturnCallback(function (string $source, RenderOptions $options): string {
            $this->rendered[] = clone $options;

            return '%PDF-test';
        });
        $this->app->instance(Renderer::class, $renderer);

        $build(Pdf::html('<p>Invoice</p>'))->output();

        return $this->rendered[array_key_last($this->rendered)];
    }

    public function test_paper_format_enum_sets_a_standard_sheet(): void
    {
        $options = $this->captureDocument(fn ($doc) => $doc->paperSize(PaperSize::inches(4, 6))->format(PaperFormat::Letter));
        self::assertSame('Letter', $options->format);
        self::assertNull($options->paperSize);

        $options = $this->captureDocument(fn ($doc) => $doc->format(PaperFormat::A4));
        self::assertSame('A4', $options->format);
        self::assertNull($options->paperSize);

        $options = $this->captureDocument(fn ($doc) => $doc->paperSize(PaperFormat::Tabloid));
        self::assertSame('Tabloid', $options->format);
        self::assertNull($options->paperSize);
    }

    public function test_pdf_standard_enum_matches_the_supported_standards(): void
    {
        self::assertSame(
            RenderOptions::PDF_STANDARDS,
            array_map(static fn (PdfStandard $standard): string => $standard->value, PdfStandard::cases()),
        );

        foreach (PdfStandard::cases() as $standard) {
            $options = $this->captureDocument(fn ($doc) => $doc->pdfStandard($standard));
            self::assertSame($standard->value, $options->pdfStandard);
        }
    }

    public function test_paper_size_value_object_and_units_set_dimensions(): void
    {
        $options = $this->captureDocument(fn ($doc) => $doc->paperSize(PaperSize::inches(4, 6)));
        self::assertSame(['width' => 4.0, 'height' => 6.0, 'unit' => 'in'], $options->paperSize);
        self::assertNull($options->format);

        $options = $this->captureDocument(fn ($doc) => $doc->paperSize(PaperSize::make(10, 5, PaperUnit::Centimeter)));
        self::assertSame(['width' => 10.0, 'height' => 5.0, 'unit' => 'cm'], $options->paperSize);

        $options = $this->captureDocument(fn ($doc) => $doc->paperSize(100, 50, PaperUnit::Millimeter));
        self::assertSame(['width' => 100.0, 'height' => 50.0, 'unit' => 'mm'], $options->paperSize);

        $options = $this->captureDocument(fn ($doc) => $doc->margins(1, 2, 3, 4, PaperUnit::Pixel));
        self::assertSame(['top' => 1.0, 'right' => 2.0, 'bottom' => 3.0, 'left' => 4.0, 'unit' => 'px'], $options->margins);
    }

    public function test_paper_size_arguments_cannot_be_combined_with_a_value_object_or_format(): void
    {
        foreach ([
            fn () => Pdf::html('test')->paperSize(PaperSize::mm(100, 50), 50),
            fn () => Pdf::html('test')->paperSize(PaperSize::mm(100, 50), null, 'in'),
            fn () => Pdf::html('test')->paperSize(PaperFormat::A4, 50),
            fn () => Pdf::html('test')->paperSize(PaperFormat::A4, null, 'mm'),
        ] as $call) {
            try {
                $call();
                self::fail('Expected a combined paper size call to fail.');
            } catch (InvalidArgumentException) {
                self::addToAssertionCount(1);
            }
        }
    }

    public function test_enum_options_render_identically_to_string_options(): void
    {
        config(['bloodpdf.runtime' => 'php']);

        self::assertSame(
            Pdf::html('<p>Enum paper</p>')->format('A4')->output(),
            Pdf::html('<p>Enum paper</p>')->format(PaperFormat::A4)->output(),
        );
        self::assertSame(
            Pdf::html('<p>Enum label</p>')->paperSize(4, 6, 'in')->preferCssPageSize(false)->output(),
            Pdf::html('<p>Enum label</p>')->paperSize(PaperSize::inches(4, 6))->preferCssPageSize(false)->output(),
        );
        self::assertSame(
            Pdf::html('<p>Invoice</p>')->pdfStandard('pdfa-3b')->lang('en')->title('Invoice')->output(),
            Pdf::html('<p>Invoice</p>')->pdfStandard(PdfStandard::PdfA3b)->lang('en')->title('Invoice')->output(),
        );
    }
}
