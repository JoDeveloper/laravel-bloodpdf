<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use Illuminate\Support\Facades\Event;
use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Events\NativeImageWarning;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use JoDeveloper\LaravelPdf\NativeRuntime;
use JoDeveloper\LaravelPdf\Renderers\NativeRenderer;
use JoDeveloper\LaravelPdf\Renderers\NativeWorker;
use JoDeveloper\LaravelPdf\RenderOptions;
use WeakReference;

final class NativeWorkerScopeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        if (! NativeWorker::supports([], '') || ! NativeRuntime::canExecute(BundledBinaries::bloodpdf())) {
            self::markTestSkipped('Requires a bundled executable and selectable process pipes.');
        }
        config(['bloodpdf.binary' => null, 'bloodpdf.reuse_worker' => true]);
    }

    public function test_facade_reuses_the_scoped_worker_and_matches_a_cold_render(): void
    {
        $html = '<!doctype html><style>body{margin:0}</style><h1>Scoped invoice</h1>';
        $expected = (new NativeRenderer)->render($html, new RenderOptions);

        self::assertFalse(app()->resolved(NativeWorker::class));
        self::assertSame($expected, Pdf::html($html)->native()->output());
        self::assertTrue(app()->resolved(NativeWorker::class));
        $worker = app(NativeWorker::class);

        self::assertSame($expected, Pdf::html($html)->native()->output());
        self::assertSame($worker, app(NativeWorker::class));
    }

    public function test_changed_render_options_match_cold_renders_on_the_same_scoped_worker(): void
    {
        $html = '<!doctype html><style>body{margin:0}</style><p>Option change</p>';
        $first = new RenderOptions;
        $first->paperSize = ['width' => 100, 'height' => 50, 'unit' => 'mm'];
        $first->preferCssPageSize = false;
        $first->scale = 0.8;
        $second = new RenderOptions;
        $second->paperSize = ['width' => 180, 'height' => 80, 'unit' => 'mm'];
        $second->preferCssPageSize = false;
        $second->scale = 1.1;

        $expectedFirst = (new NativeRenderer)->render($html, clone $first);
        $expectedSecond = (new NativeRenderer)->render($html, clone $second);

        self::assertSame($expectedFirst, Pdf::html($html, $first)->native()->output());
        self::assertSame($expectedSecond, Pdf::html($html, $second)->native()->output());
        self::assertNotSame($expectedFirst, $expectedSecond);
        self::assertTrue(app()->resolved(NativeWorker::class));
    }

    public function test_image_warnings_belong_only_to_the_current_document(): void
    {
        Event::fake([NativeImageWarning::class]);
        $clean = '<!doctype html><p>Clean document</p>';
        $missing = '<!doctype html><img src="/bloodpdf-worker-scope-missing-image.png" alt="Missing">';

        self::assertStringStartsWith('%PDF-', Pdf::html($clean)->native()->output());
        Event::assertNotDispatched(NativeImageWarning::class);
        self::assertStringStartsWith('%PDF-', Pdf::html($missing)->native()->output());
        self::assertStringStartsWith('%PDF-', Pdf::html($clean)->native()->output());

        Event::assertDispatchedTimes(NativeImageWarning::class, 1);
        Event::assertDispatched(NativeImageWarning::class, fn (NativeImageWarning $event): bool => $event->reason === 'image-unresolved'
            && $event->documentIndex === 0 && $event->documentKey === null);
    }

    public function test_batches_bypass_worker_reuse_and_full_layout_reuses_it(): void
    {
        iterator_to_array(Pdf::nativeBatch(['one']));
        self::assertFalse(app()->resolved(NativeWorker::class));
        self::assertFalse(NativeWorker::supports(['bloodpdf', '--full-layout', '0'], ''));

        $documents = ['<p>Note<span style="float:footnote">Details</span></p>'];
        foreach (['FoOtNoTe', 'RUNNING(', 'Target-Counter', 'TARGET-TEXT'] as $keyword) {
            $documents[] = '<table>'.str_repeat('<tr><td>Product</td></tr>', 160).'</table><!-- '.$keyword.' -->';
        }
        foreach ($documents as $html) {
            $expected = (new NativeRenderer)->render($html, new RenderOptions);
            self::assertSame($expected, Pdf::html($html)->output());
        }
        self::assertTrue(app()->resolved(NativeWorker::class));
        $worker = app(NativeWorker::class);
        $expected = (new NativeRenderer)->render('<p>Footnote again</p>', new RenderOptions);
        self::assertSame($expected, Pdf::html('<p>Footnote again</p>')->output());
        self::assertSame($worker, app(NativeWorker::class));

        $normal = '<p>Plain document</p>';
        self::assertSame((new NativeRenderer)->render($normal, new RenderOptions), Pdf::html($normal)->output());
        self::assertSame($worker, app(NativeWorker::class));
    }

    public function test_templates_reuse_the_scoped_worker_and_restart_when_they_change(): void
    {
        $html = '<!doctype html><style>body{margin:0}</style><p>Template reuse</p>';
        $first = new RenderOptions;
        $first->footerHtml = '<div>Page <span class="pageNumber"></span></div>';
        $second = clone $first;
        $second->footerHtml = '<div>Sheet <span class="pageNumber"></span></div>';

        $expectedFirst = (new NativeRenderer)->render($html, clone $first);
        $expectedSecond = (new NativeRenderer)->render($html, clone $second);

        self::assertSame($expectedFirst, Pdf::html($html, clone $first)->output());
        self::assertTrue(app()->resolved(NativeWorker::class));
        $worker = app(NativeWorker::class);

        self::assertSame($expectedFirst, Pdf::html($html, clone $first)->output());
        self::assertSame($worker, app(NativeWorker::class));

        self::assertSame($expectedSecond, Pdf::html($html, clone $second)->output());
        self::assertSame($worker, app(NativeWorker::class));
        self::assertNotSame($expectedFirst, $expectedSecond);
    }

    public function test_registered_fonts_reuse_the_scoped_worker_and_restart_when_the_file_changes(): void
    {
        $font = match (PHP_OS_FAMILY) {
            'Darwin' => '/System/Library/Fonts/Supplemental/Arial.ttf',
            'Windows' => 'C:/Windows/Fonts/arial.ttf',
            default => '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf',
        };
        if (! is_file($font)) {
            self::markTestSkipped('No system TrueType test font available.');
        }

        $copy = sys_get_temp_dir().'/bloodpdf-worker-scope-font-'.bin2hex(random_bytes(4)).'.ttf';
        copy($font, $copy);
        try {
            $html = '<!doctype html><style>body{font-family:ScopedFont;margin:0}</style><p>Font reuse</p>';
            $options = new RenderOptions;
            $options->fonts = [['family' => 'ScopedFont', 'path' => $copy]];
            $expected = (new NativeRenderer)->render($html, clone $options);

            self::assertSame($expected, Pdf::html($html, clone $options)->output());
            self::assertTrue(app()->resolved(NativeWorker::class));
            $worker = app(NativeWorker::class);
            self::assertSame($expected, Pdf::html($html, clone $options)->output());
            self::assertSame($worker, app(NativeWorker::class));

            // A different file at the same path restarts the worker.
            file_put_contents($copy, 'not a font');
            touch($copy, time() + 5);
            $changed = (new NativeRenderer)->render($html, clone $options);
            self::assertSame($changed, Pdf::html($html, clone $options)->output());
            self::assertSame($worker, app(NativeWorker::class));
        } finally {
            @unlink($copy);
        }
    }

    public function test_changes_to_styles_and_content_are_isolated_between_exports(): void
    {
        $fresh = new NativeRenderer;
        foreach (['red', 'blue', 'red'] as $index => $color) {
            $html = "<style>p{color:$color}</style><p>Order $index</p>";
            self::assertSame($fresh->render($html, new RenderOptions), Pdf::html($html)->output());
        }
    }

    public function test_cached_stylesheet_resolves_page_margin_inheritance_per_document(): void
    {
        $fresh = new NativeRenderer;
        $style = '<style>@page { margin: 20mm; @bottom-center { content: "Page" } } body { color: black }</style>';
        $outputs = [];
        foreach (['red', 'blue', 'red'] as $color) {
            $html = '<html style="color:'.$color.'"><head>'.$style.'</head><body>Invoice</body></html>';
            $pdf = Pdf::html($html)->output();
            self::assertSame($fresh->render($html, new RenderOptions), $pdf);
            $outputs[] = $pdf;
        }
        self::assertNotSame($outputs[0], $outputs[1]);
        self::assertSame($outputs[0], $outputs[2]);
    }

    public function test_oversized_documents_bypass_the_scoped_worker(): void
    {
        $html = '<!--'.str_repeat('x', NativeWorker::MAX_BYTES).'--><p>Byte boundary</p>';
        $expected = (new NativeRenderer)->render($html, new RenderOptions);

        self::assertSame($expected, Pdf::html($html)->native()->output());
        self::assertFalse(app()->resolved(NativeWorker::class));
    }

    public function test_reuse_can_be_disabled_without_resolving_a_scoped_worker(): void
    {
        $html = '<!doctype html><p>Reuse disabled</p>';
        $expected = (new NativeRenderer)->render($html, new RenderOptions);
        config(['bloodpdf.reuse_worker' => false]);

        self::assertFalse(app()->resolved(NativeWorker::class));
        self::assertSame($expected, Pdf::html($html)->native()->output());
        self::assertFalse(app()->resolved(NativeWorker::class));
    }

    public function test_same_renderer_rechecks_the_runtime_on_each_render_call(): void
    {
        $calls = 0;
        $renderer = new NativeRenderer('bloodpdf', worker: static function () use (&$calls) {
            $calls++;

            return app(NativeWorker::class);
        });
        $html = '<!doctype html><p>Runtime change</p>';
        $expected = $renderer->render($html, new RenderOptions);
        self::assertSame(1, $calls);

        config(['bloodpdf.runtime' => 'php']);
        self::assertSame($expected, $renderer->render($html, new RenderOptions));
        self::assertSame(1, $calls);

        config(['bloodpdf.runtime' => 'auto']);
        self::assertSame($expected, $renderer->render($html, new RenderOptions));
        self::assertSame(2, $calls);
    }

    public function test_forgetting_scoped_instances_gives_the_next_request_a_new_worker(): void
    {
        $html = '<!doctype html><p>New request scope</p>';
        $expected = (new NativeRenderer)->render($html, new RenderOptions);

        self::assertSame($expected, Pdf::html($html)->native()->output());
        $oldWorker = WeakReference::create(app(NativeWorker::class));
        app()->forgetScopedInstances();

        self::assertNull($oldWorker->get());
        $newWorker = app(NativeWorker::class);
        self::assertSame($expected, Pdf::html($html)->native()->output());
        self::assertSame($newWorker, app(NativeWorker::class));
    }
}
