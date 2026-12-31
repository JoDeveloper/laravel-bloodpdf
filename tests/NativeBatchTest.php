<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use InvalidArgumentException;
use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use JoDeveloper\LaravelPdf\NativeRuntime;
use JoDeveloper\LaravelPdf\Renderers\NativeBatchOutput;
use JoDeveloper\LaravelPdf\Renderers\NativeRenderer;
use JoDeveloper\LaravelPdf\RenderException;
use JoDeveloper\LaravelPdf\RenderOptions;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Process\Process;

final class NativeBatchTest extends TestCase
{
    public function test_custom_paper_string_applies_to_each_document_in_a_batch(): void
    {
        $this->useBundledWorker();
        $options = new RenderOptions;
        $options->paperSize = RenderOptions::parsePaperSize('10cm 50mm');
        $options->preferCssPageSize = false;
        $options->tagged = true;
        $options->scale = 0.8;
        $pdfs = iterator_to_array(Pdf::nativeBatch(['One', '<style>@page{size:A4}</style>Two'], $options));

        self::assertCount(2, $pdfs);
        foreach ($pdfs as $pdf) {
            self::assertStringContainsString('/MediaBox [0 0 283.92 142.08]', $pdf);
            self::assertStringContainsString('/StructTreeRoot', $pdf);
        }
        $options->precisePaperSize = true;
        foreach (Pdf::nativeBatch(['One', '<style>@page{size:A4}</style>Two'], $options) as $pdf) {
            self::assertStringContainsString('/MediaBox [0 0 283.465 141.732]', $pdf);
        }
    }

    public function test_it_renders_independent_blade_and_html_documents_with_shared_options(): void
    {
        $this->useBundledWorker();
        $documents = [
            'before' => view('invoice', ['number' => '№ 42'])->render(),
            12 => '<style>h1{color:oklch(58% .19 35)}</style><h1>Different</h1>',
            'empty' => '',
            78 => '<!--'.str_repeat('x', 70000).'--><p>Across multiple input reads</p>',
            'after' => view('invoice', ['number' => '№ 42'])->render(),
        ];
        $options = new RenderOptions;
        $options->paperSize = ['width' => 320, 'height' => 640, 'unit' => 'px'];
        $options->landscape = true;
        $batch = Pdf::nativeBatch($documents, $options);
        $options->landscape = false;
        $result = iterator_to_array($batch);

        self::assertSame(array_keys($documents), array_keys($result));
        foreach ($documents as $key => $html) {
            self::assertSame(Pdf::html($html)->native()->paperSize(320, 640, 'px')->landscape()->output(), $result[$key]);
            self::assertStringContainsString('/MediaBox [0 0 480 240]', $result[$key]);
        }
        self::assertSame($result['before'], $result['after']);
        self::assertNotSame($result['before'], $result[12]);
    }

    public function test_matching_stylesheets_keep_document_styles_and_page_sizes_independent(): void
    {
        $this->useBundledWorker();
        $css = '<style>@page{size:400px 300px}p{color:var(--ink)}</style>';
        $red = '<p style="--ink:#dc2626">Invoice</p>';
        $blue = '<p style="--ink:#2563eb">Invoice</p>';
        $documents = [
            $css.$red,
            $css.$blue,
            str_replace('400px', '600px', $css).$blue,
            $css.$red,
        ];

        $pdfs = iterator_to_array(Pdf::nativeBatch($documents));
        foreach ($documents as $index => $html) {
            self::assertSame(Pdf::html($html)->native()->output(), $pdfs[$index]);
        }
        self::assertNotSame($pdfs[0], $pdfs[1]);
        self::assertNotSame($pdfs[1], $pdfs[2]);
        self::assertSame($pdfs[0], $pdfs[3]);
    }

    public function test_batches_are_lazy_and_preserve_repeated_keys_across_groups(): void
    {
        $this->useBundledWorker();
        $read = 0;
        $input = (function () use (&$read) {
            for ($id = 0; $id < 35; $id++) {
                $read++;
                yield $id % 3 => "<p>Invoice $id</p>";
            }
        })();
        $batch = Pdf::nativeBatch($input);
        self::assertSame(0, $read);
        $pdfs = [];
        foreach ($batch as $key => $pdf) {
            if ($pdfs === []) {
                self::assertSame(NativeRuntime::canExecute(BundledBinaries::bloodpdf()) ? 32 : 1, $read);
            }
            self::assertSame(count($pdfs) % 3, $key);
            $pdfs[] = $pdf;
        }
        self::assertCount(35, array_unique($pdfs));
    }

