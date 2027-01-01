# Prepared PHP batch benchmark

Compare the public `Pdf::preparedBatch()` API in this tree with `Pdf::nativeBatch()` in a [v2.5.1 checkout](https://github.com/JoDeveloper/laravel-bloodpdf/tree/v2.5.1). Both run on the PHP renderer. See [results and limitations](../../../benchmarks/README.md#prepared-php-batches).

## Run the comparison

Install the same Composer development dependencies in both checkouts. Make PHP, Python 3 and Poppler's `pdftotext` available on the path. From the root of the updated checkout, run both orders.

```sh
python3 -B .github/php-engine/prepared/compare.py --baseline /path/to/v2.5.1 > /tmp/full-first.csv
python3 -B .github/php-engine/prepared/compare.py --baseline /path/to/v2.5.1 --prepared-first > /tmp/prepared-first.csv
```

The [runner](compare.py) starts a fresh PHP process for each mode and size, with a 48 MiB memory limit and CLI OPcache, JIT, FFI and process execution disabled. The [PHP script](measure.php) checks the path resolved by Composer and runs the public Laravel facade. Each batch streams 64 distinct [Blade invoices](../../comparison/invoice.blade.php). The invoice number, customer ID, product IDs, prices and totals change. The table length, markup, punctuation and digit counts stay fixed within a batch.

The timer includes data generation, Blade rendering, renderer loading, preparation, any fallbacks and generator cleanup. It excludes Laravel boot, storage, hashing and verification. Sum `render_ms` by size and mode for the full cost. The first PDF is a regular render. The second compatible input pays for verification. `peak_mib` reports peak PHP allocation for the whole process including Laravel.

Each run compares all 192 PDF pairs by SHA-256, checks the original keys and requires 64 distinct results per size. For the first and last invoice at each size it also compares the files directly and checks page counts, invoice headers, all products, prices and totals with Poppler.

- [Full renderer first](timings.csv)
- [Prepared renderer first](timings-reverse.csv)

The speedup applies to batches with stable layouts. To measure a different workload, keep the same inputs for both modes and update the expected text and page checks in `compare.py`.
