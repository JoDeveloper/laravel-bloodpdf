# Native invoice benchmark

[Batching](../docs/rendering.md#export-invoices-in-batches) shares worker startup, font parsing and stylesheet compilation across separate PDFs. Small invoices benefit most. A single invoice still starts one worker, and large tables still need layout for every row.

We measured Laravel BloodPDF v1.6.0 on macOS ARM64 with PHP 8.5.13 and Laravel 13.49.0. Times are medians for the complete set. Both paths produced identical keys and byte-for-byte identical PDFs in every round.

| Invoices | Items each | Font | One worker per invoice | Batch | Speedup |
| ---: | ---: | --- | ---: | ---: | ---: |
| 1 | 8 | Default | 5.90 ms | 5.95 ms | 0.99× |
| 32 | 8 | Default | 193.50 ms | 17.42 ms | 11.11× |
| 32 | 8 | Arial | 231.93 ms | 23.28 ms | 9.96× |
| 32 | 8 | Arial Unicode | 403.33 ms | 30.75 ms | 13.12× |
| 8 | 1,000 | Default | 75.11 ms | 36.02 ms | 2.09× |

For 32 invoices with default fonts, individual renders took 183.84–209.75 ms per set. Batches took 15.88–23.94 ms. These ratios compare two ways to use v1.6.0. Timings vary with the host, fonts and template.

## Reproduce

Run from the package root with development dependencies installed and a bundled worker that supports batching.

```sh
php benchmarks/native-batch.php
php benchmarks/native-batch.php "/System/Library/Fonts/Supplemental/Arial.ttf"
php benchmarks/native-batch.php "/Library/Fonts/Arial Unicode.ttf"
```

The [script](native-batch.php) warms up each path once and alternates their order for 15 measured rounds. It generates distinct data for each [Blade invoice](invoice.blade.php) and compares `Pdf::html($html)->native()->output()` with `Pdf::nativeBatch($documents)` on the same inputs. Timing includes data generation, Blade rendering, worker startup and collecting the PDF bytes. Laravel boot, file storage and output checks run outside the timer. The template contains no charts.
