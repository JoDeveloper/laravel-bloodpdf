<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use JoDeveloper\LaravelPdf\Renderers\NativeRenderer;
use JoDeveloper\LaravelPdf\RenderOptions;

/** End-to-end coverage for the paged-media features added by BloodPDF 1.7.0. */
final class NativePagedMediaTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }
        config(['bloodpdf.binary' => null]);
    }

    private function render(string $html, bool $tagged = false): string
    {
        $options = new RenderOptions;
        $options->tagged = $tagged;

        return (new NativeRenderer)->render($html, $options);
    }

    public function test_blade_report_combines_native_charts_footnotes_and_live_page_references(): void
    {
        app('view')->addNamespace('samples', __DIR__.'/../examples');
        $pdf = Pdf::view('samples::paged-media')->tagged()->output();
        $pages = $this->pageTexts($pdf);
        self::assertCount(2, $pages);
        self::assertStringContainsString('Page 2', $pages[0]);
        self::assertStringContainsString('including pass holders', $pages[0]);
        self::assertStringContainsString('2160', $pages[0]);
        self::assertStringContainsString('Goal 90%', $pages[1]);
        self::assertStringContainsString('on page 1', $pages[1]);
        self::assertStringContainsString('SERVICE QUALITY', $pages[1]);
        self::assertStringNotContainsString('/Subtype /Image', $pdf);
        self::assertStringNotContainsString('/JavaScript', $pdf);
    }

    public function test_pdf_links_keep_web_and_relative_targets_and_drop_local_file_uris(): void
    {
        $pdf = $this->render('<a href="https://example.org/report">Report</a>'
            .'<a href="docs/appendix.pdf">Appendix</a><a href="file:///private.txt">Private</a>');
        self::assertStringContainsString('/URI (https://example.org/report)', $pdf);
        self::assertStringContainsString('/URI (docs/appendix.pdf)', $pdf);
        self::assertStringNotContainsString('private.txt', $pdf);
        self::assertStringContainsString('Private', $this->extractText($pdf));
    }

    public function test_running_elements_and_named_strings_are_available_in_page_margin_boxes(): void
    {
        $pdf = $this->render(<<<'HTML'
            <!doctype html>
            <style>
              @page {
                size: A4;
                margin: 60pt 40pt;
                @top-center { content: element(header); }
                @bottom-left { content: "Section / " string(chapter); }
                @bottom-right { content: element(footer, first-except); }
              }
              .header { position: running(header); font-size: 9pt; }
              .footer { position: running(footer); font-size: 8pt; }
              h1 { string-set: chapter content(text); }
            </style>
            <div class="header">Chapter One Header</div>
            <div class="footer">Running Footer</div>
            <h1>Chapter One</h1><p>Page one body.</p>
            <div style="break-before: page"><p>Page two body.</p></div>
            <div style="break-before: page"><div class="header">Chapter Two Header</div><h1>Chapter Two</h1><p>Page three body.</p></div>
            HTML);

        $pages = $this->pageTexts($pdf);
        self::assertCount(3, $pages);
        self::assertStringContainsString('Chapter One Header', $pages[0]);
        self::assertStringNotContainsString('Running Footer', $pages[0]);
        self::assertStringContainsString('Running Footer', $pages[1]);
        self::assertStringContainsString('Section / Chapter One', $pages[1]);
        self::assertStringContainsString('Section / Chapter Two', $pages[2]);
        self::assertStringContainsString('Chapter Two Header', $pages[2]);
        self::assertStringContainsString('Page three body.', $pages[2]);
    }

    public function test_footnotes_render_in_the_page_area_and_receive_pdf_ua_note_tags(): void
    {
        $pdf = $this->render(<<<'HTML'
            <!doctype html>
            <style>
              @page { size: A4; margin: 50pt; @footnote { border-top: .5pt solid #888; padding-top: 4pt; margin-top: 8pt; } }
              .fn { float: footnote; font-size: 8pt; }
              ::footnote-call { content: counter(footnote); vertical-align: super; }
              ::footnote-marker { content: counter(footnote) ". "; }
            </style>
            <p>First claim<span class="fn">First footnote text.</span> on page one.</p>
            <div style="break-before: page"><p>Second claim<span class="fn">Second footnote text.</span> on page two.</p></div>
            HTML, true);

        $pages = $this->pageTexts($pdf);
        self::assertCount(2, $pages);
        self::assertStringContainsString('First footnote text.', $pages[0]);
        self::assertStringContainsString('Second footnote text.', $pages[1]);
        // Tagged structure elements are stored in compressed PDF object streams.
        preg_match_all('~/Type /ObjStm [^>]*?/Length (\d+) >>\s*stream\r?\n~', $pdf, $matches, PREG_OFFSET_CAPTURE);
        $notes = substr_count($pdf, '/S /Note');
        foreach ($matches[0] as $i => [$header, $offset]) {
            $objects = gzuncompress(substr($pdf, $offset + strlen($header), (int) $matches[1][$i][0]));
            self::assertIsString($objects);
            $notes += substr_count($objects, '/S /Note');
        }
        self::assertSame(2, $notes);
    }

    public function test_cross_references_target_text_page_numbers_and_leaders_resolve_after_pagination(): void
    {
        $pdf = $this->render(<<<'HTML'
            <!doctype html>
            <style>
              @page { size: A4; margin: 50pt; }
              body { counter-reset: section; }
              h2 { counter-increment: section; }
              .toc a { display: block; text-decoration: none; color: #000; }
              .toc a::before { content: target-counter(attr(href), section) ". " target-text(attr(href)); }
              .toc a::after { content: leader(dotted) " p." target-counter(attr(href), page); }
              .ref::after { content: " (see " target-text("#ch2") " on page " target-counter("#ch2", page, lower-roman) ")"; }
            </style>
            <body>
            <div class="toc"><a href="#ch1"></a><a href="#ch2"></a></div>
            <p class="ref">Intro</p>
            <div style="break-before: page"><h2 id="ch1">Architecture</h2><p>Details of chapter one.</p></div>
            <div style="break-before: page"><h2 id="ch2">Benchmarks</h2><p>Details of chapter two.</p></div>
            </body>
            HTML);

        $pages = $this->pageTexts($pdf);
        self::assertCount(3, $pages);
        $text = $pages[0];
        self::assertStringContainsString('1. Architecture', $text);
        self::assertStringContainsString('2. Benchmarks', $text);
        self::assertStringContainsString('see Benchmarks on page iii', $text);
        self::assertMatchesRegularExpression('/(?:\.\s*){6}/', $text);
        self::assertMatchesRegularExpression('/p\.2/', $text);
        self::assertMatchesRegularExpression('/p\.3/', $text);
    }

    public function test_css_bookmarks_and_page_nth_selectors_survive_native_pdf_generation(): void
    {
        $pdf = $this->render(<<<'HTML'
            <!doctype html>
            <style>
              @page { size: A4; margin: 40pt; @top-center { content: "Default"; } }
              @page :nth(2) { @top-center { content: "Second Page Only"; } }
              @page :nth(2n+1) { @bottom-center { content: "Odd Page"; } }
              .part { bookmark-level: 1; bookmark-label: "Part: " content(); bookmark-state: closed; }
              .sub { bookmark-level: 2; bookmark-label: attr(data-title); }
              h1.skip { bookmark-level: none; }
            </style>
            <div class="part">Alpha</div>
            <div class="sub" data-title="Custom Sub Label">Inner</div>
            <h1 class="skip">Should Not Bookmark</h1>
            <div style="break-before: page"><p>Page 2</p></div>
            <div style="break-before: page"><p>Page 3</p></div>
            HTML);

        $pages = $this->pageTexts($pdf);
        self::assertCount(3, $pages);
        self::assertStringContainsString('/Type /Outlines', $pdf);
        self::assertStringContainsString('(Part: Alpha)', $pdf);
        self::assertStringContainsString('(Custom Sub Label)', $pdf);
        self::assertStringContainsString('/Count -1', $pdf);
        self::assertStringNotContainsString('/Title (Should Not Bookmark)', $pdf);
        self::assertStringContainsString('Second Page Only', $pages[1]);
        self::assertStringContainsString('Odd Page', $pages[0]);
        self::assertStringContainsString('Odd Page', $pages[2]);
    }

    public function test_inline_footnote_in_a_late_table_row_survives_single_and_mixed_batch_rendering(): void
    {
        $rows = '';
        for ($i = 0; $i < 199; $i++) {
            $rows .= '<tr><td>Row '.$i.'<!--'.str_repeat(' ', 340).'--></td></tr>';
        }
        $rows .= '<tr><td>Last<span style="float:footnote">INLINE_FN_ROW199</span></td></tr>';
        $html = '<!doctype html><table><tbody>'.$rows.'</tbody></table>';
        $renderer = new NativeRenderer;

        $single = $renderer->render($html, new RenderOptions);
        self::assertGreaterThanOrEqual(2, count($this->pageTexts($single)));
        self::assertStringContainsString('INLINE_FN_ROW199', $this->extractText($single));

        $batch = iterator_to_array($renderer->renderBatch(['Before', $html, 'After'], new RenderOptions));
        self::assertCount(3, $batch);
        self::assertStringContainsString('Before', $this->extractText($batch[0]));
        self::assertSame($single, $batch[1]);
        self::assertStringContainsString('After', $this->extractText($batch[2]));
    }
}