    public function test_configured_fonts_have_independent_subsets_and_css_fonts_do_not_leak(): void
    {
        $this->useBundledWorker();
        $path = match (PHP_OS_FAMILY) {
            'Darwin' => '/System/Library/Fonts/Supplemental/Arial.ttf',
            'Windows' => 'C:/Windows/Fonts/arial.ttf',
            default => '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf',
        };
        if (! is_file($path)) {
            self::markTestSkipped('No system TrueType test font available.');
        }

        $options = new RenderOptions;
        $options->fonts = [['family' => 'Local', 'path' => $path]];
        $fonts = base64_encode(file_get_contents($path));
        $documents = [
            '<p style="font-family:Local">Invoice ABC</p>',
            '<p style="font-family:Local">Zélé 123 الفاتورة</p>',
            "<style>@font-face{font-family:Once;src:url(data:font/ttf;base64,$fonts)}</style><p style='font-family:Once'>Text</p>",
            "<p style='font-family:Once'>Text</p>",
            '<p style="font-family:Local">Invoice ABC</p>',
        ];
        $result = iterator_to_array(Pdf::nativeBatch($documents, $options));
        self::assertStringContainsString('/FontFile2', $result[0]);
        foreach ($documents as $key => $html) {
            self::assertSame(Pdf::html($html)->native()->font('Local', $path)->output(), $result[$key]);
        }
    }

    public function test_a_large_document_between_batches_uses_the_single_document_path(): void
    {
        $this->useBundledWorker();
        $html = '<!--'.str_repeat(' ', 2097152).'--><h1>Large</h1>';
        $documents = ['A', 'B', $html, 'C'];
        $batch = iterator_to_array(Pdf::nativeBatch($documents));
        self::assertSame(array_map(fn ($doc) => Pdf::html($doc)->native()->output(), $documents), $batch);
    }

    public function test_an_empty_input_needs_no_worker_and_custom_binary_errors_propagate(): void
    {
        config(['bloodpdf.runtime' => 'auto']);
        if (! NativeRuntime::allowsProcesses()) {
            self::markTestSkipped('Custom worker errors require process support.');
        }
        $renderer = new NativeRenderer('/missing/renderer');
        self::assertSame([], iterator_to_array($renderer->renderBatch([], new RenderOptions)));
        $this->expectException(RenderException::class);
        iterator_to_array($renderer->renderBatch(['a', 'b'], new RenderOptions));
    }

    public function test_invalid_documents_and_scales_are_rejected(): void
    {
        try {
            iterator_to_array(Pdf::nativeBatch(['<p>Invoice</p>', null]));
            self::fail('Expected a non-string input to fail.');
        } catch (InvalidArgumentException $error) {
            self::assertStringContainsString('HTML string', $error->getMessage());
        }
        $options = new RenderOptions;
        $options->scale = NAN;
        $this->expectException(InvalidArgumentException::class);
        iterator_to_array(Pdf::nativeBatch(['a', 'b'], $options));
    }

    public function test_a_worker_failure_never_silently_skips_a_document(): void
    {
        $this->useBundledWorker();
        $options = new RenderOptions;
        $options->fonts = [['family' => 'Missing', 'path' => '/missing/font.ttf']];
        $this->expectException(RenderException::class);
        $this->expectExceptionMessage(NativeRuntime::canExecute(BundledBinaries::bloodpdf())
            ? 'failed to read font' : 'could not read the local font');
        iterator_to_array(Pdf::nativeBatch(['first', 'second'], $options));
    }

    public function test_split_headers_and_binary_output_survive_the_temporary_file_threshold(): void
    {
        $output = new NativeBatchOutput;
        $data = str_repeat("a\x00\xff", 400000);
        $bytes = pack('N', strlen($data)).$data.pack('N', 4).'next';
        $output(Process::ERR, "diagnostic\n");
        foreach (str_split($bytes, 8191) as $chunk) {
            $output(Process::OUT, substr($chunk, 0, 1));
            $output(Process::OUT, substr($chunk, 1));
        }
        self::assertSame('diagnostic', $output->error());
        self::assertSame([$data, 'next'], iterator_to_array($output->frames(2)));
    }

    #[DataProvider('invalidFrames')]
    public function test_malformed_output_fails(string $bytes): void
    {
        $output = new NativeBatchOutput;
        $output(Process::OUT, $bytes);
        $this->expectException(RenderException::class);
        iterator_to_array($output->frames(1));
    }

    public static function invalidFrames(): iterable
    {
        yield 'short header' => ["\x00\x00"];
        yield 'zero length' => [pack('N', 0)];
        yield 'truncated' => [pack('N', 4).'a'];
        yield 'excessive length' => [pack('N', 0xFFFFFFFF)];
        yield 'trailing data' => [pack('N', 1).'ab'];
    }

    private function useBundledWorker(): void
    {
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No packaged build for this platform.');
        }
        config(['bloodpdf.binary' => null]);
    }
}
