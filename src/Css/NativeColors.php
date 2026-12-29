<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Css;

/** Adapt literal colors for BloodPDF without reserializing the HTML. */
final class NativeColors
{
    // Consume quoted attributes as units so that a '>' inside a value cannot end a tag.
    private const TAG = <<<'REGEX'
        ~<!--.*?(?:-->|\z)(*SKIP)(*F)
        | <([a-z][^\s/>]*+)(?:[^"'>]++|"[^"]*+"|'[^']*+')*+>
        ~isx
        REGEX;

    private const RAW_TEXT = ['style', 'script', 'textarea', 'title', 'iframe', 'xmp', 'noembed', 'noframes'];

    private const ATTRIBUTE = <<<'REGEX'
        ~(\s(?:style|color|bgcolor|fill|stroke|stop-color|flood-color|lighting-color)\s*+=\s*+)("[^"]*+"|'[^']*+')
        | (?:"[^"]*+"|'[^']*+')(*SKIP)(*F)
        ~isx
        REGEX;

    // Exclude strings, comments and URLs, then match only complete function tokens.
    private const COLOR = <<<'REGEX'
        ~(?:
            /\*.*?(?:\*/|\z)
            | "(?:[^"\\]++|\\.)*+"
            | '(?:[^'\\]++|\\.)*+'
            | \burl\(\s*+(?: "(?:[^"\\]++|\\.)*+" | '(?:[^'\\]++|\\.)*+' | (?:[^)\\]++|\\.)*+ )\s*+\)
        )(*SKIP)(*F)
        | (?<![\w\x80-\xff\\#@-])oklch\([^()]*+\)
        ~isx
        REGEX;

    public static function convert(string $html): string
    {
        if (stripos($html, 'oklch(') === false) {
            return $html;
        }

        $output = '';
        $offset = 0;
        while (preg_match(self::TAG, $html, $match, PREG_OFFSET_CAPTURE, $offset)) {
            [$tag, $start] = $match[0];
            $name = strtolower($match[1][0]);
            $output .= substr($html, $offset, $start - $offset).self::attributes($tag);
            $offset = $start + strlen($tag);

            // A script or textarea can contain what looks like another HTML tag.
            if (in_array($name, self::RAW_TEXT, true)) {
                $end = preg_match("~</{$name}[\s>]~i", $html, $closing, PREG_OFFSET_CAPTURE, $offset)
                    ? $closing[0][1] : strlen($html);
                $body = substr($html, $offset, $end - $offset);
                $output .= $name === 'style' ? self::css($body) : $body;
                $offset = $end;
            }
        }

        return $output.substr($html, $offset);
    }

    private static function attributes(string $tag): string
    {
        if (stripos($tag, 'oklch(') === false) {
            return $tag;
        }

        return preg_replace_callback(self::ATTRIBUTE, static function (array $attribute): string {
            [, $prefix, $quoted] = $attribute;
            $quote = $quoted[0];
            $value = substr($quoted, 1, -1);
            // Blade can encode CSS string delimiters as &quot; or &#039;.
            $decoded = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $css = self::css($decoded);
            if ($css === $decoded) {
                return $attribute[0];
            }

            if ($decoded !== $value) {
                $css = htmlspecialchars($css, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            }

            return $prefix.$quote.$css.$quote;
        }, $tag) ?? $tag;
    }

    private static function css(string $css): string
    {
        return preg_replace_callback(self::COLOR, static fn (array $match): string => OklchColor::toCss($match[0]) ?? $match[0], $css) ?? $css;
    }
}
