<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf;

use Illuminate\Contracts\Config\Repository;
use Illuminate\Contracts\View\Factory as ViewFactory;
use InvalidArgumentException;

final class PdfFactory
{
    public function __construct(
        private readonly Renderer $renderer,
        private readonly ViewFactory $views,
        private readonly Repository $config,
    ) {}

    public function html(string $html, ?RenderOptions $options = null): PdfDocument
    {
        return new PdfDocument(
            $this->renderer, $html, false,
            Mode::from($this->config->get('bloodpdf.default', 'native')),
            $options ?? new RenderOptions,
        );
    }

    public function view(string $view, array $data = []): PdfDocument
    {
        return $this->html($this->views->make($view, $data)->render());
    }

    /** Only pass trusted application URLs to the browser. */
    public function url(string $url): PdfDocument
    {
        $parts = parse_url($url);

        if (! filter_var($url, FILTER_VALIDATE_URL) || ! isset($parts['host'])
            || ! in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)
            || isset($parts['user']) || isset($parts['pass'])) {
            throw new InvalidArgumentException('Expected an HTTP(S) URL without embedded credentials.');
        }

        return new PdfDocument($this->renderer, $url, true, Mode::Browser, new RenderOptions);
    }
}
