# PHP Table Direct Renderer

`src/Renderers/Table/` renders certain two-column A4 tables in PHP without loading the general engine. Its only correctness property is **byte equality** with `NativeRuntime::renderPdf()`. Silent divergence is the failure mode.

## Gate

- `NativeRenderer::phpOutput()` tries `TableRenderer::render($html, deadline)` before the engine.
- `TableDocument::parse()` accepts only the invoice-fixture shape: titled document, single style block, A4 with whole-mm margin, 10pt sans-serif body, `table { width: 100%; border-collapse: collapse }`, `td, th` with 1–8 pt padding and `1px solid #hex` bottom border, `th` background colour, one `.class { text-align: right }` rule. Max 256 KiB HTML, 2,048 rows.
- The row-height guard accepts only 10pt body text (whole LayoutUnits). Everything else returns `null` and falls back: non-ASCII or `&`, over-width content, images, extra CSS, other fonts, tagged output, headers/footers.

## Layouts (mirror `engine/core/src/layout.blood`, `paginate.blood`, `pdf.blood`)

- **1–127 rows incl. header**: engine's regular layout. One content stream per page; per-cell header background and border rects; column widths shared in proportion to each column's max-content width, rounded to whole CSS px (remainder on column 2); text row-major in one `BT` block; summary flows to its own page when it does not fit; continuation pages add per-column top-border rects.
- **128–2,048 rows**: engine's streaming layout. Three content streams per page, text grouped by column, full-width rects.
- Float association matters at 1e-4 rounding boundaries. Row baselines: `HEIGHT - ($left + $offset + ($r * $rowHeight + $pad + baseline($font)))`.
- `TablePdf` regular mode object order: fonts 7/8, 4/5/6, then per page content + page (page ids from 9, content ids after the page ids), Info 3, Pages 2, outlines when a heading exists, Catalog 1. Streaming mode keeps the classic 4-objects-per-page order.

## Verifying Changes

- Sweep against the engine after any change here or an engine upgrade: every page boundary (incl. summary overflow), rows 0–126, margins 1–30 mm, padding 1–8 pt, heading sizes 14–28 pt, heading/paragraph/summary presence, colours, parentheses and backslashes.
- `php vendor/bin/phpunit tests/TableRendererTest.php`
- 300-round PHP timing: `php -d opcache.enable_cli=0 -d opcache.jit=disable -d memory_limit=48M benchmarks/php-memory.php 8 300 0`
