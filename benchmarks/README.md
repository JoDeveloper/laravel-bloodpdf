# Native invoice benchmark

[Batching](../docs/rendering.md#export-invoices-in-batches) saves worker startup and font parsing time across separate PDFs. Small invoices benefit most. A single invoice still starts one worker, and large tables still need layout for every row.

We measured the median time to render each complete set on macOS ARM64 with PHP 8.5.13 and Laravel 13.49.0. The two paths produced identical keys and byte-for-byte identical PDFs in every round.

| Invoices | Items each | Font | One worker per invoice | Batch | Speedup |
| ---: | ---: | --- | ---: | ---: | ---: |
| 1 | 8 | Default | 7.87 ms | 8.31 ms | 0.95× |
| 32 | 8 | Default | 246.50 ms | 20.58 ms | 11.98× |
| 32 | 8 | Arial | 240.07 ms | 25.97 ms | 9.25× |
| 32 | 8 | Arial Unicode | 449.85 ms | 33.65 ms | 13.37× |
| 8 | 1,000 | Default | 88.83 ms | 37.21 ms | 2.39× |

For 32 invoices with default fonts, individual renders took 185.60–329.09 ms per set. Batches took 15.30–23.91 ms. Timings vary with the host, fonts and template.

## Reproduce

Run from the package root with development dependencies installed and a bundled worker that supports batching.

```sh
php benchmarks/native-batch.php
php benchmarks/native-batch.php "/System/Library/Fonts/Supplemental/Arial.ttf"
```

The [script](native-batch.php) warms up each path once and alternates their order for 15 measured rounds. It generates distinct data for each [Blade invoice](invoice.blade.php) and compares `Pdf::html($html)->native()->output()` with `Pdf::nativeBatch($documents)` on the same inputs. Timing includes data generation, Blade rendering, worker startup and collecting the PDF bytes. Laravel boot, file storage and output checks run outside the timer. The template contains no charts.
