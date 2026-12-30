<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use InvalidArgumentException;
use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Facades\Pdf;

/** Exercise the PHP-only static equivalents of Chart.js plugins and labels. */
final class ChartPluginsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }
        config(['bloodpdf.binary' => null]);
    }

    public function test_php_hooks_run_in_chartjs_phase_order_and_receive_merged_defaults(): void
    {
        $phases = [];
        $optionsSeen = null;
        $command = static fn (string $text): array => [[
            'type' => 'text', 'x' => 12, 'y' => 18, 'text' => $text, 'fill' => '#111111', 'fontSize' => 8,
        ]];
        Pdf::registerChartPlugin('phase_probe', [
            'beforeUpdate' => static function (array $chart, array $options, int $width, int $height) use (&$phases, &$optionsSeen): array {
                $phases[] = 'beforeUpdate';
                $optionsSeen = [$options, $width, $height];
                $chart['data']['labels'][0] = 'updated';

                return $chart;
            },
            'beforeDraw' => static function () use (&$phases, $command): array {
                $phases[] = 'beforeDraw';

                return $command('plugin-before-draw');
            },
            'beforeDatasetsDraw' => static function () use (&$phases, $command): array {
                $phases[] = 'beforeDatasetsDraw';

                return $command('plugin-before-datasets');
            },
            'afterDatasetsDraw' => static function () use (&$phases, $command): array {
                $phases[] = 'afterDatasetsDraw';

                return $command('plugin-after-datasets');
            },
            'afterDraw' => static function () use (&$phases, $command): array {
                $phases[] = 'afterDraw';

                return $command('plugin-after-draw');
            },
        ], ['enabled' => true, 'accent' => '#123456']);

        $svg = Pdf::chart([
            'type' => 'line',
            'data' => ['labels' => ['first', 'second'], 'datasets' => [['data' => [1, 2]]]],
            'options' => ['plugins' => ['phase_probe' => ['label' => 'merged'], 'legend' => false]],
        ], 320, 160)->toHtml();

        self::assertSame([
            'beforeUpdate', 'beforeDraw', 'beforeDatasetsDraw', 'afterDatasetsDraw', 'afterDraw',
        ], $phases);
        self::assertSame([['enabled' => true, 'accent' => '#123456', 'label' => 'merged'], 320, 160], $optionsSeen);
        self::assertStringContainsString('>updated<', $svg);

        $positions = array_map(static fn (string $marker): int => strpos($svg, $marker), [
            'plugin-before-draw', 'plugin-before-datasets', 'plugin-after-datasets', 'plugin-after-draw',
        ]);
        self::assertSame($positions, array_values(array_filter($positions, static fn ($position): bool => $position !== false)));
        self::assertTrue($positions[0] < $positions[1] && $positions[1] < $positions[2] && $positions[2] < $positions[3]);
    }

    public function test_a_plugin_can_be_disabled_per_chart_or_as_a_plugin_group(): void
    {
        $calls = 0;
        Pdf::registerChartPlugin('toggle_probe', [
            'beforeDraw' => static function () use (&$calls): array {
                $calls++;

                return [['type' => 'text', 'x' => 10, 'y' => 10, 'text' => 'should-not-draw', 'fill' => '#000000']];
            },
        ]);
        $base = [
            'type' => 'bar',
            'data' => ['labels' => ['A', 'B'], 'datasets' => [['data' => [1, 2]]]],
            'options' => ['plugins' => ['legend' => false]],
        ];

        $disabled = $base;
        $disabled['options']['plugins']['toggle_probe'] = false;
        self::assertStringNotContainsString('should-not-draw', Pdf::chart($disabled, 320, 160)->toHtml());
        self::assertSame(0, $calls);

        $groupDisabled = $base;
        $groupDisabled['options']['plugins'] = false;
        self::assertStringNotContainsString('should-not-draw', Pdf::chart($groupDisabled, 320, 160)->toHtml());
        self::assertSame(0, $calls);
    }

    public function test_malformed_plugin_hooks_and_commands_are_rejected(): void
    {
        Pdf::registerChartPlugin('bad_update', [
            'beforeUpdate' => static fn (): null => null,
        ]);
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Plugin 'bad_update' must return a chart array");
        Pdf::chart($this->basicChart(['bad_update' => []]), 320, 160);
    }

    public function test_invalid_plugin_drawing_is_rejected_at_the_hook_path(): void
    {
        Pdf::registerChartPlugin('bad_command', [
            'beforeDraw' => static fn (): array => [['type' => 'script', 'text' => 'blocked']],
        ]);
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('beforeDraw[0].type');
        Pdf::chart($this->basicChart(['bad_command' => []]), 320, 160);
    }

    public function test_all_eight_chartjs_families_keep_php_data_labels(): void
    {
        $labels = ['Alpha', 'Beta'];
        $plugin = [
            'legend' => false,
            'datalabels' => ['display' => true, 'formatter' => '{label}:{value}', 'font' => ['size' => 9], 'color' => '#18212b'],
        ];
        $configs = [
            'bar' => ['type' => 'bar', 'data' => ['labels' => $labels, 'datasets' => [['data' => [1, 2]]]]],
            'line' => ['type' => 'line', 'data' => ['labels' => $labels, 'datasets' => [['data' => [1, 2]]]]],
            'scatter' => ['type' => 'scatter', 'data' => ['labels' => $labels, 'datasets' => [['data' => [['x' => 1, 'y' => 1], ['x' => 2, 'y' => 2]]]]], 'options' => ['scales' => ['x' => ['type' => 'linear'], 'y' => ['type' => 'linear']]]],
            'bubble' => ['type' => 'bubble', 'data' => ['labels' => $labels, 'datasets' => [['data' => [['x' => 1, 'y' => 1, 'r' => 4], ['x' => 2, 'y' => 2, 'r' => 4]]]]], 'options' => ['scales' => ['x' => ['type' => 'linear'], 'y' => ['type' => 'linear']]]],
            'radar' => ['type' => 'radar', 'data' => ['labels' => $labels, 'datasets' => [['data' => [1, 2]]]]],
            'polarArea' => ['type' => 'polarArea', 'data' => ['labels' => $labels, 'datasets' => [['data' => [1, 2]]]]],
            'pie' => ['type' => 'pie', 'data' => ['labels' => $labels, 'datasets' => [['data' => [1, 2]]]]],
            'doughnut' => ['type' => 'doughnut', 'data' => ['labels' => $labels, 'datasets' => [['data' => [1, 2]]]]],
        ];

        foreach ($configs as $type => $config) {
            $config['options']['plugins'] = $plugin;
            $svg = Pdf::chart($config, 320, 160)->toHtml();
            self::assertStringContainsString('Alpha:1', $svg, $type.' labels are missing from SVG output');
            self::assertStringContainsString('Beta:2', $svg, $type.' labels are missing from SVG output');
        }
    }

    public function test_annotation_plugin_renders_line_box_point_and_label_layers(): void
    {
        $svg = Pdf::chart([
            'type' => 'line',
            'data' => ['datasets' => [['data' => [['x' => 0, 'y' => 1], ['x' => 10, 'y' => 9]]]]],
            'options' => [
                'scales' => [
                    'x' => ['type' => 'linear', 'min' => 0, 'max' => 10],
                    'y' => ['type' => 'linear', 'min' => 0, 'max' => 10],
                ],
                'plugins' => [
                    'legend' => false,
                    'annotation' => ['annotations' => [
                        ['type' => 'line', 'xMin' => 2, 'xMax' => 8, 'yMin' => 5, 'yMax' => 5, 'borderColor' => '#c0392b', 'borderWidth' => 2],
                        ['type' => 'box', 'xMin' => 3, 'xMax' => 6, 'yMin' => 2, 'yMax' => 4, 'backgroundColor' => '#cceeff'],
                        ['type' => 'point', 'xValue' => 7, 'yValue' => 7, 'radius' => 5, 'backgroundColor' => '#145a9e'],
                        ['type' => 'label', 'xValue' => 5, 'yValue' => 8, 'content' => 'Target', 'backgroundColor' => '#111111'],
                    ]],
                ],
            ],
        ], 320, 160)->toHtml();

        self::assertStringContainsString('stroke="#c0392b"', $svg);
        self::assertStringContainsString('fill="#cceeff"', $svg);
        self::assertStringContainsString('fill="#145a9e"', $svg);
        self::assertStringContainsString('>Target<', $svg);
    }

    public function test_custom_plugins_are_ordered_and_cannot_replace_built_ins(): void
    {
        foreach (['first', 'second'] as $id) {
            Pdf::registerChartPlugin($id, [
                'afterDraw' => static fn () => [['type' => 'text', 'x' => 12, 'y' => 22, 'text' => "$id <tag>"]],
            ]);
        }
        $svg = Pdf::chart($this->basicChart([]), 320, 160)->toHtml();
        self::assertMatchesRegularExpression('~first &lt;tag&gt;.*second &lt;tag&gt;~s', $svg);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Chart plugin 'annotation' already exists.");
        Pdf::registerChartPlugin('annotation', ['afterDraw' => static fn () => []]);
    }

    public function test_dataset_label_overrides_keep_the_original_values_and_skip_nulls(): void
    {
        $svg = Pdf::chart([
            'type' => 'line',
            'data' => ['datasets' => [
                ['label' => 'First', 'data' => [3, 5, 8], 'datalabels' => false],
                ['label' => 'Second', 'data' => [2, null, 6], 'datalabels' => ['formatter' => '{dataset} {value} ({percent}%)']],
            ]],
            'options' => ['scales' => ['y' => ['stacked' => true]], 'plugins' => [
                'legend' => false, 'datalabels' => ['formatter' => 'default {value}'],
            ]],
        ], 320, 160)->toHtml();
        self::assertStringNotContainsString('default ', $svg);
        self::assertSame(2, substr_count($svg, 'Second '));
        self::assertStringContainsString('Second 2 (25%)', $svg);
        self::assertStringContainsString('Second 6 (75%)', $svg);
    }

    /** @param array<string,mixed> $plugins */
    private function basicChart(array $plugins): array
    {
        return [
            'type' => 'line',
            'data' => ['labels' => ['A', 'B'], 'datasets' => [['data' => [1, 2]]]],
            'options' => ['plugins' => $plugins + ['legend' => false]],
        ];
    }
}
