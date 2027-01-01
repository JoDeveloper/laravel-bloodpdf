<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Generated\Engine;

// Only the temporary, instrumented module calls this function.
function __hit(int $site): void
{
    global $reads;
    $reads[$site] = ($reads[$site] ?? 0) + 1;
}

require $argv[1];
ob_start();
require __DIR__.'/../../engine/profile.php';
$html = ob_get_clean();
$reads = [];

try {
    __init(180);
    __invoke('__wasm_call_ctors');
    $handle = __invoke('create');
    $offset = __invoke('blood_alloc', strlen($html), 16);
    if (! $handle || ! $offset) {
        throw new \RuntimeException('Could not initialize the PHP profiling render.');
    }
    __mem_write($offset, $html);
    if (__invoke('pdf', $handle, $offset, strlen($html)) <= 0 || ! $reads) {
        throw new \RuntimeException('The PHP profiling render failed.');
    }
} finally {
    __reset();
}

file_put_contents($argv[2], json_encode((object) $reads, JSON_THROW_ON_ERROR));
