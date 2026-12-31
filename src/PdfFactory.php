<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf;

use Illuminate\Contracts\Config\Repository;
use Illuminate\Contracts\View\Factory as ViewFactory;
use Illuminate\Support\HtmlString;
use JoDeveloper\LaravelPdf\Charts\ECharts;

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

    /** Render a trusted Laravel GET route in the current application. */
    public function route(string $name, mixed $parameters = []): PdfDocument
    {
        return $this->html((new RoutePage)->render($name, $parameters));
    }

    /**
     * Render a collection of HTML strings as separate PDFs, preserving the input keys.
     *
     * @param  iterable<array-key, string>  $documents
     * @return \Generator<array-key, string>
     */
    public function nativeBatch(iterable $documents, ?RenderOptions $options = null): \Generator
    {
        return $this->renderer->nativeBatch($documents, $options ?? new RenderOptions);
    }

    /** Render trusted ECharts options as inline SVG for Blade. */
    public function chart(array $option, int $width, int $height): HtmlString
    {
        return (new ECharts($this->config))->render($option, $width, $height);
    }

    /** Only pass trusted application URLs to the browser. */
    public function url(string $url): PdfDocument
    {
        RenderOptions::validateUrl($url);

        return new PdfDocument($this->renderer, $url, true, Mode::Browser, new RenderOptions);
    }
}
