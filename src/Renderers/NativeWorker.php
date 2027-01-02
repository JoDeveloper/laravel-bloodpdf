<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Renderers;

use JoDeveloper\LaravelPdf\RenderException;
use Throwable;

/** @internal One bounded, synchronous batch per Laravel scope. */
final class NativeWorker
{
    public const MAX_DOCUMENTS = 32;

    public const MAX_BYTES = 2_097_152;

    /** @var resource|null */
    private $process = null;

    /** @var array<int, resource> */
    private array $pipes = [];

    private array $arguments = [];

    private string $prefix = '';

    private string $fonts = '';

    private int $owner = 0;

    private int $documents = 0;

    private int $bytes = 0;

    private bool $busy = false;

    /** @param list<string> $arguments */
    public static function supports(array $arguments, string $html, string $prefix = ''): bool
    {
        // Windows cannot select on proc_open pipes. Full-layout documents are
        // reusable only when every frame index in the worker is marked.
        return PHP_OS_FAMILY !== 'Windows' && function_exists('stream_select')
            && function_exists('stream_set_blocking') && function_exists('getmypid')
            && strlen($prefix) + strlen($html) <= self::MAX_BYTES
            && (! in_array('--full-layout', $arguments, true) || self::allFramesFullLayout($arguments));
    }

