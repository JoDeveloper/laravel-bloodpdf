<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf;

use JoDeveloper\LaravelPdf\Generated\Engine;
use JoDeveloper\LaravelPdf\Renderers\RenderLimits;
use Throwable;

/** @internal Select the runtime before rendering. Never retry a failed render on a different engine. */
final class NativeRuntime
{
    public static function allowsProcesses(): bool
    {
        if (function_exists('app') && app()->bound('config') && config('bloodpdf.runtime') === 'php') {
            return false;
        }

        return function_exists('proc_open') && function_exists('proc_get_status')
            && function_exists('proc_terminate') && function_exists('proc_close')
            && function_exists('is_executable');
    }

    public static function canExecute(?string $binary): bool
    {
        return $binary !== null && self::allowsProcesses() && is_executable($binary);
    }

    public static function renderChart(string $payload, float $timeout): string
    {
        return self::run($timeout, static function (self $engine) use ($payload): string {
            $size = $engine->call('chart', ...$engine->input($payload));

            return $engine->output($size, 16_777_216)[0];
        });
    }

    /**
     * @param  list<array{family: string, path: string}>  $fonts
     * @return array{string, list<string>}
     */
    public static function renderPdf(string $html, RenderOptions $options, ?string $paper, ?string $margin, array $fonts, int $timeout): array
    {
        return self::run($timeout, static function (self $engine) use ($html, $options, $paper, $margin, $fonts): array {
            $flags = (int) $options->tagged
                | ($options->landscape && $options->paperSize === null ? 2 : 0)
                | ($options->preferCssPageSize === false ? 4 : 0)
                | ($options->precisePaperSize ? 8 : 0);

            $settings = [
                ...$engine->input($paper ?? ''),
                ...$engine->input($margin ?? ''),
                ...$engine->input($options->headerHtml ?? ''),
                ...$engine->input($options->footerHtml ?? ''),
                $flags,
                $options->scale === null ? 1.0 : (float) sprintf('%.8F', $options->scale),
            ];
            if ($engine->call('configure', ...$settings) !== 0) {
                throw new RenderException('Invalid BloodPDF print settings.');
            }

            if ($options->pdfStandard !== null || $options->lang !== null || $options->title !== null
                || $options->author !== null || $options->creationDate !== null) {
                $document = [
                    ...$engine->input($options->pdfStandard ?? ''),
                    ...$engine->input($options->lang ?? ''),
                    ...$engine->input($options->title ?? ''),
                    ...$engine->input($options->author ?? ''),
                    ...$engine->input($options->creationDate ?? ''),
                ];
                if ($engine->call('configure_document', ...$document) !== 0) {
                    throw new RenderException('Invalid BloodPDF document settings.');
                }
            }

            foreach ($options->attachments as $attachment) {
                if ($engine->call(
                    'attach',
                    ...$engine->input($attachment['name']),
                    ...$engine->input($attachment['mime']),
                    ...$engine->input($attachment['relationship']),
                    ...$engine->input($attachment['description']),
                    ...$engine->input($attachment['bytes']),
                ) !== 0) {
                    throw new RenderException('Could not attach the file to the PDF.');
                }
            }

            foreach ($fonts as ['family' => $family, 'path' => $path]) {
                // Never let an explicitly registered font open a PHP stream wrapper.
                if (str_contains($path, '://') || ! is_file($path) || ! is_readable($path)) {
                    throw new RenderException('BloodPDF could not read the local font file.');
                }
                $bytes = @file_get_contents($path, length: 12_582_913);
                if (! is_string($bytes) || $bytes === '' || strlen($bytes) > 12_582_912) {
                    throw new RenderException('The PHP renderer needs a nonempty local font up to 12 MiB.');
                }
                if ($engine->call('font', ...$engine->input($family.'='.$path), ...$engine->input($bytes)) !== 0) {
                    throw new RenderException('Could not register a font with the PHP renderer.');
                }
                unset($bytes);
            }

            $size = $engine->call('pdf', ...$engine->input($html));

            return $engine->output($size, RenderLimits::MAX_PDF_BYTES);
        });
    }

    private function __construct(private readonly int $handle) {}

    private static function run(float $timeout, callable $render): mixed
    {
        if (PHP_INT_SIZE < 8) {
            throw new RenderException('The in-process BloodPDF renderer needs 64-bit PHP.');
        }
        require_once __DIR__.'/../resources/php/engine/runtime.php';

        if (isset($GLOBALS['__bloodpdfEngineM'])) {
            throw new RenderException('A PHP render is already in progress.');
        }

        try {
            Engine\__init($timeout);
            Engine\__invoke('__wasm_call_ctors');
            $handle = Engine\__invoke('create');
            if (! $handle) {
                throw new RenderException('Could not initialize the PHP renderer.');
            }
            $result = $render(new self($handle));
            Engine\__deadline();

            return $result;
        } catch (RenderException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            throw new RenderException('BloodPDF PHP rendering failed. '.$exception->getMessage(), 0, $exception);
        } finally {
            // A queue worker may handle documents for different users in the same process.
            Engine\__reset();
        }
    }

    private function call(string $name, int|float ...$arguments): int
    {
        return Engine\__invoke($name, $this->handle, ...$arguments);
    }

    private function allocate(int $size): int
    {
        if ($size > 64 * 1024 * 1024 || ! ($offset = Engine\__invoke('blood_alloc', max(1, $size), 16))) {
            throw new RenderException('Insufficient memory for the PHP renderer.');
        }

        return $offset;
    }

    /** @return array{int, int} */
    private function input(string $bytes): array
    {
        $size = strlen($bytes);
        if ($size === 0) {
            return [0, 0];
        }
        $offset = $this->allocate($size);
        Engine\__mem_write($offset, $bytes);

        return [$offset, $size];
    }

    /** @return array{string, list<string>} */
    private function output(int $size, int $limit): array
    {
        if ($size < 1 || $size > $limit) {
            throw new RenderException('BloodPDF returned empty or oversized output.');
        }
        $offset = $this->allocate($size);
        $flags = $this->call('copy_output', $offset, $size);
        if ($flags < 0 || $flags > 7) {
            throw new RenderException('BloodPDF could not copy the rendered document.');
        }

        $warnings = [];
        foreach ([1 => 'image-unresolved', 2 => 'background-unresolved', 4 => 'image-decode'] as $bit => $reason) {
            if ($flags & $bit) {
                $warnings[] = $reason;
            }
        }

        return [Engine\__mem_read($offset, $size), $warnings];
    }
}
