<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf;

use JoDeveloper\LaravelPdf\Renderers\NativeRenderer;

class Renderer
{
    public function __construct(
        private readonly NativeRenderer $native,
    ) {}

    public function render(string $source, RenderOptions $options): string
    {
        return $this->native->render($source, clone $options);
    }

    /** @param iterable<array-key, string> $documents */
    public function nativeBatch(iterable $documents, RenderOptions $options): \Generator
    {
        return $this->native->renderBatch($documents, clone $options);
    }

    /** @param iterable<array-key, string> $documents */
    public function preparedBatch(iterable $documents, RenderOptions $options): \Generator
    {
        return $this->native->renderBatch($documents, clone $options, prepare: true);
    }
}
