<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Renderers\Prepared;

use Closure;

/** @internal One generator owns this template. No shared document or customer state. */
final class NumericTemplate
{
    public const NUMBER = '~[0-9]++(?:[.,][0-9]++)*+~';

    private const MAX_HTML_BYTES = 131072;

    private const MAX_FIELDS = 4096;

    private const MAX_DIGITS = 10000;

    private const TAGS = [
        'html', 'head', 'title', 'body', 'main', 'section', 'article',
        'div', 'span', 'p', 'strong', 'b', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'table', 'tbody', 'thead', 'tfoot', 'tr', 'td', 'th', 'br', 'hr',
    ];

    private const PROPERTIES = '~\A(?:size|margin|padding|width|height|font-size|font-family|font-weight|color|background-color|text-align|line-height|border|border-collapse|page-break-inside|break-inside|(?:margin|padding|border)-(?:top|right|bottom|left))\z~i';

    private ?PreparedPdf $layout = null;

    private string $fixed;

    private string $mask;

    private ?string $probe;

    /** @var array<string, int> Unique original/probe number pairs to source byte offsets. */
    private array $fields = [];

    private function __construct(private ?string $reference) {}

    public static function fromFirst(string $html, string $pdf): ?self
    {
        if (strlen($html) > self::MAX_HTML_BYTES || strlen($pdf) > PreparedPdf::MAX_BYTES
            || ! function_exists('gzuncompress')
            || preg_match('~[^\x09\x0a\x0d\x20-\x7e]|&~', $html) !== 0) {
            return null;
        }

        $template = new self($pdf);
        $template->probe = $html;
        $template->mask = str_repeat("\xff", strlen($html));
        if (! $template->markText($html) || ! $template->fields) {
            return null;
        }
        $template->fixed = $html & $template->mask;

        return $template;
    }

    /**
     * Return null for a normal render. Actual engine and timeout errors propagate.
     *
     * @param  Closure(string): array{string, list<string>}  $render
     */
    public function tryRender(string $html, Closure $render, int $timeout): ?string
    {
        // $fixed has NULs at every editable digit. After checking the fixed
        // bytes, XOR leaves the input digits unchanged and zeros elsewhere.
        if (($this->probe === null && $this->layout === null)
            || strlen($html) !== strlen($this->mask) || ($html & $this->mask) !== $this->fixed
            || str_contains($html, "\0")
            || strspn($html ^ $this->fixed, "\0".'0123456789') !== strlen($html)) {
            return null;
        }

        $deadline = hrtime(true) + $timeout * 1_000_000_000;
        if ($this->probe !== null) {
            // Defer the only synthetic render until a second compatible input.
            // The probe differs solely in ASCII digits in ordinary text nodes.
            [$pdf, $warnings] = $render($this->probe);
            if (! $warnings) {
                $this->layout = PreparedPdf::learn($this->reference, $pdf, $this->fields, $this->probe, $deadline);
            }
            $this->fields = [];
            $this->reference = $this->probe = null;
            unset($pdf);
        }

        return $this->layout?->render($html, $deadline);
    }

    /**
     * This is a deliberately small subset of HTML. Only ordinary text is
     * variable. Reject unfamiliar markup instead of guessing at tokenization.
     */
    private function markText(string $html): bool
    {
        $stack = [];
        $uses = [];
        $tokens = 0;
        $digits = 0;
        $at = 0;
        while ($at < strlen($html)) {
            if ($html[$at] === '<') {
                $end = strpos($html, '>', $at);
                if ($end === false) {
                    return false;
                }
                $tag = substr($html, $at + 1, $end - $at - 1);
                $at = $end + 1;
                if (preg_match('~\A(?:!doctype html|meta charset="utf-8")\z~i', $tag)) {
                    continue;
                }
                if ($tag === 'style') {
                    $end = strpos($html, '</style>', $at);
                    if ($end === false || ! self::stylesheet(substr($html, $at, $end - $at))) {
                        return false;
                    }
                    $at = $end + 8;

                    continue;
                }
                if (str_starts_with($tag, '/')) {
                    if (array_pop($stack) !== substr($tag, 1)) {
                        return false;
                    }

                    continue;
                }
                if (count($stack) >= 64 || ! preg_match('~\A([a-z0-9]+)(?: (?:class|lang)="[a-zA-Z0-9 _-]+")?(?: style="([^"]*)")?\z~', $tag, $match)
                    || ! in_array($match[1], self::TAGS, true)
                    || (isset($match[2]) && ! self::declarations($match[2]))) {
                    return false;
                }
                if ($match[1] !== 'br' && $match[1] !== 'hr') {
                    $stack[] = $match[1];
                }

                continue;
            }

            $length = strcspn($html, '<', $at);
            $text = substr($html, $at, $length);
            $offset = 0;
            while (preg_match(self::NUMBER, $text, $match, PREG_OFFSET_CAPTURE, $offset)) {
                [$value, $start] = $match[0];
                $offset = $start + strlen($value);
                if (strlen($value) > 64 || ++$tokens > self::MAX_FIELDS) {
                    return false;
                }

                // Column-major painting and repeated headers can reorder or
                // duplicate text. Give each occurrence a unique pair of values,
                // changing every digit but preserving decimal/group separators.
                $ordinal = $uses[$value] ?? 0;
                $uses[$value] = $ordinal + 1;
                $marker = $value;
                for ($i = 0; $i < strlen($value); $i++) {
                    if ($value[$i] === ',' || $value[$i] === '.') {
                        continue;
                    }
                    $marker[$i] = chr(48 + (ord($value[$i]) - 48 + 1 + $ordinal % 9) % 10);
                    $ordinal = intdiv($ordinal, 9);
                }
                if ($ordinal > 0) {
                    // All distinct markers of this width are used. Freeze this occurrence.
                    continue;
                }
                $this->fields[$value.':'.$marker] = $at + $start;
                for ($i = 0; $i < strlen($value); $i++) {
                    if ($value[$i] !== $marker[$i]) {
                        if (++$digits > self::MAX_DIGITS) {
                            return false;
                        }
                        $this->mask[$at + $start + $i] = "\0";
                        $this->probe[$at + $start + $i] = $marker[$i];
                    }
                }
            }
            $at += $length;
        }

        return $stack === [];
    }

    private static function stylesheet(string $css): bool
    {
        $at = 0;
        $css = trim($css);
        while ($at < strlen($css)) {
            if (! preg_match('~\G(?:@page\s*+|[a-zA-Z0-9.,_*\s-]++)\{([^{}]*+)\}\s*+~', $css, $match, 0, $at)
                || ! self::declarations($match[1])) {
                return false;
            }
            $at += strlen($match[0]);
        }

        return true;
    }

    private static function declarations(string $css): bool
    {
        if (strlen($css) > 4096) {
            return false;
        }
        foreach (explode(';', $css) as $declaration) {
            if (trim($declaration) === '') {
                continue;
            }
            $parts = explode(':', $declaration, 2);
            if (count($parts) !== 2 || ! preg_match(self::PROPERTIES, trim($parts[0]))
                || ! preg_match('~\A[a-zA-Z0-9.,%#\s-]+\z~', $parts[1])) {
                return false;
            }
        }

        return true;
    }
}
