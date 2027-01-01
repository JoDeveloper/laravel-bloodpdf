<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Renderers\Table;

/**
 * @internal Fresh layout for plain, single-line label/value tables.
 * Mirror the units in types.blood, layout.blood, paginate.blood and pdf.blood.
 * Unrecognized styles, wrapping and complex fragmentation use the general engine.
 */
final class TableRenderer
{
    // CSS pixels, LayoutUnits, and the metrics of CSS A4 with 300 dpi snapping.
    private const PX = 0.75;

    private const UNIT = self::PX / 64;

    private const HEIGHT = 841.92;

    // Standard 14 Helvetica and Helvetica Bold widths, ASCII 32..126 (font.blood).
    private const WIDTHS = [[278, 278, 355, 556, 556, 889, 667, 191, 333, 333, 389, 584, 278, 333, 278, 278, 556, 556, 556, 556, 556, 556, 556, 556, 556, 556, 278, 278, 584, 584, 584, 556, 1015, 667, 667, 722, 722, 667, 611, 778, 722, 278, 500, 667, 556, 833, 722, 778, 667, 778, 722, 667, 611, 722, 667, 944, 667, 667, 611, 278, 278, 278, 469, 556, 333, 556, 556, 500, 556, 556, 278, 556, 556, 222, 222, 500, 222, 833, 556, 556, 556, 556, 333, 500, 278, 556, 500, 722, 500, 500, 500, 334, 260, 334, 584], [278, 333, 474, 556, 556, 889, 722, 238, 333, 333, 389, 584, 278, 333, 278, 278, 556, 556, 556, 556, 556, 556, 556, 556, 556, 556, 333, 333, 584, 584, 584, 611, 975, 722, 722, 722, 722, 667, 611, 778, 722, 278, 556, 722, 611, 833, 722, 778, 667, 778, 722, 667, 611, 722, 667, 944, 667, 667, 611, 333, 278, 333, 584, 556, 333, 556, 611, 556, 611, 556, 333, 611, 611, 278, 278, 556, 278, 889, 611, 611, 611, 611, 389, 556, 333, 611, 556, 778, 556, 556, 500, 389, 280, 389, 584]];

    private string $commands = '';

    private string $color = '';

    private int $fontId = -1;

    private int $size = 0;

    private bool $inText = false;

    private int $lastX = 0;

    private int $lastY = 0;

    public static function render(string $html, int $deadline): ?string
    {
        $doc = TableDocument::parse($html);

        return $doc ? (new self)->layout($doc, $deadline) : null;
    }

    private function layout(TableDocument $d, int $deadline): ?string
    {
        $margin = $d->margin * 72 / 25.4;
        $left = self::snap($margin);
        $clipW = round(595.28 / self::UNIT) * self::UNIT - 2 * self::unit($margin);
        $clipH = round(841.89 / self::UNIT) * self::UNIT - 2 * self::unit($margin);
        $width = ceil($clipW / self::PX) * self::PX;
        $height = ceil($clipH / self::PX) * self::PX;
        $top = self::HEIGHT - $left;
        $pad = self::unit($d->padding);
        $font = $d->font;
        $rowHeight = $font * 1.2 + 2 * $pad + self::PX;
        $count = count($d->rows);
        // Only mirror the engine's streaming layout and column paint order.
        // Fractional line heights can round differently at a page break.
        if ($count < 128 || $rowHeight !== self::unit($rowHeight)) {
            return null;
        }
        $max = [0, 0];
        $values = [];
        foreach ($d->rows as $i => [$label,$value]) {
            $a = self::width($label, $font, $i === 0);
            $b = self::width($value, $font, $i === 0);
            $max[0] = max($max[0], $a + 2 * $pad);
            $max[1] = max($max[1], $b + 2 * $pad);
            $values[] = $left + $width - $pad - $b;
        }
        $hs = $d->headingSize;
        $hm = self::unit($hs * 0.67);
        $pm = self::unit($font);
        $summaryWidth = self::width($d->summary, $font, true);
        if ($d->title === '' || self::width($d->title, $font, false) > $width
          || self::width($d->heading, $hs, true) > $width || self::width($d->paragraph, $font, false) > $width
          || $summaryWidth > $width || array_sum($max) > $width - 2) {
            return null;
        }

        $pdf = new TablePdf($deadline);
        $index = 0;
        while ($index < $count) {
            $this->color = '';
            $this->fontId = -1;
            $this->commands = "0.9999999583 0 0 0.9999999583 0 0.00003508 cm\nq\n"
               .self::num($left).' '.self::num($top - $clipH).' '.self::num($clipW).' '.self::num($clipH)." re\nW n\n";
            $first = $index === 0;
            $y = 0;
            if ($first) {
                if ($d->heading !== '') {
                    $this->text($d->heading, $left, self::HEIGHT - ($left + $hm + self::baseline($hs)), $hs, true, $d->headingInk);
                    $y = $hm + 1.2 * $hs;
                }
                $y += max($d->heading === '' ? 0 : $hm, $d->paragraph === '' ? 0 : $pm);
                if ($d->paragraph !== '') {
                    $this->text($d->paragraph, $left, self::HEIGHT - ($left + $y + self::baseline($font)), $font, false, $d->ink);
                    $y += 1.2 * $font + $pm;
                }
                $this->endText();
            }
            $limit = (int) floor(($height - $y + ($first ? self::PX / 2 : 0) + 0.02) / $rowHeight);
            $rows = min($limit, $count - $index);
            $end = $y + $rows * $rowHeight;

            if ($index + $rows === $count && $d->summary !== '' && $height - $end < $pm + 1.2 * $font + 1) {
                return null;
            }
            if ($first) {
                $this->fill($d->background);
                $this->rect($left, $width, $y, $y + $rowHeight - self::PX / 2, $top);
            }
            // Streaming pages group runs by column. A regular table paints by row.
            $cursor = $y;
            $positions = [];
            $edges = [];
            for ($r = 0; $r < $rows; $r++) {
                $positions[] = self::HEIGHT - ($left + $cursor + (($first && $r === 0 ? 0 : self::PX / 2) + $pad + self::baseline($font)));
                $step = $rowHeight - ($first && $r === 0 ? self::PX / 2 : 0);
                $edge = $left + $cursor + $step - self::PX / 2;
                $edges[] = self::snap($edge) - $left + self::PX;
                $cursor += $step;
            }
            for ($k = 0; $k < 2 * $rows; $k++) {
                $column = intdiv($k, $rows);
                $row = $k % $rows;
                $i = $index + $row;
                $this->text($d->rows[$i][$column], $column ? $values[$i] : $left + $pad, $positions[$row], $font, $i === 0, $d->ink);
            }
            $this->endText();
            $this->fill($d->border);
            if (! $first) {
                $this->rect($left, $width, 0, self::PX, $top);
            }
            for ($r = 1; $r <= $rows; $r++) {
                $edge = $edges[$r - 1];
                $this->rect($left, $width, $edge - self::PX, $edge, $top);
            }
            $index += $rows;
            if ($index === $count && $d->summary !== '') {
                $this->text($d->summary, $left + $width - $summaryWidth, self::HEIGHT - ($left + ($cursor + self::PX / 2 + $pm) + self::baseline($font)), $font, true, $d->ink);
                $this->endText();
            }
            $pdf->page($this->commands."Q\n");
        }

        return $pdf->finish($d->title, $d->heading, self::num($top - $hm));
    }

