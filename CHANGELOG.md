# Changelog

## v1.1.0

- Render Apache ECharts bar, line, pie and doughnut charts as vector SVG in Blade with `Pdf::chart()`. Works with Native and Spatie's `bloodpdf` driver.
- Install the optional prebuilt chart helper for Linux, macOS and Windows with `php artisan bloodpdf:install-charts`. Each download is checked against a pinned SHA-256 hash.

## v1.0.1

- Render literal `oklch()` colors with the standard BloodPDF CLI in Native mode and Spatie's `bloodpdf` driver.

## v1.0.0

- Export Blade views and HTML with BloodPDF, Chromium or a single-page screenshot.
- Render trusted URLs and wait for JavaScript charts before capture.
- Save to Laravel disks, download a PDF or display it inline.
- Use all three modes as optional Spatie Laravel PDF drivers.
