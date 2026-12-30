<?php

declare(strict_types=1);

use JoDeveloper\LaravelPdf\Charts\CalendarDateAdapter;
use JoDeveloper\LaravelPdf\Facades\Pdf;

// Run once during application boot, before rendering chart-extensions.blade.php.
Pdf::registerChartDateAdapter('new-york', new CalendarDateAdapter('America/New_York'));

Pdf::registerChartController('bullet', static function (array $chart, int $width, int $height): array {
    $rows = $chart['data']['rows'];
    $commands = [];
    $step = $height / count($rows);
    foreach ($rows as $i => [$label, $percent, $target]) {
        $y = $i * $step + 22;
        $commands[] = ['type' => 'text', 'x' => 0, 'y' => $y, 'text' => $label, 'fontSize' => 14];
        $commands[] = ['type' => 'text', 'x' => $width, 'y' => $y, 'anchor' => 'end', 'text' => $percent.'%', 'fontSize' => 14, 'fontWeight' => 'bold'];
        $track = ['type' => 'rect', 'x' => 0, 'y' => $y + 10, 'height' => 16, 'rx' => 4];
        $commands[] = $track + ['width' => $width, 'fill' => '#e6ebf1'];
        $commands[] = $track + ['width' => $width * $percent / 100, 'fill' => $percent >= $target ? '#087d74' : '#4968be'];
        $x = $width * $target / 100;
        $commands[] = ['type' => 'line', 'x1' => $x, 'x2' => $x, 'y1' => $y + 6, 'y2' => $y + 30, 'strokeWidth' => 3, 'stroke' => '#142e42'];
    }

    return ['drawing' => $commands];
});
