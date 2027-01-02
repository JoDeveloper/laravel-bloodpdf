<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Charts;

use Illuminate\Contracts\Config\Repository;
use Illuminate\Support\HtmlString;
use InvalidArgumentException;
use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\NativeRuntime;
use JoDeveloper\LaravelPdf\RenderException;
use Symfony\Component\Process\Exception\ProcessTimedOutException;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;
use Throwable;

/** The original chart API, now backed by the same Blood worker as the PDF renderer. */
final class ECharts
{
    private const MAX_PAYLOAD_BYTES = 1_048_576;

    private const CACHE_ENTRIES = 16;

    private const CACHE_BYTES = 2 * 1024 * 1024;

    /** @var array<string, string> */
    private static array $cache = [];

    private static int $cachedBytes = 0;

    public function __construct(
        private readonly Repository $config,
        private readonly ChartRegistry $charts = new ChartRegistry,
    ) {}

    public static function defaultBinary(): string
    {
        return BundledBinaries::charts()
            ?? throw new RenderException('No bundled chart renderer is available for this platform. Set BLOODPDF_BINARY to a compatible executable.');
    }

    public function render(array $option, int $width, int $height): HtmlString
    {
        if ($width < 1 || $width > 4096 || $height < 1 || $height > 4096) {
            throw new InvalidArgumentException('Chart dimensions must be between 1 and 4096 pixels.');
        }

        if (! class_exists(\DOMDocument::class)) {
            throw new RenderException('Enable the PHP DOM extension to render charts.');
        }

        $this->validateData($option);
        $this->encode($option, $width, $height);
        $plugins = null;
        if ($this->charts->plugins() !== [] && (isset($option['type']) || isset($option['data']['datasets']))) {
            $plugins = new ChartPlugins($this->charts->plugins(), $option, $width, $height);
            $chart = $plugins->update($option);
            $this->validateData($chart);
            $this->encode($chart, $width, $height);
            $option = $chart;
            if (is_array($option['options']['plugins'] ?? null)) {
                $option['options']['plugins'] = array_diff_key($option['options']['plugins'], $this->charts->plugins());
            }
        }
        $type = $option['type'] ?? null;
        $controller = is_string($type) ? $this->charts->controller($type) : null;
        if ($controller !== null) {
            $option = $controller($option, $width, $height);
            if (! is_array($option)) {
                throw new InvalidArgumentException('A chart controller must return a chart configuration or drawing array.');
            }
            $this->validateData($option);
            $this->encode($option, $width, $height);
            if (array_key_exists('drawing', $option)) {
                ChartOptions::check($option, ['drawing' => 'list'], 'controller');
                $option = ['series' => [['type' => 'custom', 'drawing' => $option['drawing']]]];
            }
        }
        if (array_key_exists('type', $option) || isset($option['data']['datasets'])) {
            $option = ChartJs::normalize($option, $width, $height, $this->charts);
        }
        ChartOptions::validate($option);
        if ($plugins !== null) {
            $layers = $plugins->draw($chart);
            $this->validateData($layers);
            foreach ($layers as $hook => $commands) {
                ChartDrawing::validate($commands, $hook);
                $option[$hook] = $commands;
            }
        }
        ChartPaint::compile($option, $width, $height);
        // PHP encodes an empty map as []. These two maps enable drawing by their presence.
        if (($option['legend'] ?? null) === []) {
            $option['legend'] = ['show' => true];
        }
        foreach ($option['series'] as $i => $series) {
            if (($series['areaStyle'] ?? null) === []) {
                $option['series'][$i]['areaStyle'] = ['opacity' => 0.3];
            }
        }
        $payload = $this->encode($option, $width, $height);

        $timeout = $this->config->get('bloodpdf.charts.timeout', 5);
        $timeout = is_numeric($timeout) && (float) $timeout > 0 ? (float) $timeout : 5.0;

        $svg = trim($this->renderSvg($payload, $timeout));

        $images = [];
        foreach ($option['paints'] ?? [] as $paint) {
            if (isset($paint['image'])) {
                $images[$paint['id']] = $paint['image'];
            }
        }
        if (! $this->isSaneSvg($svg, $width, $height, $images)) {
            throw new RenderException('The chart renderer returned invalid SVG.');
        }

        return new HtmlString($svg);
    }

    private function renderSvg(string $payload, float $timeout): string
    {
        if (! NativeRuntime::allowsProcesses()) {
            return $this->cachedSvg($payload, 'php', static fn (): string => NativeRuntime::renderChart($payload, $timeout));
        }

        $binary = $this->config->get('bloodpdf.binary');
        if ($binary === null || $binary === 'bloodpdf') {
            $binary = BundledBinaries::charts();
            if (! NativeRuntime::canExecute($binary)) {
                return $this->cachedSvg($payload, 'php', static fn (): string => NativeRuntime::renderChart($payload, $timeout));
            }
        } else {
            if (! is_string($binary) || trim($binary) === '') {
                throw new RenderException('Check the configured BLOODPDF_BINARY path.');
            }
            $binary = is_file($binary) ? $binary : (new ExecutableFinder)->find($binary);
            if (! NativeRuntime::canExecute($binary)) {
                throw new RenderException('The chart renderer is unavailable. Set BLOODPDF_BINARY to a compatible executable.');
            }
        }

        // shortcut: binary path, size and mtime key the cache; a same-size same-timestamp replacement keeps the old SVG.
        $renderer = 'binary:'.$binary.':'.(@filesize($binary) ?: 0).':'.(@filemtime($binary) ?: 0);

        return $this->cachedSvg($payload, $renderer, function () use ($binary, $payload, $timeout): string {
            try {
                $process = new Process([$binary, '--chart']);
                $process->setInput($payload)->setTimeout($timeout)->run();
                if (! $process->isSuccessful()) {
                    throw new RenderException('The chart renderer failed.');
                }

                return $process->getOutput();
            } catch (RenderException $exception) {
                throw $exception;
            } catch (ProcessTimedOutException) {
                throw new RenderException('The chart renderer timed out.');
            } catch (Throwable) {
                throw new RenderException('The chart renderer is unavailable.');
            }
        });
    }

