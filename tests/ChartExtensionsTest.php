<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use InvalidArgumentException;
use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Charts\CalendarDateAdapter;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use JoDeveloper\LaravelPdf\PdfFactory;
use PHPUnit\Framework\Attributes\DataProvider;

final class ChartExtensionsTest extends TestCase
{
    private const GRADIENT = ['type' => 'linear', 'stops' => [
        ['offset' => 0, 'color' => '#ff0000'],
        ['offset' => 1, 'color' => '#0000ff'],
    ]];

    protected function setUp(): void
    {
        parent::setUp();
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }
        config(['bloodpdf.binary' => null]);
    }

    public function test_the_extension_report_remains_vector_and_searchable(): void
    {
        require __DIR__.'/../examples/chart-extensions.php';
        app('view')->addNamespace('samples', __DIR__.'/../examples');
        $pdf = Pdf::view('samples::chart-extensions')->paperSize('1100px 1112px')->margin(0)->tagged()->output();
        self::assertSame(1, preg_match_all('~/Type\s*/Page\b~', $pdf));
        self::assertStringNotContainsString('/Subtype /Image', $pdf);
        self::assertStringNotContainsString('/JavaScript', $pdf);
        $text = $this->extractText($pdf);
        foreach (['Orders shipped', 'Mar 8', 'New York', 'Online', '84%', '76%'] as $label) {
            self::assertStringContainsString($label, $text);
        }
        $pixels = $this->rasterize($pdf, 1100, 1112);
        self::assertSame("\xa0\xe1\xd3", $this->pixel($pixels, 730, 570, 1100));
        self::assertSame("\xfa\xc7\xa9", $this->pixel($pixels, 340, 600, 1100));
        self::assertSame("\x08\x7d\x74", $this->pixel($pixels, 780, 835, 1100));
        // The ring contains a blue radial gradient and a two-color pattern.
        $ring = [];
        for ($x = 727; $x <= 747; $x++) {
            $ring[] = $this->pixel($pixels, $x, 280, 1100);
        }
        self::assertContains("\xcc\xea\xe5", $ring);
        self::assertGreaterThan(3, count(array_unique($ring)));
        self::assertNotSame($this->pixel($pixels, 876, 270, 1100), $this->pixel($pixels, 894, 270, 1100));
    }

    public function test_chart_names_can_only_select_registered_extensions(): void
    {
        config(['bloodpdf.binary' => '/missing']);
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Unknown chart date adapter');
        Pdf::chart([
            'type' => 'line', 'data' => ['datasets' => [['data' => [1, 2]]]],
            'options' => ['scales' => ['x' => ['type' => 'time', 'adapters' => ['date' => ['name' => CalendarDateAdapter::class]]]]],
        ], 320, 160);
    }

    public function test_custom_controllers_can_draw_shapes_or_reuse_builtin_charts(): void
    {
        Pdf::registerChartController('status', static fn (array $config, int $width, int $height) => [
            'drawing' => [
                ['type' => 'rect', 'width' => $width, 'height' => $height, 'x' => 0, 'y' => 0, 'fill' => self::GRADIENT],
                ['type' => 'text', 'x' => 25, 'y' => 50, 'text' => $config['data']['title']],
            ],
        ]);
        Pdf::registerChartController('spark', static fn (array $config) => [
            'type' => 'line', 'data' => ['datasets' => [['data' => $config['data'], 'borderColor' => '#1367ae']]],
        ]);
        $svg = app(PdfFactory::class)->chart(['type' => 'status', 'data' => ['title' => 'A & <B>']], 320, 160)->toHtml();
        self::assertStringContainsString('A &amp; &lt;B&gt;', $svg);
        self::assertStringContainsString('<linearGradient', $svg);
        self::assertStringContainsString('fill="url(#bp-', $svg);
        $pdf = $this->pdf($svg);
        self::assertStringNotContainsString('/Subtype /Image', $pdf);
        $pixels = $this->rasterize($pdf);
        $top = $this->pixel($pixels, 150, 12);
        $bottom = $this->pixel($pixels, 150, 148);
        self::assertGreaterThan(210, ord($top[0]));
        self::assertGreaterThan(210, ord($bottom[2]));
        self::assertStringContainsString('stroke="#1367ae"', Pdf::chart(['type' => 'spark', 'data' => [1, 4, 2]], 320, 160)->toHtml());
    }

    public function test_gradient_and_pattern_references_are_local_and_deduplicated(): void
    {
        $pattern = ['type' => 'pattern', 'color' => '#012345', 'motif' => 'dots'];
        $svg = Pdf::chart([
            'type' => 'bar', 'data' => ['labels' => ['A', 'B', 'C', 'D'], 'datasets' => [[
                'data' => [10, 6, 7, 9], 'backgroundColor' => [self::GRADIENT, $pattern],
            ]]], 'options' => ['plugins' => false],
        ], 320, 160)->toHtml();
        self::assertSame(1, substr_count($svg, '<linearGradient '));
        self::assertSame(1, substr_count($svg, '<pattern '));
        self::assertSame(4, preg_match_all('/fill="url\(#(bp-[a-f0-9]+)\)"/', $svg, $references));
        foreach ($references[1] as $id) {
            self::assertSame(1, substr_count($svg, 'id="'.$id.'"'));
        }
    }

    public function test_named_date_adapter_formats_instants_in_the_selected_timezone(): void
    {
        Pdf::registerChartDateAdapter('west', new CalendarDateAdapter('America/Los_Angeles'));
        $config = [
            'type' => 'line', 'data' => [
                'labels' => ['2026-01-01T01:00:00Z', '2026-01-02T01:00:00Z'], 'datasets' => [['data' => [2, 5]]],
            ],
            'options' => ['scales' => ['x' => ['type' => 'time', 'time' => ['unit' => 'day'], 'ticks' => ['source' => 'data']]]],
        ];
        $utc = Pdf::chart($config, 320, 160)->toHtml();
        $config['options']['scales']['x']['adapters']['date']['name'] = 'west';
        $local = Pdf::chart($config, 320, 160)->toHtml();
        self::assertStringContainsString('>Jan 2<', $utc);
        self::assertStringContainsString('>Dec 31<', $local);
        self::assertStringNotContainsString('>Jan 2<', $local);
    }

    public function test_a_custom_php_adapter_can_change_tick_labels(): void
    {
        Pdf::registerChartDateAdapter('period', new class extends CalendarDateAdapter
        {
            public function format(float $milliseconds, string $unit, array $time): string
            {
                return 'Period '.parent::format($milliseconds, $unit, $time);
            }
        });
        $svg = Pdf::chart([
            'type' => 'line', 'data' => ['labels' => [0, 86400000], 'datasets' => [['data' => [1, 3]]]],
            'options' => ['scales' => ['x' => [
                'type' => 'timeseries', 'time' => ['unit' => 'day'], 'adapters' => ['date' => ['name' => 'period']],
            ]]],
        ], 480, 160)->toHtml();
        self::assertStringContainsString('>Period Jan 1<', $svg);
        self::assertStringContainsString('>Period Jan 2<', $svg);
    }

    public function test_all_patterns_stay_within_the_native_tile_budget_on_large_charts(): void
    {
        $motifs = ['horizontal', 'vertical', 'grid', 'diagonal', 'crosshatch', 'dots', 'checkerboard'];
        $paints = array_map(static fn ($motif) => [
            'type' => 'pattern', 'motif' => $motif, 'size' => 4, 'color' => '#123456',
        ], $motifs);
        $svg = Pdf::chart([
            'type' => 'bar',
            'data' => ['datasets' => [['data' => range(1, 7), 'backgroundColor' => $paints]]],
        ], 1024, 1024)->toHtml();
        self::assertSame(7, substr_count($svg, '<pattern '));
        self::assertSame(7, substr_count($svg, 'patternUnits="userSpaceOnUse" width="16" height="16"'));
    }

    public function test_split_fill_between_uneven_datasets_is_clipped_to_both_paths(): void
    {
        $svg = Pdf::chart([
            'type' => 'line', 'data' => ['datasets' => [
                ['data' => [[0, 8], [10, 2]], 'borderColor' => '#000000', 'pointRadius' => 0,
                    'fill' => ['target' => 1, 'above' => '#16a375', 'below' => '#c04832']],
                ['data' => [[1, 5], [5, 5], [9, 5]], 'order' => 2, 'pointRadius' => 0],
            ]],
            'options' => ['plugins' => false, 'scales' => [
                'x' => ['type' => 'linear', 'min' => 0, 'max' => 10, 'display' => false],
                'y' => ['min' => 0, 'max' => 10, 'display' => false],
            ]],
        ], 320, 160)->toHtml();
        self::assertSame(2, substr_count($svg, '<clipPath '));
        $pixels = $this->rasterize($this->pdf($svg));
        self::assertSame("\x16\xa3\x75", $this->pixel($pixels, 70, 70));
        self::assertSame("\xc0\x48\x32", $this->pixel($pixels, 250, 90));
        foreach ([[25, 70], [295, 90], [70, 90], [250, 70]] as [$x, $y]) {
            self::assertSame("\xff\xff\xff", $this->pixel($pixels, $x, $y), "$x, $y");
        }
    }

    public function test_shape_fill_closes_the_line_path(): void
    {
        $svg = Pdf::chart([
            'type' => 'line',
            'data' => ['datasets' => [['data' => [4, 8, 5], 'backgroundColor' => '#456789', 'fill' => 'shape']]],
        ], 320, 160)->toHtml();
        self::assertMatchesRegularExpression('/<path d="M[^L"]+ L[^L"]+ L[^L"]+ Z" fill="#456789"/', $svg);
    }

    public function test_split_fills_use_value_direction_on_both_axes_even_when_reversed(): void
    {
        foreach (['x', 'y'] as $index) {
            foreach ([false, true] as $reverse) {
                $axis = $index === 'x' ? 'y' : 'x';
                $svg = Pdf::chart([
                    'type' => 'line', 'data' => ['labels' => ['a', 'b'], 'datasets' => [[
                        'data' => [8, 2], 'pointRadius' => 0, 'backgroundColor' => '#c04832',
                        'fill' => ['target' => ['value' => 5], 'above' => '#16a375'],
                    ]]],
                    'options' => ['plugins' => false, 'indexAxis' => $index, 'scales' => [
                        $index => ['display' => false], $axis => ['display' => false, 'min' => 0, 'max' => 10, 'reverse' => $reverse],
                    ]],
                ], 320, 160)->toHtml();
                $rgb = $this->rasterize($this->pdf($svg));
                $high = $index === 'x' ? [70, $reverse ? 90 : 70] : [$reverse ? 140 : 180, 40];
                $low = $index === 'x' ? [250, $reverse ? 70 : 90] : [$reverse ? 180 : 140, 120];
                self::assertSame("\x16\xa3\x75", $this->pixel($rgb, ...$high), "Above $index reverse=$reverse");
                self::assertSame("\xc0\x48\x32", $this->pixel($rgb, ...$low), "Below $index reverse=$reverse");
            }
        }
    }

    public function test_hidden_fill_targets_propagate_unless_disabled(): void
    {
        $config = [
            'type' => 'line', 'data' => ['datasets' => [
                ['data' => [1, 3, 2]],
                ['data' => [2, 3, 1], 'hidden' => true, 'fill' => '-1'],
                ['data' => [5, 3, 4], 'fill' => '-1'],
            ]],
        ];
        self::assertStringContainsString('<clipPath', Pdf::chart($config, 320, 160)->toHtml());
        $config['options']['plugins']['filler']['propagate'] = false;
        self::assertStringNotContainsString('<clipPath', Pdf::chart($config, 320, 160)->toHtml());
    }

    #[DataProvider('invalidPaints')]
    public function test_bad_paints_are_rejected_before_rendering(array $paint): void
    {
        config(['bloodpdf.binary' => '/missing']);
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('backgroundColor');
        Pdf::chart(['type' => 'bar', 'data' => ['datasets' => [['data' => [1], 'backgroundColor' => $paint]]]], 120, 80);
    }

    public static function invalidPaints(): array
    {
        return [
            'external' => [['type' => 'pattern', 'motif' => 'grid', 'color' => 'url(https://example.org)']],
            'image' => [['type' => 'pattern', 'motif' => 'image', 'color' => 'red']],
            'untrusted ID' => [['id' => 'foreign'] + self::GRADIENT],
            'unordered stops' => [['type' => 'linear', 'stops' => array_reverse(self::GRADIENT['stops'])]],
            'no color' => [['type' => 'linear', 'stops' => [['offset' => 0], ['offset' => 1]]]],
            'negative radius' => [['type' => 'radial', 'r' => -1, 'stops' => self::GRADIENT['stops']]],
        ];
    }

    public function test_results_of_registered_controllers_are_validated(): void
    {
        config(['bloodpdf.binary' => '/missing']);
        Pdf::registerChartController('invalid', static fn () => ['drawing' => [['type' => 'script', 'text' => 'blocked']]]);
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('drawing[0].type');
        Pdf::chart(['type' => 'invalid'], 320, 160);
    }

    private function pdf(string $svg): string
    {
        return Pdf::html('<html><body style="margin:0">'.$svg.'</body></html>')->paperSize('320px 160px')->margin(0)->output();
    }
}
