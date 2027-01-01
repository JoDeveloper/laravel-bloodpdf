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

    private int $bytes = 0;

    private int $maximum;

    public function __construct(int $count = 1)
    {
        if ($count < 1) {
            throw new RenderException('BloodPDF batch output needs at least one document.');
        }

        $this->maximum = $count * (RenderLimits::MAX_PDF_BYTES + 4);
        $this->stream = new SplTempFileObject(1_048_576);
    }

    public function __invoke(string $type, string $data): void
    {
        if ($type === Process::ERR) {
            $remaining = RenderLimits::MAX_DIAGNOSTIC_BYTES - strlen($this->error);
            if ($remaining > 0) {
                $this->error .= substr($data, 0, $remaining);
            }
        } elseif ($this->bytes + strlen($data) > $this->maximum) {
            throw new RenderException('BloodPDF returned more than the allowed batch PDF output.');
        } elseif ($this->stream->fwrite($data) !== strlen($data)) {
            throw new RenderException('Unable to buffer BloodPDF batch output.');
        } else {
            $this->bytes += strlen($data);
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
            if ($length < 1) {
                throw new RenderException('Incomplete BloodPDF batch response.');
            }
            if ($length > RenderLimits::MAX_PDF_BYTES) {
                throw new RenderException('BloodPDF returned an oversized PDF document.');
            }
            if ($length > $remaining || strlen($pdf = $this->stream->fread($length)) !== $length) {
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
