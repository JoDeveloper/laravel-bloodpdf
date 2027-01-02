<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use JoDeveloper\LaravelPdf\Enums\PaperFormat;
use JoDeveloper\LaravelPdf\Enums\PaperUnit;
use JoDeveloper\LaravelPdf\Enums\PdfStandard;
use JoDeveloper\LaravelPdf\Renderers\RenderLimits;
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

    public function format(PaperFormat|string $format): self
    {
        $this->options->format = $format instanceof PaperFormat ? $format->value : $format;
        $this->options->paperSize = null;

        return $this;
    }

    /** Accept a PaperSize, a standard PaperFormat, two numbers in a shared unit, or a pair such as "4in 6in". */
    public function paperSize(PaperSize|PaperFormat|float|string $width, ?float $height = null, PaperUnit|string|null $unit = null): self
    {
        if ($width instanceof PaperFormat) {
            if ($height !== null || $unit !== null) {
                throw new InvalidArgumentException('Pass a paper format alone, without dimensions.');
            }

            return $this->format($width);
        }
        if ($width instanceof PaperSize) {
            if ($height !== null || $unit !== null) {
                throw new InvalidArgumentException('Pass a PaperSize alone, without separate dimensions.');
            }
            $this->options->paperSize = $width->toArray();
        } elseif (is_string($width) && $height === null && $unit === null) {
            $this->options->paperSize = RenderOptions::parsePaperSize($width);
        } elseif (is_numeric($width) && $height !== null) {
            $this->options->paperSize = [
                'width' => (float) $width,
                'height' => $height,
                'unit' => $unit instanceof PaperUnit ? $unit->value : ($unit ?? 'mm'),
            ];
        } else {
            throw new InvalidArgumentException('Pass a PaperSize, a PaperFormat, two numbers and an optional unit, or one paper size such as "4in 6in".');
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

    public function margins(float $top = 0, float $right = 0, float $bottom = 0, float $left = 0, PaperUnit|string $unit = 'mm'): self
    {
        $unit = $unit instanceof PaperUnit ? $unit->value : $unit;
        $this->options->margins = compact('top', 'right', 'bottom', 'left', 'unit');

        return $this;
    }

    public function margin(float $value, PaperUnit|string $unit = 'mm'): self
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

    /** Write a tagged archival or accessible PDF profile, such as PdfStandard::PdfA3b or 'pdfa-3b'. */
    public function pdfStandard(PdfStandard|string $standard): self
    {
        $standard = $standard instanceof PdfStandard ? $standard->value : str_replace('pdf/a-', 'pdfa-', strtolower(trim($standard)));
        if (! in_array($standard, RenderOptions::PDF_STANDARDS, true)) {
            throw new InvalidArgumentException('Use none, pdfa-2b, pdfa-2u, pdfa-2a, pdfa-3b, pdfa-3u, pdfa-3a or pdfua-1.');
        }
        $this->options->pdfStandard = $standard;

        return $this;
    }

    /** Set the document language required by PDF/UA and tagged PDF/A. */
    public function lang(string $language): self
    {
        $language = trim($language);
        if (! preg_match('/\A[A-Za-z]{2,8}(?:-[A-Za-z0-9]{1,8})*\z/', $language)) {
            throw new InvalidArgumentException('Use a BCP-47 language tag such as en or de-DE.');
        }
        $this->options->lang = $language;

        return $this;
    }

    public function title(string $title): self
    {
        $this->options->title = $title;

        return $this;
    }

    public function author(string $author): self
    {
        $this->options->author = $author;

        return $this;
    }

    /** Set the PDF creation timestamp; pass a string or DateTimeInterface. */
    public function creationDate(string|DateTimeInterface $date): self
    {
        if ($date instanceof DateTimeInterface) {
            $date = DateTimeImmutable::createFromInterface($date)->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d\TH:i:s\Z');
        }
        if (! preg_match('/\A\d{4}-\d{2}-\d{2}[Tt ]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:?\d{2})?\z/', $date)) {
            throw new InvalidArgumentException('Use an ISO-8601 creation date such as 2026-12-31T10:00:00Z.');
        }
        $this->options->creationDate = $date;

        return $this;
    }

    /** Embed a file in the PDF, such as factur-x.xml in a PDF/A-3 invoice. */
    public function attach(string $bytes, string $name, string $mime = 'application/octet-stream', string $relationship = 'data', string $description = ''): self
    {
        $name = trim($name);
        $mime = trim($mime);
        $relationship = strtolower(trim($relationship));
        if ($name === '') {
            throw new InvalidArgumentException('PDF attachments need a file name.');
        }
        if ($mime === '') {
            throw new InvalidArgumentException('PDF attachments need a MIME type.');
        }
        if (! in_array($relationship, RenderOptions::ATTACHMENT_RELATIONSHIPS, true)) {
            throw new InvalidArgumentException('Use data, source, alternative, supplement or unspecified as the attachment relationship.');
        }
        $total = strlen($bytes);
        foreach ($this->options->attachments as $attachment) {
            $total += strlen($attachment['bytes']);
        }
        if (count($this->options->attachments) >= 256 || $total > RenderLimits::MAX_PDF_BYTES) {
            throw new InvalidArgumentException('PDF attachments exceed the 16 MiB document limit.');
        }
        $this->options->attachments[] = compact('bytes', 'name', 'mime', 'relationship', 'description');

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
