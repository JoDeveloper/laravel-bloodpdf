# Changelog

## v1.10.0

- [Export an existing Laravel page](docs/rendering.md#export-a-laravel-route) in Native, Browser or Exact mode. Pass a route name and parameters or a URL from Laravel’s `route()` helper to `Pdf::route()`. Laravel runs the page’s middleware and route bindings with the current user and session.

## v1.9.0

- Upgrade Native to [BloodPDF 1.6.0](https://github.com/ilyasakin/bloodpdf/releases/tag/v1.6.0). Nested Flexbox columns need fewer layout passes. Headers and footers position elements with CSS `bottom` more accurately.
- Improve Syriac text shaping and preserve complete emoji sequences when searching or copying text.
- Add A0, A1, A2, A6, Tabloid and Ledger in Native. Set custom dimensions directly and choose whether CSS or the requested paper size takes priority with [`preferCssPageSize()`](docs/rendering.md#paper-and-screen-sizes).
- Round Native paper sizes like Chromium. Check page breaks when upgrading. Exact keeps screenshot dimensions at 96 dpi.
- Rebuild the PDF and chart workers for Linux and macOS on x64 and ARM64, and Windows on x64.
- [Review upstream releases](docs/upstream.md) on every push to `main` and twice an hour. Automatic runs open draft reports and flag conflicts for review.

## v1.8.2

- Upgrade Native to [BloodPDF 1.5.4](https://github.com/ilyasakin/bloodpdf/releases/tag/v1.5.4). Stacked labels take the width of the widest item, HTML table rules draw borders and transparent text stays searchable. The engine limits repeated expansion of CSS variables and SVG references.
- Fix a [blank final page](docs/rendering.md#paper-and-screen-sizes) caused by small amounts of whitespace on custom Browser paper sizes.
- Rebuild the PDF and chart workers for Linux and macOS on x64 and ARM64, and Windows on x64.
- [Check upstream releases hourly](docs/upstream.md). Each new stable version gets its own report. Conflicts fail the check and list the files that need attention.

## v1.8.1

- Upgrade to [BloodPDF 1.5.2](https://github.com/ilyasakin/bloodpdf/releases/tag/v1.5.2). Native print margins now round down to whole points like Chromium. CSS `@page` margins keep their existing precision.
- Show alt text for missing images and remove the gap for unsized images with `alt=""`. [Listen for image warnings](docs/rendering.md#native-images) in single exports and batches.
- Rebuild the PDF and chart workers for Linux and macOS on x64 and ARM64, and Windows on x64.
- Check for upstream releases in [GitHub Actions](docs/upstream.md). Maintainers review changes before shipping them.

## v1.8.0

- Repeat [Blade or HTML headers and footers](docs/rendering.md#headers-footers-and-page-numbers) in Native without Chrome. Use `@pageNumber` and `@totalPages` with either Laravel facade. Page counts restart for each PDF in a batch.
- Upgrade to [BloodPDF 1.5.1](https://github.com/ilyasakin/bloodpdf/releases/tag/v1.5.1) for fixed and absolute positioning in templates and page breaks on the first row of a table body.
- Rebuild the Native renderers for Linux and macOS on x64 and ARM64, and Windows on x64.

## v1.7.0

- Fix Tailwind v4 gradient directions, color interpolation, rings and print media variants in Native.
- Render text shadows, text blur, gradient masks and borders, background blending and simple backdrop filters.
- Balance short headings, lay out vertical labels and project 3D rotations onto the page. See [the supported effects and limits](docs/rendering.md#native-css-effects).
- Rebuild all five Native renderers and add 104 visual comparisons with Chromium. Native still runs offline without a browser.

## v1.6.1

- Speed up large Native invoices by reducing repeated work in table layout, text measurement and PDF compression. Long tables now reuse matching stylesheets in a batch.
- Keep right-aligned totals inside the page after long tables, including when the document has custom margins or padding.
- Simplify the [getting started guide](README.md#download-your-first-invoice) with a working Blade invoice and a Spatie example.

## v1.6.0

- Upgrade the embedded engine to [BloodPDF 1.5.0](https://github.com/ilyasakin/bloodpdf/releases/tag/v1.5.0). Native now handles `color-mix()`, container queries, escaped CSS class names and page breaks between table bodies.
- Fix a Flexbox regression that stacked cards on extra pages when `<body>` was the flex container. Preserve inline body styles when setting a custom paper size.
- Reuse matching stylesheets across consecutive PDFs in `Pdf::nativeBatch()`. Each invoice keeps its own text, layout and font subsets.

## v1.5.0

- Browser and Exact automatically download and verify Chrome Headless Shell when no local browser is available. Both modes reuse the same private copy.
- The first download requires PHP `zip` and internet access. Native stays offline.
- [Prepare the browser during deployment](docs/rendering.md#browser-and-exact) with `php artisan bloodpdf:prepare-browser`. Set `BLOODPDF_BROWSER_AUTO_DOWNLOAD=false` to disable downloads during rendering.

## v1.4.0

- Browser and Exact now control Chrome or Chromium directly from PHP. All three BloodPDF modes work without Node.js, Puppeteer or Browsershot.
- The included PHP driver requires the sockets extension. If Puppeteer supplied your browser, [check the Chrome path](docs/rendering.md#set-up-the-engines) before upgrading. Native still works without a browser.

## v1.3.0

- Export keyed HTML strings as separate PDFs with `Pdf::nativeBatch()`. Pass a lazy collection to process large exports in groups.
- Reuse the Native worker and configured fonts across up to 32 documents on Linux, macOS and Windows. Each PDF keeps its own styles, pages and font subsets.

## v1.2.0

- Bundle our editable BloodPDF engine and prebuilt PDF and ECharts workers for Linux, macOS and Windows. Native works offline after Composer installation.
- Handle `oklch()` in the engine. Keep custom executable paths and support for older published config files.
- Use `bloodpdf:install-charts` as an optional offline check. Existing deployments can drop the command.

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
