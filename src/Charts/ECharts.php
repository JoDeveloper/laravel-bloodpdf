<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Charts;

use Illuminate\Contracts\Config\Repository;
use Illuminate\Support\HtmlString;
use InvalidArgumentException;
use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\RenderException;
use Symfony\Component\Process\Exception\ProcessTimedOutException;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;
use Throwable;

/** Renders trusted, data-only ECharts options with the bundled helper. */
final class ECharts
{
    private const MAX_PAYLOAD_BYTES = 1_048_576;

    public function __construct(private readonly Repository $config) {}

    public static function defaultBinary(): string
    {
        return BundledBinaries::charts()
            ?? throw new RenderException('No bundled chart renderer is available for this platform. Set BLOODPDF_CHARTS_BINARY to a compatible executable.');
    }

    public function render(array $option, int $width, int $height): HtmlString
    {
        if ($width < 1 || $width > 4096 || $height < 1 || $height > 4096) {
            throw new InvalidArgumentException('Chart dimensions must be between 1 and 4096 pixels.');
        }

        if (! class_exists(\DOMDocument::class)) {
            throw new RenderException('Enable the PHP DOM extension to render charts.');
        }

        $this->validateOption($option);
        try {
            $payload = json_encode(
                ['width' => $width, 'height' => $height, 'option' => $option],
                JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE,
            );
        } catch (Throwable) {
            throw new InvalidArgumentException('Chart options must contain valid JSON data.');
        }
        if (strlen($payload) > self::MAX_PAYLOAD_BYTES) {
            throw new InvalidArgumentException('Chart options exceed the 1 MiB limit.');
        }

        $binary = $this->config->get('bloodpdf.charts.binary');
        $binary = is_string($binary) && trim($binary) !== '' ? $binary : self::defaultBinary();
        $resolvedBinary = is_file($binary) ? $binary : (new ExecutableFinder)->find($binary);
        if ($resolvedBinary === null || ! is_executable($resolvedBinary)) {
            throw new RenderException('The chart renderer is unavailable. Set BLOODPDF_CHARTS_BINARY to a compatible executable.');
        }
        $timeout = $this->config->get('bloodpdf.charts.timeout', 5);
        $timeout = is_numeric($timeout) && (float) $timeout > 0 ? (float) $timeout : 5.0;

        try {
            $process = new Process([$resolvedBinary]);
            $process->setInput($payload)->setTimeout($timeout)->run();
            if (! $process->isSuccessful()) {
                throw new RenderException('The chart renderer failed.');
            }
            $svg = trim($process->getOutput());
        } catch (RenderException $exception) {
            throw $exception;
        } catch (ProcessTimedOutException) {
            throw new RenderException('The chart renderer timed out.');
        } catch (Throwable) {
            throw new RenderException('The chart renderer is unavailable.');
        }

        if (! $this->isSaneSvg($svg, $width, $height)) {
            throw new RenderException('The chart renderer returned invalid SVG.');
        }

        return new HtmlString($svg);
    }

    private function validateOption(array $option): void
    {
        if (! isset($option['series']) || ! is_array($option['series']) || ! array_is_list($option['series']) || $option['series'] === []) {
            throw new InvalidArgumentException('Chart options must include a non-empty series list.');
        }

        foreach ($option['series'] as $series) {
            if (! is_array($series) || ! in_array($series['type'] ?? null, ['bar', 'line', 'pie'], true)) {
                throw new InvalidArgumentException('Only bar, line and pie chart series are supported.');
            }
        }
        $this->validateData($option);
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

    private function isSaneSvg(string $svg, int $width, int $height): bool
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
            if (in_array(strtolower($element->localName), ['script', 'foreignobject', 'image'], true)) {
                return false;
            }
            if (strtolower($element->localName) === 'style'
                && (stripos($element->textContent, '@import') !== false || ! $this->hasOnlyLocalReferences($element->textContent))) {
                return false;
            }
            foreach ($element->attributes as $attribute) {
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

        return true;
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
