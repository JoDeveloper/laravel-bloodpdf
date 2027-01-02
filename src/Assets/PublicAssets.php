<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Assets;

use GuzzleHttp\Psr7\Uri;
use GuzzleHttp\Psr7\UriResolver;
use InvalidArgumentException;
use JoDeveloper\LaravelPdf\RenderException;
use Psr\Http\Message\UriInterface;

/** @internal Prefer public files. Only the isolated HTTPS transport can fetch a URL. */
final class PublicAssets
{
    public const MAX_BYTES = InlineImages::MAX_BYTES;

    private const TYPES = [
        'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
        'gif' => 'image/gif', 'bmp' => 'image/bmp', 'svg' => 'image/svg+xml',
        'ttf' => 'font/ttf', 'otf' => 'font/otf', 'woff' => 'font/woff', 'woff2' => 'font/woff2',
        'webp' => 'image/webp', 'avif' => 'image/avif',
    ];

    // Count repeated references too, since each copy travels to the worker.
    private int $remaining = self::MAX_BYTES;

    private array $data = [];

    private array $downloads = [];

    private array $roots;

    private readonly ?RemoteAssets $remote;

    private readonly Woff2 $woff2;

    public function __construct(private readonly UriInterface $page)
    {
        $this->roots = [UriResolver::resolve($page, new Uri(asset(''))), $page->withPath('/')];
        $this->remote = config('bloodpdf.remote_asset_hosts') ? app(RemoteAssets::class) : null;
        $this->woff2 = new Woff2;
    }

    public static function resolve(UriInterface $base, string $url): ?UriInterface
    {
        $url = trim($url);
        if ($url === '' || str_starts_with($url, '#') || strncasecmp($url, 'data:', 5) === 0
            || preg_match('/[\x00-\x1f\\\\]/', $url)) {
            return null;
        }

        try {
            return UriResolver::resolve($base, new Uri($url));
        } catch (InvalidArgumentException) {
            return null;
        }
    }

    public function remoteEnabled(): bool
    {
        return $this->remote !== null;
    }

    /** @param list<UriInterface> $uris */
    public function prefetch(array $uris): void
    {
        if ($this->remote === null || $uris === []) {
            return;
        }
        $unique = [];
        foreach ($uris as $uri) {
            if ($uri->getScheme() !== 'https' || $uri->getHost() === $this->page->getHost()) {
                continue;
            }
            $extension = strtolower(pathinfo(rawurldecode($uri->getPath()), PATHINFO_EXTENSION));
            if ($extension === 'css') {
                if ($this->file($uri, 'css') !== null) {
                    continue;
                }
            } elseif (isset(self::TYPES[$extension]) && $this->file($uri, $extension) !== null) {
                continue;
            }
            $uri = $uri->withFragment('');
            $unique[(string) $uri] ??= $uri;
        }
        if ($unique !== []) {
            $this->remote->prefetch(array_values($unique), $this->remaining, $this->page->getHost());
        }
    }

    /** @return array{uri: UriInterface, body: string, key: string}|null */
    public function stylesheet(UriInterface $uri): ?array
    {
        $path = $this->file($uri, 'css');
        if ($path !== null) {
            $css = $this->read($path);

            return $css === null ? null : ['uri' => $uri, 'body' => $css, 'key' => $path];
        }

        $response = $this->download($uri);

        return $response !== null && $response['type'] === 'text/css' && ! str_contains($response['body'], "\0")
            ? ['uri' => $response['uri'], 'body' => $response['body'], 'key' => (string) $response['uri']] : null;
    }

    public function data(UriInterface $base, string $url, bool $imageOnly = false): ?string
    {
        if (! $imageOnly && preg_match('~^data:(?:font/woff2|application/(?:x-)?font-woff2);base64,~i', $url, $match)) {
            $key = 'inline:'.hash('sha256', $url);
            if (! array_key_exists($key, $this->data)) {
                $this->checkSize(strlen($url));
                $bytes = base64_decode(substr($url, strlen($match[0])), true);

                return $this->data[$key] = $bytes === false ? null : $this->encode('font/woff2', $bytes, 0);
            }

            return $this->cached($key, false);
        }

        // Inline images travel to the renderer just like files we embed.
        // Preserve the original quoting, whitespace and data URI spelling.
        if (strncasecmp(ltrim($url), 'data:', 5) === 0) {
            $this->charge(strlen($url));

            return null;
        }

        $uri = self::resolve($base, $url);
        if ($uri === null) {
            return null;
        }

        $extension = strtolower(pathinfo(rawurldecode($uri->getPath()), PATHINFO_EXTENSION));
        $type = self::TYPES[$extension] ?? null;
        $path = $type === null ? null : $this->file($uri, $extension);
        $key = $path ?? (string) $uri->withFragment('');
        if (array_key_exists($key, $this->data)) {
            return $this->cached($key, $imageOnly);
        }

        if ($path === null) {
            $response = $this->download($uri);
            if ($response === null) {
                return null;
            }
            $bytes = $response['body'];
            $type = self::remoteType($response['type'], $bytes);
        } else {
            $bytes = $this->read($path);
        }

        if ($type === null || $bytes === null || ($imageOnly && ! str_starts_with($type, 'image/'))) {
            return null;
        }

        return $this->data[$key] = $this->encode($type, $bytes, strlen($bytes));
    }

    private function cached(string $key, bool $imageOnly): ?string
    {
        $data = $this->data[$key];
        if ($data === null || ($imageOnly && ! str_starts_with($data, 'data:image/'))) {
            return null;
        }
        $this->charge(strlen($data));

        return $data;
    }

