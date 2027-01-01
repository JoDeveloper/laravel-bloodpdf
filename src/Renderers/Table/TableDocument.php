<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Renderers\Table;

/**
 * @internal Recognize a closed subset of plain HTML. Every source byte must
 * be accounted for before bypassing the general HTML and CSS parsers.
 */
final class TableDocument
{
    public string $title;

    public string $heading;

    public string $paragraph;

    public string $summary;

    public int $margin;

    public int $font;

    public int $headingSize;

    public int $padding;

    public string $ink;

    public string $headingInk;

    public string $background;

    public string $border;

    private string $right;

    /** @var list<array{string,string}> */
    public array $rows = [];

    public static function parse(string $html): ?self
    {
        if (strlen($html) > 262144 || ! str_contains($html, '<table>') ||
            preg_match('~[^\x09\x0a\x0d\x20-\x7e]|&~', $html) !== 0) {
            return null;
        }
        $doc = new self;
        $start = '~\A\s*(?:<!doctype html>\s*)?<html(?: lang="en")?>\s*<head>\s*(?:<meta charset="utf-8">\s*)?'
            .'(?:<title>([^<>]{1,100})</title>\s*)?<style>([^<>]{1,4096})</style>\s*'
            .'</head>\s*<body>\s*(?:<h1>([^<>]{1,100})</h1>\s*)?(?:<p>([^<>]{1,100})</p>\s*)?<table>\s*~';
        if (! preg_match($start, $html, $m, PREG_UNMATCHED_AS_NULL) || ! $doc->styles($m[2])) {
            return null;
        }
        $doc->title = $m[1] ?? '';
        $doc->heading = $m[3] ?? '';
        if ($doc->heading !== '' && ! $doc->headingSize) {
            return null;
        }
        $doc->paragraph = $m[4] ?? '';
        $pos = strlen($m[0]);
        $attr = ' class="'.$doc->right.'"';
        $body = '~\G<tr>\s*<td>([^<>]{1,100})</td>\s*<td'.$attr.'>([^<>]{1,100})</td>\s*</tr>\s*~';
        $header = str_replace(['<td', '</td>'], ['<th', '</th>'], $body);
        if (! preg_match($header, $html, $m, 0, $pos)) {
            return null;
        }
        do {
            if (count($doc->rows) >= 2048) {
                return null;
            }
            $doc->rows[] = [$m[1], $m[2]];
            $pos += strlen($m[0]);
        } while (preg_match($body, $html, $m, 0, $pos));
        if (! preg_match('~\G</table>\s*(?:<p'.$attr.'><strong>([^<>]{1,100})</strong></p>\s*)?</body>\s*</html>\s*\z~', $html, $m, 0, $pos)) {
            return null;
        }
        $doc->summary = $m[1] ?? '';

        return $doc;
    }

    private function styles(string $css): bool
    {
        $rules = [];
        $at = 0;
        $css = trim($css);
        while ($at < strlen($css)) {
            if (! preg_match('~\G(@page|body|h1|table|th|td|tr|\.[a-zA-Z][a-zA-Z0-9_-]*)(?:\s*,\s*(td|th))?\s*\{([^{}]*+)\}\s*~', $css, $m, 0, $at)) {
                return false;
            }
            $at += strlen($m[0]);
            $selectors = [$m[1]];
            if ($m[2] !== '') {
                if (! in_array($m[1], ['th', 'td'], true)) {
                    return false;
                }
                $selectors[] = $m[2];
            }
            foreach (explode(';', $m[3]) as $decl) {
                if (trim($decl) === '') {
                    continue;
                }
                $pair = explode(':', $decl, 2);
                if (count($pair) !== 2 || in_array(trim($pair[1]), ['', '0'], true) && trim($pair[0]) !== 'margin') {
                    return false;
                }
                $key = trim($pair[0]);
                foreach ($selectors as $selector) {
                    if (isset($rules[$selector][$key])) {
                        return false;
                    }
                    $rules[$selector][$key] = trim($pair[1]);
                }
            }
        }
        $take = static function (string $selector, string $key) use (&$rules): string {
            $v = $rules[$selector][$key] ?? '';
            unset($rules[$selector][$key]);

            return $v;
        };
        if ($take('@page', 'size') !== 'A4' || ! preg_match('/^([1-9]|[12][0-9]|30)mm$/D', $take('@page', 'margin'), $margin)
          || $take('body', 'margin') !== '0' || $take('body', 'font-family') !== 'sans-serif'
          || ! preg_match('/^([89]|1[0-4])pt$/D', $take('body', 'font-size'), $size)
          || $take('table', 'width') !== '100%' || $take('table', 'border-collapse') !== 'collapse'
          || ! in_array($take('tr', 'page-break-inside'), ['', 'avoid'], true)) {
            return false;
        }
        $this->margin = (int) $margin[1];
        $this->font = (int) $size[1];
        $hs = $take('h1', 'font-size');
        if ($hs !== '' && ! preg_match('/^(1[4-9]|2[0-8])pt$/D', $hs)) {
            return false;
        }
        $this->headingSize = $hs === '' ? 0 : (int) $hs;
        $this->ink = $take('body', 'color') ?: '#000000';
        $this->headingInk = $take('h1', 'color') ?: $this->ink;
        $this->background = $take('th', 'background-color');
        foreach ([$this->ink, $this->headingInk, $this->background] as $color) {
            if (! preg_match('/^#[0-9a-fA-F]{6}$/D', $color)) {
                return false;
            }
        }
        if (($rules['th'] ?? null) != ($rules['td'] ?? null)
            || $take('td', 'text-align') !== 'left'
            || ! preg_match('/^([1-8])pt$/D', $take('td', 'padding'), $padding)
            || ! preg_match('/^1px solid (#[0-9a-fA-F]{6})$/D', $take('td', 'border-bottom'), $border)) {
            return false;
        }
        $this->padding = (int) $padding[1];
        $this->border = $border[1];
        unset($rules['th']);
        $rest = array_filter($rules);
        if (count($rest) !== 1 || ! str_starts_with(array_key_first($rest), '.') || reset($rest) !== ['text-align' => 'right']) {
            return false;
        }
        $this->right = substr(array_key_first($rest), 1);

        return true;
    }
}
