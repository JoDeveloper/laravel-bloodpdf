<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Assets;

use JoDeveloper\LaravelPdf\RenderException;
use Psr\Http\Message\UriInterface;

/** @internal Keep imported styles in cascade order, relative to their own URL. */
final class Stylesheets
{
    private const REFERENCES = <<<'REGEX'
        ~ (?(DEFINE)
            (?<quoted> "(?:[^"\\]++|\\.)*+" | '(?:[^'\\]++|\\.)*+' )
            (?<function> url\(\s*+(?:(?&quoted)|(?:[^"'()\\]++|\\.)*+)\s*+\) )
          )
          (?: /\*.*?(?:\*/|\z) | (?&quoted) )(*SKIP)(*F)
        | @import\s*+(?<import>(?&quoted)|(?&function))(?<condition>[^;{}]*+)(?:;|\z)
        | (?<![\w-])(?<url>(?&function))
        ~isx
        REGEX;

    private array $loading = [];

    private int $count = 0;

    public function __construct(private readonly PublicAssets $assets) {}

    public function load(UriInterface $base, string $url): ?string
    {
        $uri = PublicAssets::resolve($base, $url);
        if (! $uri) {
            return null;
        }
        $key = (string) $uri->withQuery('')->withFragment('');
        if (isset($this->loading[$key])) {
            return '';
        }

        $css = $this->assets->stylesheet($uri);
        if ($css === null) {
            return null;
        }
        if (++$this->count > 128 || count($this->loading) >= 16) {
            throw new RenderException('Too many linked or nested stylesheets in the PDF route.');
        }

        $this->loading[$key] = true;
        try {
            $css = preg_replace('~^(?:\xef\xbb\xbf)?(?:@charset\s+"[^"]*";)?~i', '', $css);

            return $this->embed($uri, $css);
        } finally {
            unset($this->loading[$key]);
        }
    }

    public function embed(UriInterface $base, string $css): string
    {
        return preg_replace_callback(self::REFERENCES, function (array $match) use ($base) {
            $value = $match['url'] ?? $match['import'];
            if (strncasecmp($value, 'url(', 4) === 0) {
                $value = trim(substr($value, 4, -1));
            }
            if ($value !== '' && ($value[0] === '"' || $value[0] === "'")) {
                $value = substr($value, 1, -1);
            }

            if (isset($match['url'])) {
                $data = $this->assets->data($base, $value);

                return $data === null ? $match[0] : 'url('.$data.')';
            }

            $import = $this->load($base, $value);

            return $import === null ? $match[0] : self::qualifyImport($import, $match['condition']);
        }, $css) ?? $css;
    }

    private static function qualifyImport(string $css, string $condition): string
    {
        $condition = trim($condition);
        if (preg_match('~^layer\b(?:\(([\w.-]+)\))?\s*~i', $condition, $layer)) {
            $condition = substr($condition, strlen($layer[0]));
        }
        if (preg_match('~^supports(\((?:[^()]++|(?1))*+\))\s*~i', $condition, $supports)) {
            $condition = substr($condition, strlen($supports[0]));
        }

        $css = self::media($css, $condition);
        if ($supports) {
            $css = '@supports '.$supports[1].'{'.$css.'}';
        }

        return $layer ? '@layer '.($layer[1] ?? '').'{'.$css.'}' : $css;
    }

    public static function media(string $css, string $condition): string
    {
        $condition = trim($condition);

        return $condition === '' || strcasecmp($condition, 'all') === 0
            ? $css
            : '@media '.$condition.'{'.$css.'}';
    }
}
