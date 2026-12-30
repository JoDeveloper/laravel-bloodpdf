<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf;

use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\HeaderUtils;

final class PdfDocument implements Responsable
{
    private ?string $disk = null;

    public function __construct(
        private readonly Renderer $renderer,
        private readonly string $source,
        private readonly bool $isUrl,
        private Mode $mode,
        private RenderOptions $options,
    ) {}

    public function __clone(): void
    {
        $this->options = clone $this->options;
    }

    public function mode(Mode $mode): self
    {
        $this->mode = $mode;

        return $this;
    }

    public function native(): self
    {
        return $this->mode(Mode::Native);
    }

    public function browser(): self
    {
        return $this->mode(Mode::Browser);
    }

    public function exact(): self
    {
        return $this->mode(Mode::Exact);
    }

    public function format(string $format): self
    {
        $this->options->format = $format;
        $this->options->paperSize = null;

        return $this;
    }

    public function paperSize(float $width, float $height, string $unit = 'mm'): self
    {
        $this->options->paperSize = compact('width', 'height', 'unit');
        $this->options->format = null;

        return $this;
    }

    public function landscape(bool $enabled = true): self
    {
        $this->options->landscape = $enabled;

        return $this;
    }

    public function preferCssPageSize(bool $prefer = true): self
    {
        $this->options->preferCssPageSize = $prefer;

        return $this;
    }

    public function margins(float $top = 0, float $right = 0, float $bottom = 0, float $left = 0, string $unit = 'mm'): self
    {
        $this->options->margins = compact('top', 'right', 'bottom', 'left', 'unit');

        return $this;
    }

    public function margin(float $value, string $unit = 'mm'): self
    {
        return $this->margins($value, $value, $value, $value, $unit);
    }

    public function headerHtml(string $html): self
    {
        $this->options->headerHtml = $html;

        return $this;
    }

    public function footerHtml(string $html): self
    {
        $this->options->footerHtml = $html;

        return $this;
    }

    public function headerView(string $view, array $data = []): self
    {
        return $this->headerHtml(app('view')->make($view, $data)->render());
    }

    public function footerView(string $view, array $data = []): self
    {
        return $this->footerHtml(app('view')->make($view, $data)->render());
    }

    public function viewport(int $width, int $height): self
    {
        $this->options->width = $width;
        $this->options->height = $height;

        return $this;
    }

    public function fullPage(bool $enabled = true): self
    {
        $this->options->fullPage = $enabled;

        return $this;
    }

    /** Readiness timeout is in milliseconds, as in Spatie Laravel PDF. */
    public function waitUntilReady(string $expression = 'window.pdfReady === true', int $timeout = 30000): self
    {
        $this->options->waitForReady = $expression;
        $this->options->waitTimeout = $timeout;

        return $this;
    }

    public function font(string $family, string $path): self
    {
        $this->options->fonts[] = compact('family', 'path');

        return $this;
    }

    public function output(): string
    {
        return $this->renderer->render($this->source, $this->isUrl, $this->mode, $this->options);
    }

    public function disk(string $name): self
    {
        $this->disk = $name;

        return $this;
    }

    public function save(string $path): self
    {
        $bytes = $this->output();
        $saved = $this->disk === null
            ? file_put_contents($path, $bytes, LOCK_EX) === strlen($bytes)
            : Storage::disk($this->disk)->put($path, $bytes);

        if (! $saved) {
            throw new RenderException('Could not save the PDF.');
        }

        return $this;
    }

    public function download(string $filename = 'document.pdf'): Response
    {
        return $this->response('attachment', $filename);
    }

    public function inline(string $filename = 'document.pdf'): Response
    {
        return $this->response('inline', $filename);
    }

    public function toResponse($request): Response
    {
        return $this->inline();
    }

    private function response(string $disposition, string $filename): Response
    {
        if ($filename === '' || preg_match('/[\\x00-\\x1F\\x7F]/', $filename)) {
            throw new InvalidArgumentException('Invalid PDF filename.');
        }

        $fallback = str_replace('%', '', Str::ascii($filename)) ?: 'document.pdf';
        $header = HeaderUtils::makeDisposition($disposition, $filename, $fallback);

        return new Response($this->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => $header,
        ]);
    }
}