    private function cachedSvg(string $payload, string $renderer, callable $render): string
    {
        $key = hash('sha256', $renderer."\0".$payload);
        if (isset(self::$cache[$key])) {
            return self::$cache[$key];
        }

        $svg = $render();
        $size = strlen($svg);
        if ($size <= self::CACHE_BYTES) {
            while (self::$cache !== [] && (count(self::$cache) >= self::CACHE_ENTRIES || self::$cachedBytes + $size > self::CACHE_BYTES)) {
                $oldest = array_key_first(self::$cache);
                self::$cachedBytes -= strlen(self::$cache[$oldest]);
                unset(self::$cache[$oldest]);
            }
            self::$cache[$key] = $svg;
            self::$cachedBytes += $size;
        }

        return $svg;
    }

    private function encode(array $option, int $width, int $height): string
    {
        try {
            $payload = json_encode(
                compact('width', 'height', 'option'),
                JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE,
            );
        } catch (\JsonException) {
            throw new InvalidArgumentException('Chart options must contain valid JSON data.');
        }
        if (strlen($payload) > self::MAX_PAYLOAD_BYTES) {
            throw new InvalidArgumentException('Chart options exceed the 1 MiB limit.');
        }

        return $payload;
    }

    private function validateData(mixed $value, int $depth = 0): void
    {
        if ($depth > 64) {
            throw new InvalidArgumentException('Chart options are nested too deeply.');
        }
        if (! is_array($value)) {
            if (is_object($value) || is_resource($value) || is_float($value) && ! is_finite($value)) {
                throw new InvalidArgumentException('Chart options must contain JSON data only.');
            }

            return;
        }

        foreach ($value as $key => $item) {
            if (is_string($key) && in_array(strtolower($key), ['__proto__', 'prototype', 'constructor'], true)) {
                throw new InvalidArgumentException('Chart options contain an unsupported key.');
            }
            $this->validateData($item, $depth + 1);
        }
    }

    private function isSaneSvg(string $svg, int $width, int $height, array $images): bool
    {
        if ($svg === '' || strlen($svg) > 16_777_216 || stripos($svg, '<!doctype') !== false) {
            return false;
        }

        $previousUseErrors = libxml_use_internal_errors(true);
        $document = new \DOMDocument;
        try {
            if (! $document->loadXML($svg, LIBXML_NONET | LIBXML_NOBLANKS) || $document->doctype !== null) {
                return false;
            }
        } catch (Throwable) {
            return false;
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousUseErrors);
        }

        $root = $document->documentElement;
        if ($root === null || strtolower($root->localName) !== 'svg'
            || ! $this->matchesDimension($root->getAttribute('width'), $width)
            || ! $this->matchesDimension($root->getAttribute('height'), $height)) {
            return false;
        }
        if ((new \DOMXPath($document))->query('//processing-instruction()')->length > 0) {
            return false;
        }

        foreach ($document->getElementsByTagName('*') as $element) {
            if (in_array(strtolower($element->localName), ['script', 'foreignobject'], true)) {
                return false;
            }
            $isImage = strtolower($element->localName) === 'image';
            if ($isImage) {
                // Only a single exact copy of a validated tile is allowed in its own pattern.
                $pattern = $element->parentNode;
                if (! $pattern instanceof \DOMElement || $pattern->localName !== 'pattern' || $element->hasChildNodes()) {
                    return false;
                }
                $id = $pattern->getAttribute('id');
                if (! isset($images[$id]) || $element->getAttribute('href') !== $images[$id]) {
                    return false;
                }
                unset($images[$id]);
            }
            if (strtolower($element->localName) === 'style'
                && (stripos($element->textContent, '@import') !== false || ! $this->hasOnlyLocalReferences($element->textContent))) {
                return false;
            }
            foreach ($element->attributes as $attribute) {
                if ($isImage) {
                    if ($attribute->nodeName === 'href') {
                        continue;
                    }
                    if (! in_array($attribute->nodeName, ['width', 'height', 'preserveAspectRatio'], true)) {
                        return false;
                    }
                }
                $name = strtolower($attribute->localName);
                $value = trim($attribute->value);
                if (str_starts_with($name, 'on') || in_array($name, ['href', 'src'], true) && ! str_starts_with($value, '#')) {
                    return false;
                }
                if (! $this->hasOnlyLocalReferences($value)) {
                    return false;
                }
            }
        }

        return $images === [];
    }

    private function matchesDimension(string $value, int $expected): bool
    {
        return preg_match('/^'.preg_quote((string) $expected, '/').'(?:px)?$/', trim($value)) === 1;
    }

    private function hasOnlyLocalReferences(string $value): bool
    {
        if (! preg_match_all('/url\(\s*([^)]+)\)/i', $value, $references)) {
            return true;
        }

        foreach ($references[1] as $reference) {
            $reference = trim($reference, " \t\n\r\0\x0B\"'");
            if (! str_starts_with($reference, '#')) {
                return false;
            }
        }

        return true;
    }
}
