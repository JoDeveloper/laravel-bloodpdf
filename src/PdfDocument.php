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
        private RenderOptions $options,
    ) {}

    public function __clone(): void
    {
        $this->options = clone $this->options;
    }

    public function native(): self
    {
        return $this;
    }

    public function format(string $format): self
    {
        $this->options->format = $format;
        $this->options->paperSize = null;

        return $this;
    }

    /** Accept a pair such as "4in 6in" or two numbers in a shared unit. */
    public function paperSize(float|string $width, ?float $height = null, ?string $unit = null): self
    {
        if (is_string($width) && $height === null && $unit === null) {
            $this->options->paperSize = RenderOptions::parsePaperSize($width);
        } elseif (is_numeric($width) && $height !== null) {
            $this->options->paperSize = ['width' => (float) $width, 'height' => $height, 'unit' => $unit ?? 'mm'];
        } else {
            throw new InvalidArgumentException('Pass two numbers and an optional unit, or one paper size such as "4in 6in".');
        }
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

    /** Preserve fractional PDF points for labels and other measured stock. */
    public function precisePaperSize(bool $enabled = true): self
    {
        $this->options->precisePaperSize = $enabled;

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

    public function scale(float $scale): self
    {
        $this->options->scale = $scale;

        return $this;
    }

    public function tagged(bool $enabled = true): self
    {
        $this->options->tagged = $enabled;

        return $this;
    }

    public function font(string $family, string $path): self
    {
        $this->options->fonts[] = compact('family', 'path');

        return $this;
    }

    public function output(): string
    {
        return $this->renderer->render($this->source, $this->options);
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
