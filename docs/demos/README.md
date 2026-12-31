# PDF demos

[Preview the PDFs and copy the code](https://jodeveloper.github.io/laravel-bloodpdf/). Each example has its own Blade template. The first three run offline. The boarding pass fetches English and Arabic fonts from a CDN.

| Example | Blade template | Finished PDF | Local URL |
| --- | --- | --- | --- |
| Monthly report | [report.blade.php](../../examples/gallery/report.blade.php) | [Open report](report.pdf) | `/pdf-demos/report` |
| Invoice | [invoice.blade.php](../../examples/gallery/invoice.blade.php) | [Open invoice](invoice.pdf) | `/pdf-demos/invoice` |
| Sales dashboard | [dashboard.blade.php](../../examples/gallery/dashboard.blade.php) | [Open dashboard](dashboard.pdf) | `/pdf-demos/dashboard` |
| [Boarding pass](#bilingual-boarding-pass) | [webfonts.blade.php](../../examples/gallery/webfonts.blade.php) | [Open pass](webfonts.pdf) | `/pdf-demos/ticket.pdf` |

## Run a demo in Laravel

1. Use Laravel 12 or 13 with 64-bit PHP 8.2 or later. Enable the PHP DOM extension for the dashboard. BloodPDF selects an executable automatically or uses its in-process PHP renderer when process functions are disabled or the bundled files lack execute permission.
2. Run `composer require jodeveloper/laravel-bloodpdf` in your application. If your app already uses `^2.0`, run `composer update jodeveloper/laravel-bloodpdf` to get the bundled examples.
3. Copy the Blade files you want from `vendor/jodeveloper/laravel-bloodpdf/examples/gallery/` into `resources/views/demos/`. Create the directory if needed and keep the filenames unchanged. Edit your copies so Composer updates preserve your changes.
4. Add the following to `routes/web.php`. Keep only one copy of each import.

```php
use Illuminate\Support\Facades\Route;
use JoDeveloper\LaravelPdf\Facades\Pdf;

if (app()->isLocal()) {
    Route::get('/pdf-demos/{name}', function (string $name) {
        abort_unless(view()->exists("demos.$name"), 404);

        return Pdf::view("demos.$name")
            ->format('A4')
            ->margin(0)
            ->tagged()
            ->inline("$name.pdf");
    })->whereIn('name', ['report', 'invoice', 'dashboard']);
}
```

Start your local app and open the URL for the file you copied. For example, with `php artisan serve`, visit `http://127.0.0.1:8000/pdf-demos/invoice`. The route is limited to the local environment and the three named views. Keep your own customer exports behind your app’s authorization checks.

The original PDFs and PNG previews are in `vendor/jodeveloper/laravel-bloodpdf/docs/demos/`. You can compare them with your output offline.

The templates set their own padding. Zero print margins let the dashboard header extend to the paper edges. The `tagged()` option adds a document structure tree. The text is selectable and the graphics stay sharp when you zoom.

## Bilingual boarding pass

The [boarding pass](webfonts.pdf) uses `Pdf::route()` to render a page with IBM Plex Sans and Noto Sans Arabic. The stylesheet links in [webfonts.blade.php](../../examples/gallery/webfonts.blade.php) load WOFF2 fonts from jsDelivr. The PDF embeds the fonts so it opens offline.

Copy the template as above. Enable PHP cURL, add the following host to your local `.env` and refresh the configuration cache if you use it.

```dotenv
BLOODPDF_REMOTE_ASSET_HOSTS=cdn.jsdelivr.net
```

Use the imports from the first example and add these routes to `routes/web.php`.

```php
if (app()->isLocal()) {
    Route::view('/pdf-demos/ticket', 'demos.webfonts')->name('demos.webfonts');

    Route::get('/pdf-demos/ticket.pdf', fn () => Pdf::route('demos.webfonts')
        ->format('A4')
        ->margin(0)
        ->tagged()
        ->inline('webfonts.pdf'));
}
```

Open `/pdf-demos/ticket` for the HTML page or `/pdf-demos/ticket.pdf` for the PDF. Only list [trusted asset hosts](../rendering.md#remote-assets) in your app.

## Use your own data

The three offline templates start with an `@php` block. A value supplied to `Pdf::view()` overrides the corresponding sample value. For a production template, remove the sample defaults and pass all required fields from your controller. Keep the calculations that derive totals and charts.

The snippets below are controller method bodies. Import `JoDeveloper\LaravelPdf\Facades\Pdf` at the top of the controller.

### Monthly report

The report combines an inline SVG illustration, three totals, a table and a note about next month. The sample rows add up to **18.6 km**, **124 volunteer hours** and **37 drains repaired**.

<details>
<summary>Preview the monthly report</summary>

![Report with a forest and lake above the trail statistics](report.png)

</details>

Pass the reporting period, one row per trail and the two notes. The template totals each numeric column and formats distances to one decimal place.

```php
return Pdf::view('demos.report', [
    'period' => 'July 2026',
    'trails' => [
        ['name' => 'Lake Loop', 'km' => 5.4, 'hours' => 32, 'drains' => 7],
        ['name' => 'High Pass', 'km' => 3.2, 'hours' => 24, 'drains' => 5],
    ],
    'note' => 'Volunteers cleared both routes before the weekend walk.',
    'next' => 'Inspect the bridge at the south end of Lake Loop.',
])->format('A4')->margin(0)->tagged()->download('july-report.pdf');
```

This produces **8.6 km**, **56 hours** and **12 drains**. To restyle the illustration, edit the SVG fills in the Blade file. Its shapes and colors are embedded in the PDF.

### Invoice

The example bills four services in USD. A **$1,200.00** deposit reduces the **$3,700.00** subtotal to **$2,500.00** due.

<details>
<summary>Preview the invoice</summary>

![Offset Studio invoice showing four services, a deposit and the remaining balance](invoice.png)

</details>

Use whole hours and integer cents for hourly rates and the deposit. The view multiplies hours by rates, adds the line totals and subtracts the deposit before formatting currency. Passing your own items without a deposit defaults the deposit to zero.

```php
return Pdf::view('demos.invoice', [
    'reference' => 'INV-1042',
    'client' => 'Alpine Press',
    'billingEmail' => 'accounts@alpine.example',
    'project' => 'Autumn catalogue',
    'issued' => 'July 1, 2026',
    'due' => 'July 31, 2026',
    'items' => [
        ['description' => 'Editing', 'hours' => 2, 'rateCents' => 15000],
        ['description' => 'Proofreading', 'hours' => 3, 'rateCents' => 10000],
    ],
    'depositCents' => 12500,
])->format('A4')->margin(0)->tagged()->download('INV-1042.pdf');
```

The two lines total **$600.00**. After the **$125.00** deposit, the balance is **$475.00**. Replace the studio name, email, logo and payment instructions in the view. The example omits taxes and discounts. For actual billing, use your application’s validated amounts and rounding rules.

### Sales dashboard

The dashboard shows **$146,600** in revenue, **4,840 orders** and a **$30.29** average order value. It uses `Pdf::chart()` three times. PHP passes Chart.js-style arrays to the native worker, which returns inline SVG for the Blade view.

<details>
<summary>Preview the sales dashboard</summary>

![Sales dashboard with a revenue trend, monthly order bars and a channel breakdown](dashboard.png)

</details>

| Chart | Inputs | Calculation |
| --- | --- | --- |
| Revenue line | `revenue` in whole USD | One point per month |
| Order bars | `shop`, `web` and `trade` counts | Sum the three channels for each month |
| Channel doughnut | The same order counts | Sum each channel across the period and divide by total orders |

Supply months in display order. The keys become the horizontal labels. Keep them short so they fit on the page.

```php
return Pdf::view('demos.dashboard', [
    'period' => 'July to September 2026',
    'sales' => [
        'Jul' => ['revenue' => 24000, 'shop' => 400, 'web' => 280, 'trade' => 120],
        'Aug' => ['revenue' => 27000, 'shop' => 420, 'web' => 320, 'trade' => 160],
        'Sep' => ['revenue' => 30000, 'shop' => 500, 'web' => 350, 'trade' => 150],
    ],
])->format('A4')->margin(0)->tagged()->inline('quarter.pdf');
```

These rows produce **$81,000**, **2,700 orders** and **$30.00** per order. The average uses total revenue divided by total orders. If all order counts are zero, the template displays an empty state in place of the doughnut and shows `N/A` for the average.

Edit `$palette` to change the series colors and legend together. The [native chart reference](../rendering.md#native-charts) covers the supported static options, axes and plugins.

## Save, print and troubleshoot

| Task or symptom | What to do |
| --- | --- |
| Download the PDF | Replace `->inline('report.pdf')` with `->download('report.pdf')`. |
| Store a copy | Call `$pdf->disk('local')->save('reports/july.pdf')` on the configured document. |
| Attach a PDF to mail | Use `$pdf->output()` to get the PDF bytes. |
| Demo URL returns 404 | Check the local environment, allowed name and exact filename in `resources/views/demos/`. Refresh cached routes after editing them. |
| PDF export fails | Check the PHP renderer setup, host memory and asset limits in the [rendering guide](../rendering.md#set-up-the-native-engine). |
| Chart validation fails | Enable PHP DOM in the PHP process serving the request. |
| Characters are missing | [Register a TrueType font](../rendering.md#fonts) that covers the language you use. |
| Content flows onto a second page | Keep `margin(0)` for these layouts. Longer tables can span pages. Check the longest real example and [add page numbers](../rendering.md#headers-footers-and-page-numbers) as needed. |

## Rebuild the gallery from source

From a checkout of this repository, install the development dependencies and run the [PHP renderer](../../examples/gallery/render.php). It boots Laravel through Testbench and writes the three offline PDFs to the directory you choose. Existing files with the same names are replaced.

```sh
composer install
php examples/gallery/render.php storage/demo-pdfs
php vendor/bin/phpunit tests/GalleryTest.php
```

Add `--webfonts` to also generate the boarding pass. This option enables requests to `cdn.jsdelivr.net` for the demo and needs PHP cURL and internet access. The gallery tests run offline and check the published boarding pass for embedded fonts. They also check PDF text, page count, document tags, vector output and invoice calculations. For the full text checks, install Poppler’s `pdftotext` on the test machine.

To refresh the published files after changing a template, use the commands below. Poppler’s `pdftoppm` makes the PNG previews from the finished PDFs. The Laravel app needs no image conversion tool.

```sh
php examples/gallery/render.php docs/demos --webfonts
for page in report invoice dashboard webfonts; do
    pdftoppm -singlefile -png -r 132 "docs/demos/$page.pdf" "docs/demos/$page"
done
```