    private static function width(string $s, int $size, bool $bold): float
    {
        if (trim($s) !== $s || str_contains($s, '  ') || preg_match('~[^\x20-\x7e]~', $s)) {
            return INF;
        }
        $width = 0;
        $metrics = self::WIDTHS[(int) $bold];
        for ($i = 0; $i < strlen($s); $i++) {
            $width += $metrics[ord($s[$i]) - 32];
        }

        return ceil($width * $size / 1000 / self::UNIT - 1e-6) * self::UNIT;
    }

    private static function baseline(int $size): float
    {
        $ascent = 0.718 * $size;

        return $ascent + ($size * 1.2 - ($ascent + 0.207 * $size)) / 2;
    }

    private static function unit(float $v): float
    {
        return floor($v / self::UNIT + 1e-7) * self::UNIT;
    }

    private static function snap(float $v): float
    {
        return floor($v * (96 / 72) + 0.5) * self::PX;
    }

    private static function num(float $v, int $precision = 3): string
    {
        return rtrim(rtrim(number_format($v, $precision, '.', ''), '0'), '.');
    }

    private function fill(string $hex): void
    {
        $hex = strtolower($hex);
        if ($hex !== $this->color) {
            $this->color = $hex;
            foreach (str_split(substr($hex, 1), 2) as $component) {
                $this->commands .= self::num(hexdec($component) / 255).' ';
            }
            $this->commands .= "rg\n";
        }
    }

    private function rect(float $x, float $width, float $start, float $end, float $top): void
    {
        $bottom = self::snap($end);
        $this->commands .= self::num($x).' '.self::num($top - $bottom).' '.self::num($width).' '.self::num($bottom - self::snap($start))." re\nf\n";
    }

    private function text(string $s, float $x, float $y, int $size, bool $bold, string $ink): void
    {
        $this->fill($ink);
        $initial = ! $this->inText;
        $this->inText = true;
        if ($initial) {
            $this->commands .= "BT\n";
        }
        $id = (int) $bold;
        if ($this->fontId !== $id || $this->size !== $size) {
            $this->size = $size;
            $this->commands .= "/F$id $size Tf\n";
            $this->fontId = $id;
        }
        $x = (int) floor(10000 * $x + 0.5);
        $y = (int) floor(10000 * $y + 0.5);
        $this->commands .= $initial ? '1 0 0 1 ' : '';
        $this->commands .= self::num(($x - ($initial ? 0 : $this->lastX)) / 10000, 4).' '.self::num(($y - ($initial ? 0 : $this->lastY)) / 10000, 4).($initial ? " Tm\n" : " Td\n");
        $this->commands .= '('.TablePdf::escape($s).") Tj\n";
        $this->lastX = $x;
        $this->lastY = $y;
    }

    private function endText(): void
    {
        if ($this->inText) {
            $this->commands .= "ET\n";
        } $this->inText = false;

    }
}
