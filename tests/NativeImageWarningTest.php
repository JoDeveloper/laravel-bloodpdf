<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use Illuminate\Support\Facades\Event;
use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Events\NativeImageWarning;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use JoDeveloper\LaravelPdf\RenderException;

final class NativeImageWarningTest extends TestCase
{
    public function test_single_render_dispatches_opt_in_image_warning_events(): void
    {
        $this->useBundledWorker();
        Event::fake([NativeImageWarning::class]);

        $pdf = Pdf::html('<img src="/bloodpdf-warning-test-missing-image.png" alt="Missing">')->native()->output();

        self::assertStringStartsWith('%PDF-', $pdf);
        Event::assertDispatched(NativeImageWarning::class, fn (NativeImageWarning $event): bool => $event->documentIndex === 0
            && $event->documentKey === null
            && $event->reason === 'image-unresolved'
        );
    }

    public function test_batch_warning_events_keep_the_original_document_key(): void
    {
        $this->useBundledWorker();
        Event::fake([NativeImageWarning::class]);

        $documents = array_fill(0, 32, '<p>Clean</p>');
        $documents['invoice-42'] = '<img src="/bloodpdf-warning-test-missing-image.png" alt="Missing">';
        $result = iterator_to_array(Pdf::nativeBatch($documents));

        self::assertCount(33, $result);
        Event::assertDispatched(NativeImageWarning::class, fn (NativeImageWarning $event): bool => $event->documentIndex === 32
            && $event->documentKey === 'invoice-42'
            && $event->reason === 'image-unresolved'
        );
    }

    public function test_multi_document_batch_reports_missing_background_and_invalid_image(): void
    {
        $this->useBundledWorker();
        Event::fake([NativeImageWarning::class]);

        $result = iterator_to_array(Pdf::nativeBatch([
            'cover' => '<div style="background-image:url(private.jpg)">Cover</div>',
            'attachment' => '<img src="data:image/png;base64,AA==">',
        ]));

        self::assertCount(2, $result);
        Event::assertDispatched(NativeImageWarning::class, fn (NativeImageWarning $event): bool => $event->documentIndex === 0
            && $event->documentKey === 'cover'
            && $event->reason === 'background-unresolved'
        );
        Event::assertDispatched(NativeImageWarning::class, fn (NativeImageWarning $event): bool => $event->documentIndex === 1
            && $event->documentKey === 'attachment'
            && $event->reason === 'image-decode'
        );
    }

    public function test_failed_render_does_not_dispatch_image_warnings(): void
    {
        $this->useBundledWorker();
        Event::fake([NativeImageWarning::class]);

        try {
            Pdf::html('<img src="/bloodpdf-warning-test-missing-image.png">')->native()
                ->font('Missing', '/missing/native-warning-test-font.ttf')->output();
            self::fail('Expected the missing font to fail the render.');
        } catch (RenderException) {
            Event::assertNotDispatched(NativeImageWarning::class);
        }
    }

    private function useBundledWorker(): void
    {
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No packaged build for this platform.');
        }

        config(['bloodpdf.binary' => null]);
    }
}
