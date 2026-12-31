<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Css;

use JoDeveloper\LaravelPdf\HtmlTags;

/** Adapt literal colors for BloodPDF without reserializing the HTML. */
final class NativeColors
{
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

        return HtmlTags::rewrite($html, static fn (string $name, string $tag, string $css): string => self::attributes($tag).($css === '' ? '' : self::css($css))
        );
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
