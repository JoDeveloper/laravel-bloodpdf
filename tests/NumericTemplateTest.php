<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use JoDeveloper\LaravelPdf\NativeRuntime;
use JoDeveloper\LaravelPdf\Renderers\Prepared\NumericTemplate;
use JoDeveloper\LaravelPdf\Renderers\Prepared\PreparedPdf;
use JoDeveloper\LaravelPdf\RenderException;
use JoDeveloper\LaravelPdf\RenderOptions;
use PHPUnit\Framework\TestCase;

final class NumericTemplateTest extends TestCase
{
    private function full(string $html): array
    {
        return NativeRuntime::renderPdf($html, new RenderOptions, 'A4', '12mm,12mm,12mm,12mm', [], 60);
    }

    public function test_one_probe_binds_duplicate_numbers_independently_and_only_in_text(): void
    {
        $document = static fn (string $a, string $b): string => '<!doctype html><title>Report '.$a.'</title>'
            .'<style>body { font-family: sans-serif; font-size: 12pt }</style>'
            .'<h1>Report '.$b.'</h1><p class="item12">Reference ('.$a.') \\ '.$b.'</p>'
            .'<p>Period 01/2026</p><p>Balance 1,234.56</p>';
        $first = $document('1234', '1234');
        $plan = NumericTemplate::fromFirst($first, $this->full($first)[0]);
        self::assertNotNull($plan);

        $calls = 0;
        $render = function (string $input) use (&$calls): array {
            $calls++;

            return $this->full($input);
        };
        foreach (['ABCD', '123', '12345', '123-', "123\0", "123\xff"] as $value) {
            self::assertNull($plan->tryRender($document($value, '2234'), $render, 60));
        }
        self::assertSame(0, $calls);
        foreach ([$document('0000', '9999'), $document('9280', '9281'), $first] as $html) {
            self::assertSame($this->full($html)[0], $plan->tryRender($html, $render, 60));
        }
        self::assertSame(1, $calls);
        foreach (['12pt' => '13pt', 'item12' => 'item14', '1,234.56' => '1.234,56'] as $from => $to) {
            self::assertNull($plan->tryRender(str_replace($from, $to, $first), $render, 60));
        }
        $this->expectException(RenderException::class);
        $this->expectExceptionMessage('timed out');
        $plan->tryRender($first, $render, 0);
    }

    public function test_multi_page_table_and_metadata_are_rebuilt_with_no_more_full_renders(): void
    {
        $table = static function (int $seed): string {
            $s = '<title>Stock '.$seed.'</title><h1>Stock '.$seed.'</h1><table>';
            for ($i = 0; $i < 144; $i++) {
                $s .= '<tr><td>Item '.($seed + $i).'</td><td>'.(1000 + ($i % 8) + $seed).'.25</td></tr>';
            }

            return $s.'</table>';
        };
        $first = $table(3000);
        $plan = NumericTemplate::fromFirst($first, $this->full($first)[0]);
        self::assertNotNull($plan);
        $pdf = $plan->tryRender($table(4000), $this->full(...), 60);
        self::assertSame($this->full($table(4000))[0], $pdf);
        self::assertGreaterThan(1, preg_match_all('~/Type\s*/Page\b~', $pdf));
        self::assertSame($this->full($table(5000))[0], $plan->tryRender($table(5000), static fn () => self::fail('Recompiled a verified plan.'), 60));
    }

    public function test_repeated_single_digits_fall_back_when_their_markers_run_out(): void
    {
        $first = '<p>'.str_repeat('0 ', 9).'0</p>';
        $plan = NumericTemplate::fromFirst($first, $this->full($first)[0]);
        self::assertNotNull($plan);
        $next = '<p>9 8 7 6 5 4 3 2 1 0</p>';
        self::assertSame($this->full($next)[0], $plan->tryRender($next, $this->full(...), 60));
        self::assertNull($plan->tryRender('<p>9 8 7 6 5 4 3 2 1 8</p>', $this->full(...), 60));
    }

    public function test_unknown_layout_and_resources_are_rejected_before_calibration(): void
    {
        foreach ([
            '<img src="logo.png"><p>12</p>', '<svg></svg><p>12</p>', '<p>١٢</p>', '<p>1&amp;2</p>',
            '<p>no numbers</p>', '<input value="123">', '<p dir="rtl">12</p>',
            '<style>body{background:url(image)}</style><p>12</p>',
            '<style>p{position:fixed}</style><p>12</p>', '<p>123</div>',
            '<p>'.str_repeat('9', 65).'</p>', str_repeat('<p>12</p>', 4100), str_repeat('x', 131073),
        ] as $html) {
            self::assertNull(NumericTemplate::fromFirst($html, 'unused'));
        }
        self::assertNull(NumericTemplate::fromFirst('<p>123</p>', str_repeat('x', PreparedPdf::MAX_BYTES + 1)));
    }

    public function test_unsupported_or_inconsistent_writer_output_disables_the_plan_only_once(): void
    {
        $first = '<p>Code 123</p>';
        $pdf = $this->full($first)[0];
        foreach ([['unknown', []], [$pdf, ['image-decode']], [$pdf, []], [str_replace('Helvetica', 'CourierXX', $pdf), []]] as $result) {
            $plan = NumericTemplate::fromFirst($first, $pdf);
            self::assertNotNull($plan);
            self::assertNull($plan->tryRender('<p>Code 456</p>', static fn () => $result, 60));
            self::assertNull($plan->tryRender('<p>Code 789</p>', static fn () => self::fail('Retried an unsupported plan.'), 60));
        }
    }

    public function test_oversized_page_streams_are_layout_misses(): void
    {
        foreach ([64001, 160000] as $size) {
            $stream = gzcompress(str_repeat('x', $size));
            $pdf = "%PDF-1.7\n1 0 obj\n<< /Filter /FlateDecode /Length ".strlen($stream)." >>\nstream\n"
                .$stream."\nendstream\nendobj\n";
            $pdf .= "xref\n0 2\n0000000000 65535 f \n0000000009 00000 n \n"
                ."trailer\n<< /Size 2 /Root 1 0 R /Info 3 0 R >>\nstartxref\n".strlen($pdf)."\n%%EOF\n";
            $plan = NumericTemplate::fromFirst('<p>123</p>', $pdf);
            self::assertNotNull($plan);
            self::assertNull($plan->tryRender('<p>456</p>', static fn () => [$pdf, []], 60));
        }
    }

    public function test_renderer_errors_are_never_swallowed_as_layout_misses(): void
    {
        $plan = NumericTemplate::fromFirst('<p>123</p>', 'unused');
        self::assertNotNull($plan);
        $this->expectException(RenderException::class);
        $this->expectExceptionMessage('render limit');
        $plan->tryRender('<p>456</p>', static fn () => throw new RenderException('render limit'), 60);
    }
}
