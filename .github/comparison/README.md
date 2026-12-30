# One Blade view, three Spatie Laravel PDF drivers

These historical timings compare three Spatie drivers. We passed the same [dashboard](../../examples/dashboard.blade.php) to each driver. The view uses CSS Grid for three cards, Flexbox for the header, an inline SVG bar chart and a literal `oklch()` color. All three received the static version of the chart.

| Driver | Median | Range | Pages | What happened |
| --- | ---: | ---: | ---: | --- |
| BloodPDF Native | 6.3 ms | 5.7–6.9 ms | 1 | The cards stayed in one row and all six bars were visible. |
| DOMPDF | 61.5 ms | 58.5–65.6 ms | 2 | The cards stacked. The chart labels appeared without the bars. |
| Browsershot | 1,013 ms | 946–1,079 ms | 1 | The cards stayed in one row and all six bars were visible. |

These are local timings for one template. Browsershot started a fresh browser for each PDF. A shared browser, a different template or different fonts can change the results. A [DOMPDF template using tables](https://spatie.be/docs/laravel-pdf/v2/drivers/using-the-dompdf-driver) could also produce a different layout.

## Compare the pages

These previews come from the first measured PDF for each driver, rendered at 96 dpi with Poppler. Native and Browsershot both kept the report text selectable.

| BloodPDF Native | Browsershot |
| --- | --- |
| [![Three cards and six chart bars on one PDF page](bloodpdf.png)](bloodpdf.png) | [![Three cards and six chart bars on one PDF page](browsershot.png)](browsershot.png) |

| DOMPDF, page 1 | DOMPDF, page 2 |
| --- | --- |
| [![First two cards stacked vertically](dompdf-1.png)](dompdf-1.png) | [![Third card and chart labels without the bars](dompdf-2.png)](dompdf-2.png) |

## Reproduce the comparison

Use a Laravel app with [Laravel BloodPDF](../../docs/rendering.md#set-up-the-native-engine), Spatie Laravel PDF, DOMPDF and Browsershot configured. Copy the example to `resources/views/dashboard.blade.php`. Make Arial Regular and Bold available to Chromium and register both fonts with BloodPDF and DOMPDF.

Save the following as a PHP script and run it in a bootstrapped Laravel app. It renders Blade once, warms up each driver once, then rotates the starting driver across 15 rounds. The timer includes PDF generation and process startup. It excludes Laravel boot, Blade rendering and saving files. The first measured PDFs go in `storage/`.

```php
use Spatie\LaravelPdf\Facades\Pdf;

config(['laravel-pdf.cache.automatic' => false]);
$html = view('dashboard')->render();
$drivers = ['dompdf', 'bloodpdf', 'browsershot'];
$times = [];

for ($round = 0; $round <= 15; $round++) {
    foreach ($drivers as $driver) {
        $start = hrtime(true);
        $pdf = Pdf::html($html)
            ->driver($driver)
            ->paperSize(960, 600, 'px')
            ->margins(0, 0, 0, 0)
            ->generatePdfContent();
        $elapsed = (hrtime(true) - $start) / 1_000_000;

        if ($round > 0) {
            $times[$driver][] = $elapsed;
        }

        if ($round === 1) {
            file_put_contents(storage_path("comparison-{$driver}.pdf"), $pdf);
        }
    }

    $drivers[] = array_shift($drivers);
}

foreach ($times as $driver => $samples) {
    sort($samples);
    printf("%s median %.2f ms\n", $driver, $samples[7]);
}
```

[Individual times in milliseconds](timings-ms.json) · [Back to the package](../../README.md)

Tested on macOS arm64 with PHP 8.6.1, Laravel 13.49.0, Spatie Laravel PDF 2.14.1, Laravel BloodPDF 1.0.1, BloodPDF CLI 1.2.3, DOMPDF 3.1.6, Browsershot 5.6.0, Node.js 26.15.1, Puppeteer 24.43.1 and Brave 159.1.101.68.
