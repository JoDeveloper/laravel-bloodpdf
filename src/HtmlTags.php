<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf;

/** @internal Rewrite opening tags and style contents without reserializing the page. */
final class HtmlTags
{
    // Consume quoted attributes as units so that a '>' inside a value cannot end a tag.
    private const TAG = <<<'REGEX'
        ~<!--.*?(?:-->|\z)(*SKIP)(*F)
        | <([a-z][^\s/>]*+)(?:[^"'>]++|"[^"]*+"|'[^']*+')*+>
        ~isx
        REGEX;

    private const RAW_TEXT = ['style', 'script', 'textarea', 'title', 'iframe', 'xmp', 'noembed', 'noframes'];

    /** @param callable(string, string, string): string $replace */
    public static function rewrite(string $html, callable $replace): string
    {
        $output = '';
        $offset = 0;
        while (preg_match(self::TAG, $html, $match, PREG_OFFSET_CAPTURE, $offset)) {
            [$tag, $start] = $match[0];
            $name = strtolower($match[1][0]);
            $output .= substr($html, $offset, $start - $offset);
            $css = $raw = '';
            $offset = $start + strlen($tag);

            // A script or textarea can contain what looks like another HTML tag.
            if (in_array($name, self::RAW_TEXT, true)) {
                $end = preg_match("~</{$name}[\s>]~i", $html, $closing, PREG_OFFSET_CAPTURE, $offset)
                    ? $closing[0][1] : strlen($html);
                if ($name === 'style') {
                    $css = substr($html, $offset, $end - $offset);
                } else {
                    $raw = substr($html, $offset, $end - $offset);
                }
                $offset = $end;
            }
            $output .= $replace($name, $tag, $css).$raw;
        }

        return $output.substr($html, $offset);
    }
}
