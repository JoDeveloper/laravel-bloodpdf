<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Charts;

/** Preserve original values before the worker receives stacked or scaled coordinates. */
final class ChartDataLabels
{
    public const STYLE = [
        'anchor' => ['start', 'center', 'end'],
        'align' => ['start', 'end', 'top', 'bottom', 'left', 'right', 'center'],
        'offset' => 'length',
    ];

    public const OPTIONS = self::STYLE + ChartJsScales::TEXT + [
        'display' => 'bool', 'rotation' => 'number', 'formatter' => 'text',
    ];

    public static function apply(array &$entry, array $dataset, array $options, array $labels, string $index): void
    {
        $defaults = $options['plugins']['datalabels'] ?? null;
        $local = $dataset['datalabels'] ?? null;
        if ($defaults === false || $local === false || ($defaults === null && $local === null)) {
            return;
        }
        $style = array_replace_recursive($defaults ?? [], $local ?? []);
        if (! ($style['display'] ?? true)) {
            return;
        }
        $entry['dataLabels'] = ChartJsScales::text($style) + array_intersect_key($style, self::STYLE) + [
            'show' => true, 'rotate' => -($style['rotation'] ?? 0), 'color' => '#334155',
        ];
        $values = [];
        foreach ($dataset['data'] as $j => $point) {
            if (is_array($point)) {
                if (array_is_list($point)) {
                    $range = $entry['type'] === 'bar' && isset($entry['data'][$j]['base']);
                    $point = $point[$index === 'x' || $range ? 1 : 0];
                } else {
                    $labels[$j] ??= $point[$index];
                    $point = $point[$index === 'x' ? 'y' : 'x'];
                }
            }
            $values[] = $point === null || $point === '-' ? null : (string) $point;
        }
        $total = array_sum(array_map(static fn ($v) => abs((float) $v), $values));
        $entry['dataLabelText'] = [];
        foreach ($values as $j => $value) {
            $text = $value === null ? '' : strtr($style['formatter'] ?? '{value}', [
                '{value}' => $value, '{label}' => (string) ($labels[$j] ?? $j + 1),
                '{dataset}' => $entry['name'], '{percent}' => $total > 0 ? (string) round(abs((float) $value) / $total * 100, 1) : '0',
            ]);
            ChartOptions::check($text, 'text', "datalabels.formatter[$j]");
            $entry['dataLabelText'][] = $text;
        }
    }
}
