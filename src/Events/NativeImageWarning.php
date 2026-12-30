<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Events;

/** A native render found an image resource it could not use. */
final readonly class NativeImageWarning
{
    /**
     * @param  array-key|null  $documentKey  The original key passed to nativeBatch, when applicable.
     */
    public function __construct(
        public int $documentIndex,
        public string $reason,
        public int|string|null $documentKey = null,
    ) {}
}
