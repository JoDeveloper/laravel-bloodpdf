<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Assets;

use GuzzleHttp\Psr7\Uri;
use JoDeveloper\LaravelPdf\HtmlTags;
use Psr\Http\Message\UriInterface;

/** @internal Embed assets in the exported copy only. */
final class RouteAssets
{
    private const ATTRIBUTE = <<<'REGEX'
        ~\s++([^\s"'<>/=]++)(?:\s*+=\s*+("[^"]*+"|'[^']*+'|[^\s>]*+))?~
        REGEX;

    private UriInterface $base;

    private bool $hasBase = false;

    private readonly PublicAssets $assets;

    private readonly Stylesheets $styles;

    public function __construct(string $url)
    {
        $this->base = new Uri($url);
        $this->assets = new PublicAssets($this->base);
        $this->styles = new Stylesheets($this->assets);
    }

    public function embed(string $html): string
    {
        InlineImages::check($html);
        if ($this->assets->remoteEnabled()) {
            $this->prefetch($html);
        }

        return HtmlTags::rewrite($html, $this->tag(...));
    }

    private function prefetch(string $html): void
    {
        $base = $this->base;
        $hasBase = $this->hasBase;
        $urls = [];
        HtmlTags::rewrite($html, function (string $name, string $tag, string $css) use (&$base, &$hasBase, &$urls): string {
            if (! in_array($name, ['base', 'link', 'img', 'image', 'style'], true) && stripos($tag, 'style') === false) {
                return $tag;
            }
            [$attrs] = $this->attributes($tag);
            if ($name === 'base' && ! $hasBase && isset($attrs['href'])) {
                $hasBase = true;
                $base = PublicAssets::resolve($base, $attrs['href']) ?? $base;
            }
            if ($name === 'link' && isset($attrs['href']) && ! isset($attrs['disabled'])) {
                $rel = preg_split('/\s+/', strtolower($attrs['rel'] ?? ''));
                if (in_array('stylesheet', $rel, true) && ! in_array('alternate', $rel, true)) {
                    $this->collect($urls, $base, $attrs['href']);
                }
            }
            if ($name === 'style') {
                foreach (Stylesheets::urls($css) as $url) {
                    $this->collect($urls, $base, $url);
                }
            }
            if (isset($attrs['style'])) {
                foreach (Stylesheets::urls($attrs['style']) as $url) {
                    $this->collect($urls, $base, $url);
                }
            }
            if ($name === 'img' || $name === 'image') {
                $key = $name === 'img' ? 'src' : (isset($attrs['href']) ? 'href' : 'xlink:href');
                if (isset($attrs[$key])) {
                    $this->collect($urls, $base, $attrs[$key]);
                }
            }

            return $tag;
        });
        $this->assets->prefetch($urls);
    }

    /** @param list<UriInterface> $urls */
    private function collect(array &$urls, UriInterface $base, string $url): void
    {
        $uri = PublicAssets::resolve($base, $url);
        if ($uri !== null) {
            $urls[] = $uri;
        }
    }

    /** @return array{array<string, string>, array<string, array{int, int}>} */
    private function attributes(string $tag): array
    {
        preg_match_all(self::ATTRIBUTE, $tag, $matches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);
        $attrs = $positions = [];
        foreach ($matches as $match) {
            $key = strtolower($match[1][0]);
            [$raw, $offset] = $match[2] ?? ['', -1];
            $positions[$key] = [$offset, strlen($raw)];
            $value = $raw !== '' && ($raw[0] === '"' || $raw[0] === "'") ? substr($raw, 1, -1) : $raw;
            $attrs[$key] = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }

        return [$attrs, $positions];
    }

    private function tag(string $name, string $tag, string $css): string
    {
        if (! in_array($name, ['base', 'link', 'img', 'image', 'source', 'style'], true) && stripos($tag, 'style') === false) {
            return $tag;
        }

        [$attrs, $positions] = $this->attributes($tag);

        if ($name === 'base' && ! $this->hasBase && isset($attrs['href'])) {
            $this->hasBase = true;
            $this->base = PublicAssets::resolve($this->base, $attrs['href']) ?? $this->base;
        }

        if ($name === 'link' && isset($attrs['href']) && ! isset($attrs['disabled'])) {
            $rel = preg_split('/\s+/', strtolower($attrs['rel'] ?? ''));
            if (in_array('stylesheet', $rel, true) && ! in_array('alternate', $rel, true)) {
                $sheet = $this->styles->load($this->base, $attrs['href']);
                if ($sheet !== null) {
                    return '<style>'.$this->styleBlock($sheet, $attrs).'</style>';
                }
            }
        }

        if ($name === 'style') {
            return $tag.$this->styleBlock($this->styles->embed($this->base, $css), $attrs);
        }

        $changes = [];
        if (isset($attrs['style'])) {
            $changes['style'] = $this->styles->embed($this->base, $attrs['style']);
        }
        $fallback = false;
        if ($name === 'img' || $name === 'image') {
            $key = $name === 'img' ? 'src' : (isset($attrs['href']) ? 'href' : 'xlink:href');
            $source = $attrs[$key] ?? '';
            $changes[$key] = $this->assets->data($this->base, $source, imageOnly: true);
            $fallback = $changes[$key] === null && strncasecmp(ltrim($source), 'data:', 5) !== 0;
        }
        if (isset($attrs['srcset']) && in_array($name, ['img', 'image', 'source'], true)) {
            $set = $attrs['srcset'];
            foreach (InlineImages::candidates($set, 0, strlen($set)) as [$start, $length, $inline]) {
                // Charge every inline candidate, but only fetch files until we have a usable fallback.
                if ($inline || $fallback) {
                    $data = $this->assets->data($this->base, substr($set, $start, $length), imageOnly: true);
                    if ($fallback && $data !== null) {
                        $changes[$key] = $data;
                        $fallback = false;
                    }
                }
            }
        }

        // Edit right to left so offsets refer to the original bytes even after embedding a large image.
        foreach (array_reverse($positions) as $key => [$offset, $length]) {
            if ($offset >= 0 && isset($changes[$key]) && $changes[$key] !== $attrs[$key]) {
                $tag = substr_replace($tag, '"'.htmlspecialchars($changes[$key], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'"', $offset, $length);
            }
        }
        if (isset($changes['src']) && ! isset($attrs['src'])) {
            $tag = substr_replace($tag, ' src="'.$changes['src'].'"', 4, 0);
        }

        return $tag;
    }

    private function styleBlock(string $css, array $attrs): string
    {
        $css = Stylesheets::media($css, $attrs['media'] ?? '');

        // External CSS strings and comments may contain a literal HTML closing tag.
        return str_ireplace('</style', '<\/style', $css);
    }
}
