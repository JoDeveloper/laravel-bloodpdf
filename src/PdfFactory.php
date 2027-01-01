<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf;

use Illuminate\Contracts\Config\Repository;
use Illuminate\Contracts\View\Factory as ViewFactory;
use Illuminate\Support\HtmlString;
use JoDeveloper\LaravelPdf\Charts\ChartDateAdapter;
use JoDeveloper\LaravelPdf\Charts\ChartRegistry;
use JoDeveloper\LaravelPdf\Charts\ECharts;

final class PdfFactory
{
    public function __construct(
        private readonly Renderer $renderer,
        private readonly ViewFactory $views,
        private readonly Repository $config,
        private readonly ChartRegistry $charts = new ChartRegistry,
    ) {}

    public function html(string $html, ?RenderOptions $options = null): PdfDocument
    {
        return new PdfDocument(
            $this->renderer,
            $html,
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

    /**
     * Reuse the first document's numeric layout when rendering compatible HTML in PHP.
     *
     * @param  iterable<array-key, string>  $documents
     * @return \Generator<array-key, string>
     */
    public function preparedBatch(iterable $documents, ?RenderOptions $options = null): \Generator
    {
        return $this->renderer->preparedBatch($documents, $options ?? new RenderOptions);
    }

    /** @param callable(array, int, int): array $controller */
    public function registerChartController(string $name, callable $controller): void
    {
        $this->charts->registerController($name, $controller);
    }

    public function registerChartDateAdapter(string $name, ChartDateAdapter $adapter): void
    {
        $this->charts->registerDateAdapter($name, $adapter);
    }

    /** @param array<string, callable(array, array, int, int): array> $hooks */
    public function registerChartPlugin(string $id, array $hooks, array $defaults = []): void
    {
        $this->charts->registerPlugin($id, $hooks, $defaults);
    }

    /** Render Chart.js data or a legacy series list as inline SVG for Blade. */
    public function chart(array $option, int $width, int $height): HtmlString
    {
        return (new ECharts($this->config, $this->charts))->render($option, $width, $height);
    }
}
