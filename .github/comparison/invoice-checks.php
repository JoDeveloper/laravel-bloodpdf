<?php

declare(strict_types=1);

function check(bool $ok, string $message): void
{
    if (! $ok) {
        throw new RuntimeException($message);
    }
}

function median(array $values): float
{
    sort($values, SORT_NUMERIC);
    $count = count($values);

    return ($values[intdiv($count - 1, 2)] + $values[intdiv($count, 2)]) / 2;
}

function invoice(int $rows, int $round): array
{
    $items = [];
    for ($i = 1; $i <= $rows; $i++) {
        $items[1000 + $i] = 100 + (137 * $i) % 10000;
    }

    return ['number' => 50100 + $round, 'items' => $items, 'total' => number_format(array_sum($items) / 100, 2)];
}

function inspectPdf(string $file, int $rows, ?int $pages = null, int $round = 1): int
{
    $path = escapeshellarg($file);
    exec("pdfinfo -f 1 -l 999 $path", $info, $code);
    $report = implode("\n", $info);
    check($code === 0 && preg_match('/^Pages:\s+(\d+)/m', $report, $match), "Missing page count for $file");
    $pages ??= (int) $match[1];
    check($pages > 0 && (int) $match[1] === $pages, "Page count mismatch for $file");
    preg_match_all('/^Page\s+\d+ size:\s+([\d.]+) x ([\d.]+) pts/m', $report, $sizes, PREG_SET_ORDER);
    check(count($sizes) === $pages, "Missing page dimensions in $file");
    foreach ($sizes as [, $width, $height]) {
        check(abs($width - 595.28) < 2 && abs($height - 841.89) < 2, "Expected A4 in $file");
    }

    exec("pdftotext -layout $path -", $lines, $code);
    $text = preg_replace('/\s+/', ' ', implode(' ', $lines));
    $expected = invoice($rows, $round);
    check($code === 0 && str_contains($text, 'Invoice '.$expected['number'])
        && str_contains($text, 'Total USD '.$expected['total']), "Incorrect invoice or total in $file");
    preg_match_all('/Product (\d+) ([\d,]+\.\d{2})/', $text, $matches);
    check(count($matches[0]) === $rows, "Incorrect item count in $file");
    foreach ($expected['items'] as $sku => $cents) {
        $i = $sku - 1001;
        check($matches[1][$i] === (string) $sku && $matches[2][$i] === number_format($cents / 100, 2), "Incorrect product $sku in $file");
    }

    return $pages;
}