    /** @param list<string> $arguments */
    private static function allFramesFullLayout(array $arguments): bool
    {
        $marked = [];
        foreach ($arguments as $index => $argument) {
            if ($argument === '--full-layout' && isset($arguments[$index + 1]) && ctype_digit($arguments[$index + 1])) {
                $marked[(int) $arguments[$index + 1]] = true;
            }
        }
        for ($frame = 0; $frame < self::MAX_DOCUMENTS; $frame++) {
            if (! isset($marked[$frame])) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param  list<string>  $arguments
     * @return array{string, string, int}|null PDF, warnings and frame index, or null if already in use
     */
    public function render(array $arguments, string $html, int $timeout, string $prefix = ''): ?array
    {
        if ($this->busy) {
            return null;
        }
        $this->busy = true;
        try {
            $deadline = hrtime(true) + $timeout * 1_000_000_000;
            $fonts = self::fontStamps($arguments);
            if ($this->process === null || $this->owner !== getmypid() || $this->arguments !== $arguments
                || $this->prefix !== $prefix || $this->fonts !== $fonts
                || $this->bytes + strlen($html) > self::MAX_BYTES || ! proc_get_status($this->process)['running']) {
                $this->close();
                $this->start($arguments, $prefix, $fonts, $deadline);
            }

            $this->write(pack('N', strlen($html)).$html, $deadline);
            $size = unpack('N', $this->read(4, $deadline))[1];
            if ($size < 1 || $size > RenderLimits::MAX_PDF_BYTES) {
                throw new RenderException('BloodPDF returned an oversized PDF document.');
            }
            $pdf = $this->read($size, $deadline);
            // The bundled worker writes at most three short warning lines before
            // the PDF header. No other document is in flight on these pipes.
            $stderr = $this->readDiagnostic();
            if ($stderr === false || ! str_starts_with($pdf, '%PDF-') || ! str_contains($pdf, '%%EOF')) {
                throw new RenderException('BloodPDF returned an invalid or incomplete PDF document.');
            }
            $index = $this->documents++;
            $this->bytes += strlen($html);
            if ($this->documents >= self::MAX_DOCUMENTS || $this->bytes >= self::MAX_BYTES) {
                $this->close();
            }

            return [$pdf, $stderr, $index];
        } catch (Throwable $e) {
            $this->close(force: true);
            throw $e instanceof RenderException ? $e : new RenderException('BloodPDF worker failed: '.$e->getMessage(), 0, $e);
        } finally {
            $this->busy = false;
        }
    }

    /**
     * One stamp per registered font file, so a worker restarts when a file changes.
     *
     * @param  list<string>  $arguments
     */
    private static function fontStamps(array $arguments): string
    {
        $stamps = '';
        foreach ($arguments as $index => $argument) {
            if ($argument !== '--font' || ! isset($arguments[$index + 1])) {
                continue;
            }
            $path = explode('=', $arguments[$index + 1], 2)[1] ?? '';
            clearstatcache(true, $path);
            $stamps .= "\0".@filemtime($path).':'.@filesize($path);
        }

        return $stamps;
    }

    private function start(array $arguments, string $prefix, string $fonts, int $deadline): void
    {
        $this->owner = getmypid();
        $this->arguments = $arguments;
        $this->prefix = $prefix;
        $this->fonts = $fonts;
        $this->documents = 0;
        $this->bytes = strlen($prefix);
        $this->process = @proc_open([...$arguments, '--batch', '1'], [['pipe', 'r'], ['pipe', 'w'], ['pipe', 'w']], $this->pipes);
        if (! is_resource($this->process)) {
            throw new RenderException('Unable to start the BloodPDF worker.');
        }
        foreach ($this->pipes as $pipe) {
            if (! stream_set_blocking($pipe, false)) {
                throw new RenderException('Unable to configure BloodPDF worker pipes.');
            }
        }
        if ($prefix !== '') {
            $this->write($prefix, $deadline);
        }
    }

    private function write(string $input, int $deadline): void
    {
        $offset = 0;
        while ($offset < strlen($input)) {
            $this->wait(true, $deadline);
            $written = @fwrite($this->pipes[0], substr($input, $offset, 65536));
            if (! $written) {
                throw new RenderException('Unable to send HTML to the BloodPDF worker.');
            }
            $offset += $written;
        }
    }

    private function read(int $length, int $deadline): string
    {
        $buffer = '';
        while (strlen($buffer) < $length) {
            $this->wait(false, $deadline);
            $chunk = fread($this->pipes[1], min(65536, $length - strlen($buffer)));
            if ($chunk === false || $chunk === '') {
                $error = $this->readDiagnostic();
                throw new RenderException('BloodPDF rendering failed: '.($error ?: 'incomplete worker response'));
            }
            $buffer .= $chunk;
        }

        return $buffer;
    }

    private function readDiagnostic(): string
    {
        $buffer = '';
        while (is_resource($this->pipes[2]) && ! feof($this->pipes[2])) {
            $chunk = @fread($this->pipes[2], 8192);
            if ($chunk === false || $chunk === '') {
                break;
            }
            if (strlen($buffer) + strlen($chunk) > RenderLimits::MAX_DIAGNOSTIC_BYTES) {
                throw new RenderException('BloodPDF worker returned excessive diagnostic output.');
            }
            $buffer .= $chunk;
        }

        return trim($buffer);
    }

    private function wait(bool $writing, int $deadline): void
    {
        $read = $writing ? [] : [$this->pipes[1]];
        $write = $writing ? [$this->pipes[0]] : [];
        $except = [];
        $micros = max(0, intdiv($deadline - hrtime(true), 1000));
        $ready = $micros > 0 ? @stream_select($read, $write, $except, intdiv($micros, 1_000_000), $micros % 1_000_000) : 0;
        if ($ready === false) {
            throw new RenderException('Unable to wait for the BloodPDF worker.');
        }
        if ($ready === 0) {
            throw new RenderException('BloodPDF worker timed out.');
        }
    }

    public function __destruct()
    {
        $this->close();
    }

    private function close(bool $force = false): void
    {
        if (is_resource($this->process)) {
            foreach ($this->pipes as $pipe) {
                fclose($pipe);
            }
            if ($this->owner === getmypid() && proc_get_status($this->process)['running']) {
                proc_terminate($this->process, $force ? 9 : 15);
            }
            proc_close($this->process);
        }
        $this->process = null;
        $this->pipes = [];
    }
}
