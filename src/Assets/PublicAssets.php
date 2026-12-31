<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Assets;

use GuzzleHttp\Psr7\Uri;
use GuzzleHttp\Psr7\UriResolver;
use InvalidArgumentException;
use JoDeveloper\LaravelPdf\RenderException;
use Psr\Http\Message\UriInterface;

/** @internal A URL maps to a public file or nothing. Never pass a URL to a stream wrapper. */
final class PublicAssets
{
    private const TYPES = [
        'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
        'gif' => 'image/gif', 'bmp' => 'image/bmp', 'svg' => 'image/svg+xml',
        'ttf' => 'font/ttf', 'otf' => 'font/otf', 'woff' => 'font/woff',
        'webp' => 'image/webp', 'avif' => 'image/avif',
    ];

    // Count repeated references too, since each copy travels to the worker.
    private int $remaining = 16 * 1024 * 1024;

    private array $data = [];

    private array $roots;

    public function __construct(UriInterface $page)
    {
        $this->roots = [UriResolver::resolve($page, new Uri(asset(''))), $page->withPath('/')];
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

    public function stylesheet(UriInterface $uri): ?string
    {
        $path = $this->file($uri, 'css');

        return $path === null ? null : $this->read($path);
    }

    public function data(UriInterface $base, string $url, bool $imageOnly = false): ?string
    {
        $uri = self::resolve($base, $url);
        if ($uri === null) {
            return null;
        }

        $extension = strtolower(pathinfo(rawurldecode($uri->getPath()), PATHINFO_EXTENSION));
        $type = self::TYPES[$extension] ?? null;
        if ($type === null || ($imageOnly && ! str_starts_with($type, 'image/'))) {
            return null;
        }

        $path = $this->file($uri, $extension);
        if ($path === null) {
            return null;
        }

        if (! isset($this->data[$path])) {
            $bytes = $this->read($path);
            if ($bytes === null) {
                return null;
            }
            $sourceSize = strlen($bytes);
            // Leave CFF sources alone so Native can pick a later TrueType fallback.
            if (str_starts_with($bytes, 'OTTO') || str_starts_with($bytes, 'wOFFOTTO')) {
                return null;
            }

            if ($extension === 'webp' || $extension === 'avif') {
                $bytes = $this->png($bytes);
                if ($bytes === null) {
                    return null;
                }
                $type = 'image/png';
            }
            $prefix = 'data:'.$type.';base64,';
            $encodedSize = strlen($prefix) + 4 * intdiv(strlen($bytes) + 2, 3);
            $this->charge(max(0, $encodedSize - $sourceSize));
            $this->data[$path] = $prefix.base64_encode($bytes);
        } else {
            $this->charge(strlen($this->data[$path]));
        }

        return $this->data[$path];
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
