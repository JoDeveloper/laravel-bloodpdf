# Benchmark Verification

`php .github/comparison/verify.php` is the gate for published benchmark numbers; CI runs it in the Linux PHP 8.2 job. Add `--pdf` to check the sample PDFs with Poppler.

- The two big tables live in `benchmarks/README.md`: `## Laravel PDF package comparison` (12 configurations) and `## Fresh and reused workers`. `verify.php` reads them there and requires every row to match the CSVs and `invoice-results.json`.
- Rerun scripts (dev dependencies installed, bundled worker executable): `php -d opcache.enable_cli=0 -d opcache.jit=disable -d pcov.enabled=0 benchmarks/native-facades.php <new.csv>` (~12 s) and `benchmarks/native-worker.php <new.csv>` (~50 s). Each script requires a brand-new CSV path (`fopen(..., 'xb')`).
- Replacing `benchmarks/native-facades.csv` or `benchmarks/native-worker.csv` means updating the matching table rows in `benchmarks/README.md` and the two `../../benchmarks/...` lines in `.github/comparison/SHA256SUMS`; otherwise `verify.php` fails.
- PHP fallback timings: `php -d opcache.enable_cli=0 -d opcache.jit=disable -d pcov.enabled=0 -d memory_limit=48M benchmarks/php-memory.php <items> <rounds> <start>`.
- The 12-package comparison needs wkhtmltopdf, Chrome Headless Shell, WeasyPrint and an isolated Composer project with pinned packages (`.github/comparison/README.md`). Its recorded table is historical (commit 1367902, BloodPDF 1.7.0). Do not edit those rows or `invoice-results.csv`/`.json` without rerunning the full comparison.
- pcov overrides `zend_execute_ex` and silently disables JIT; pass `-d pcov.enabled=0` when JIT matters.
