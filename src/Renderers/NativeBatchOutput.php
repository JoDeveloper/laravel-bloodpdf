<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Renderers;

use Generator;
use JoDeveloper\LaravelPdf\RenderException;
use SplTempFileObject;
use Symfony\Component\Process\Process;

/** @internal Buffer a completed worker run without loading all its PDFs into PHP memory. */
final class NativeBatchOutput
{
    private SplTempFileObject $stream;

    private string $error = '';

    public function __construct()
    {
        $this->stream = new SplTempFileObject(1_048_576);
    }

    public function __invoke(string $type, string $data): void
    {
        if ($type === Process::ERR) {
            $this->error .= $data;
        } elseif ($this->stream->fwrite($data) !== strlen($data)) {
            throw new RenderException('Unable to buffer BloodPDF batch output.');
        }
    }

    public function error(): string
    {
        return trim($this->error);
    }

    /** @return Generator<int, string> */
    public function frames(int $count): Generator
    {
        $remaining = $this->stream->ftell();
        $this->stream->rewind();
        for ($i = 0; $i < $count; $i++) {
            if ($remaining < 4 || strlen($header = $this->stream->fread(4)) !== 4) {
                throw new RenderException('Missing BloodPDF batch response.');
            }
            $length = unpack('N', $header)[1];
            $remaining -= 4;
            if ($length < 1 || $length > $remaining || strlen($pdf = $this->stream->fread($length)) !== $length) {
                throw new RenderException('Incomplete BloodPDF batch response.');
            }
            $remaining -= $length;
            yield $pdf;
        }
        if ($remaining !== 0) {
            throw new RenderException('Unexpected data after BloodPDF batch response.');
        }
    }
}