    private function encode(string $type, string $bytes, int $charged): ?string
    {
        // Leave unsupported sources alone so Native can pick a later TrueType fallback.
        if (str_starts_with($bytes, 'OTTO') || str_starts_with($bytes, 'wOFFOTTO')) {
            return null;
        }
        if ($type === 'font/woff2') {
            $bytes = $this->woff2->decode($bytes);
            $type = 'font/ttf';
        } elseif ($type === 'image/webp' || $type === 'image/avif') {
            $bytes = $this->png($bytes);
            $type = 'image/png';
        }
        if ($bytes === null) {
            return null;
        }
        $prefix = 'data:'.$type.';base64,';
        $encodedSize = strlen($prefix) + 4 * intdiv(strlen($bytes) + 2, 3);
        $this->charge(max(0, $encodedSize - $charged));

        return $prefix.base64_encode($bytes);
    }

    /** @return array{uri: UriInterface, type: string, body: string}|null */
    private function download(UriInterface $uri): ?array
    {
        // A missing local file must never become a second request to a Laravel route.
        if ($this->remote === null || $uri->getHost() === $this->page->getHost() || $uri->getScheme() !== 'https') {
            return null;
        }
        $key = (string) $uri->withFragment('');
        if (! array_key_exists($key, $this->downloads)) {
            $this->downloads[$key] = $this->remote->fetch($uri, $this->remaining, $this->page->getHost());
        }
        $response = $this->downloads[$key];
        if ($response !== null) {
            $this->charge(strlen($response['body']));
        }

        return $response;
    }

    private static function remoteType(string $type, string $bytes): ?string
    {
        // A CDN may use extensionless or signed URLs. Verify the response itself.
        $font = match (substr($bytes, 0, 4)) {
            'wOF2' => 'font/woff2',
            'wOFF' => 'font/woff',
            "\x00\x01\x00\x00" => 'font/ttf',
            default => null,
        };
        if ($font !== null) {
            return in_array($type, [$font, 'application/octet-stream', 'application/font-woff', 'application/font-woff2',
                'application/x-font-woff', 'application/x-font-woff2', 'application/x-font-ttf', 'font/otf'], true)
                ? $font : null;
        }
        if ($type === 'image/svg+xml') {
            return preg_match('~^(?:\xef\xbb\xbf)?\s*(?:<\?xml[^>]*>\s*)?(?:<!--.*?-->\s*)*<svg\b~is', $bytes)
                ? $type : null;
        }
        if (! str_starts_with($type, 'image/') || ! in_array($type, self::TYPES, true)) {
            return null;
        }

        return (@getimagesizefromstring($bytes)['mime'] ?? null) === $type ? $type : null;
    }

    private function file(UriInterface $uri, string $extension): ?string
    {
        $urlPath = rawurldecode($uri->getPath());
        if (preg_match('~[\x00-\x1f\\\\:]|/\.~', $urlPath)) {
            return null;
        }

        foreach ($this->roots as $root) {
            $prefix = rtrim(rawurldecode($root->getPath()), '/').'/';
            if ($uri->getScheme() !== $root->getScheme() || $uri->getAuthority() !== $root->getAuthority()
                || ! str_starts_with($urlPath, $prefix)) {
                continue;
            }

            $relative = substr($urlPath, strlen($prefix));
            if (strtolower(pathinfo($relative, PATHINFO_EXTENSION)) !== $extension) {
                return null;
            }

            $file = realpath(public_path($relative));
            if ($file === false || ! is_file($file) || strtolower(pathinfo($file, PATHINFO_EXTENSION)) !== $extension) {
                return null;
            }

            $public = realpath(public_path());
            if ($public !== false && str_starts_with($file, $public.DIRECTORY_SEPARATOR)) {
                return $file;
            }

            // Laravel's standard storage:link is the one public tree outside public/.
            if (str_starts_with($relative, 'storage/')) {
                $storage = realpath(storage_path('app/public'));
                if ($storage !== false && realpath(public_path('storage')) === $storage
                    && str_starts_with($file, $storage.DIRECTORY_SEPARATOR)) {
                    return $file;
                }
            }

            return null;
        }

        return null;
    }

    private function read(string $path): ?string
    {
        $this->checkSize((int) @filesize($path));
        $bytes = @file_get_contents($path, length: $this->remaining + 1);
        if ($bytes === false || $bytes === '') {
            return null;
        }
        $this->charge(strlen($bytes));

        return $bytes;
    }

    private function charge(int $bytes): void
    {
        $this->checkSize($bytes);
        $this->remaining -= $bytes;
    }

    private function checkSize(int $bytes): void
    {
        if ($bytes > $this->remaining) {
            throw new RenderException('The assets embedded for this PDF route exceed 16 MiB.');
        }
    }

    private function png(string $bytes): ?string
    {
        if (! function_exists('imagecreatefromstring') || ! function_exists('imagepng')) {
            return null;
        }
        $size = @getimagesizefromstring($bytes);
        if (! $size || $size[0] * $size[1] > 4194304 || ! in_array($size[2], [IMAGETYPE_WEBP, IMAGETYPE_AVIF], true)) {
            return null;
        }

        $image = @imagecreatefromstring($bytes);
        if (! $image) {
            return null;
        }

        imagesavealpha($image, true);
        ob_start();
        try {
            return imagepng($image) ? ob_get_contents() : null;
        } finally {
            ob_end_clean();
        }
    }
}
