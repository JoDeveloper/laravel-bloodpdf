<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use Illuminate\Support\Facades\Event;
use JoDeveloper\LaravelPdf\Assets\InlineImages;
use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Events\NativeImageWarning;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use JoDeveloper\LaravelPdf\NativeRuntime;
use JoDeveloper\LaravelPdf\RenderException;
use JoDeveloper\LaravelPdf\RenderOptions;

final class PreparedBatchTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config([
            'bloodpdf.runtime' => 'php',
            'bloodpdf.binary' => null,
            'bloodpdf.fonts' => [],
        ]);
    }

    public function test_php_prepared_batch_preserves_keys_and_bytes_for_equal_width_digits(): void
    {
        $documents = [
            'first' => $this->report('1000', '1,234.56'),
            42 => $this->report('9999', '9,876.54'),
            'third' => $this->report('0000', '0,000.00'),
            'fourth' => $this->report('4401', '4,401.00'),
        ];
        $options = $this->renderOptions();

        $prepared = iterator_to_array(Pdf::preparedBatch($documents, $options));
        $expected = array_map(fn (string $html): string => Pdf::html($html, clone $options)->output(), $documents);

        self::assertSame(array_keys($documents), array_keys($prepared));
        self::assertSame($expected, $prepared);
    }

    public function test_same_length_text_style_and_width_changes_fall_back_to_full_rendering(): void
    {
        $documents = [
            'digits' => $this->report('1234', '1,234.56'),
            'letters' => $this->report('ABCD', '1,234.56'),
            'style' => str_replace('<p>', '<p style="font-weight:bold">', $this->report('5678', '5,678.90')),
            'sign' => $this->report('9012', '-234.56'),
            'width' => $this->report('12345', '12,345.67'),
            'punctuation' => $this->report('2468', '1.234,56'),
            'compatible-after-fallback' => $this->report('1357', '1,357.90'),
        ];
        $options = $this->renderOptions();

        $prepared = iterator_to_array(Pdf::preparedBatch($documents, $options));
        $expected = array_map(fn (string $html): string => Pdf::html($html, clone $options)->output(), $documents);

        self::assertSame($expected, $prepared);
    }

    public function test_prepared_batches_are_lazy_and_do_not_share_layout_state(): void
    {
        $read = 0;
        $documents = (function () use (&$read): \Generator {
            foreach ([$this->report('1111', '1,111.11'), $this->report('2222', '2,222.22')] as $html) {
                $read++;
                yield $read => $html;
            }
        })();

        $batch = Pdf::preparedBatch($documents, $this->renderOptions());
        self::assertSame(0, $read);
        $batch->rewind();
        self::assertSame(1, $read);
        self::assertNotEmpty($batch->current());
        $first = iterator_to_array($batch);

        $second = iterator_to_array(Pdf::preparedBatch([
            'separate' => $this->report('3333', '3,333.33'),
        ], $this->renderOptions()));
        self::assertCount(2, $first);
        self::assertCount(1, $second);
        self::assertSame(
            Pdf::html($this->report('3333', '3,333.33'), $this->renderOptions())->output(),
            $second['separate'],
        );
    }

    public function test_options_that_change_layout_still_match_full_php_rendering(): void
    {
        $options = $this->renderOptions();
        $options->tagged = true;
        $options->preferCssPageSize = false;
        $options->precisePaperSize = true;
        $options->headerHtml = '<div>Header</div>';
        $options->footerHtml = '<div>Footer</div>';
        $options->scale = 0.9;

        $documents = [
            'a' => $this->report('1234', '1,234.56'),
            'b' => $this->report('5678', '5,678.90'),
        ];
        $prepared = iterator_to_array(Pdf::preparedBatch($documents, $options));
        $expected = array_map(fn (string $html): string => Pdf::html($html, clone $options)->output(), $documents);

        self::assertSame($expected, $prepared);
        self::assertStringContainsString('/StructTreeRoot', $prepared['a']);
    }

    public function test_automatic_runtime_delegates_to_the_existing_native_batch(): void
    {
        config(['bloodpdf.runtime' => 'auto', 'bloodpdf.binary' => null]);
        if (BundledBinaries::bloodpdf() === null || ! NativeRuntime::canExecute(BundledBinaries::bloodpdf())) {
            self::markTestSkipped('No packaged BloodPDF worker is available.');
        }
        $documents = [
            'first' => $this->report('1234', '1,234.56'),
            'second' => $this->report('5678', '5,678.90'),
        ];

        self::assertSame(
            iterator_to_array(Pdf::nativeBatch($documents, $this->renderOptions())),
            iterator_to_array(Pdf::preparedBatch($documents, $this->renderOptions())),
        );
    }

    public function test_invalid_documents_and_options_are_rejected_lazily(): void
    {
        try {
            iterator_to_array(Pdf::preparedBatch(['ok' => $this->report('1000', '1,234.56'), 'bad' => null]));
            self::fail('Expected a non-string document to fail.');
        } catch (\InvalidArgumentException $exception) {
            self::assertStringContainsString('HTML string', $exception->getMessage());
        }

        $options = $this->renderOptions();
        $options->scale = 3;
        $this->expectException(\InvalidArgumentException::class);
        iterator_to_array(Pdf::preparedBatch([$this->report('1000', '1,234.56')], $options));
    }

    public function test_images_fall_back_without_losing_warning_indices_or_keys(): void
    {
        Event::fake([NativeImageWarning::class]);
        $documents = [
            'clean' => $this->report('1000', '1,234.56'),
            'missing' => $this->report('2000', '2,000.00').'<img src="/missing-prepared-batch.png" alt="Missing">',
            'inline' => $this->report('3000', '3,000.00').'<img src="data:image/png;base64,AA==">',
        ];

        $result = iterator_to_array(Pdf::preparedBatch($documents, $this->renderOptions()));

        self::assertSame(array_keys($documents), array_keys($result));
        self::assertCount(3, $result);
        Event::assertDispatched(NativeImageWarning::class, fn (NativeImageWarning $event): bool => $event->documentIndex === 1
            && $event->documentKey === 'missing'
            && $event->reason === 'image-unresolved');
        Event::assertDispatched(NativeImageWarning::class, fn (NativeImageWarning $event): bool => $event->documentIndex === 2
            && $event->documentKey === 'inline'
            && $event->reason === 'image-decode');
    }

    public function test_inline_asset_budget_is_checked_before_prepared_rendering(): void
    {
        $html = '<img src="data:image/png;base64,'.str_repeat('A', InlineImages::MAX_BYTES + 1).'">';

        $this->expectException(RenderException::class);
        $this->expectExceptionMessage('Embedded data URLs exceed 16 MiB');
        iterator_to_array(Pdf::preparedBatch([
            'first' => '<p>Invoice 1000</p>',
            'second' => '<p>Invoice 1001</p>',
            'oversized-inline' => $html,
        ], $this->renderOptions()));
    }

    public function test_empty_prepared_batch_does_not_initialize_the_php_engine(): void
    {
        self::assertSame([], iterator_to_array(Pdf::preparedBatch([], $this->renderOptions())));
    }

    private function report(string $number, string $total): string
    {
        return '<!doctype html><style>body{font-size:12pt;font-family:sans-serif}p{margin:0}</style>'
            .'<h1>Report '.$number.'</h1><p>Total '.$total.'</p>';
    }

    private function renderOptions(): RenderOptions
    {
        $options = new RenderOptions;
        $options->format = 'A4';
        $options->margins = ['top' => 12, 'right' => 12, 'bottom' => 12, 'left' => 12, 'unit' => 'mm'];

        return $options;
    }
}
