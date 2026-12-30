<?php

declare(strict_types=1);

use JoDeveloper\LaravelPdf\Charts\ChartImage;
use JoDeveloper\LaravelPdf\Facades\Pdf;

// Register once during application boot. The tile comes from a fixed, trusted file.
Pdf::registerChartPlugin('ferry-report', [
    'beforeUpdate' => static function (array $chart, array $options): array {
        if ($options['waves']) {
            $chart['data']['datasets'][0]['backgroundColor'] = ChartImage::pattern(
                file_get_contents(__DIR__.'/waves.png'), 32, 32
            );
        }

        return $chart;
    },
    'afterDraw' => static function (array $chart, array $options, int $width, int $height): array {
        if (! $options['total']) {
            return [];
        }
        $total = array_sum($chart['data']['datasets'][0]['data']);
        $text = ['type' => 'text', 'x' => $width / 2, 'anchor' => 'middle', 'fontFamily' => 'Arial'];
        // The report reserves 24 pixels at the bottom for the legend.
        $middle = ($height - 24) / 2;

        return [
            $text + ['text' => number_format($total), 'fontSize' => 25, 'fontWeight' => 'bold', 'fill' => '#172f43', 'y' => $middle - 2],
            $text + ['text' => 'trips', 'fontSize' => 13, 'fill' => '#486174', 'y' => $middle + 18],
        ];
    },
], ['waves' => false, 'total' => false]);
