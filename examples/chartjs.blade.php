@php
    use JoDeveloper\LaravelPdf\Facades\Pdf;

    $regions = ['North', 'South', 'East', 'West'];
    $online = [260, 218, 204, 132];
    $retail = [160, 142, 96, 108];
    $channels = ['Online' => array_sum($online), 'Retail' => array_sum($retail)];
    $total = array_sum($channels);
    $colors = ['#324db7', '#f2a34a'];

    $orders = Pdf::chart([
        'type' => 'bar',
        'data' => [
            'labels' => $regions,
            'datasets' => [
                ['label' => 'Online', 'data' => $online, 'backgroundColor' => $colors[0], 'barThickness' => 28],
                ['label' => 'Retail', 'data' => $retail, 'backgroundColor' => $colors[1], 'barThickness' => 28],
            ],
        ],
        'options' => [
            'indexAxis' => 'y',
            'scales' => [
                'x' => ['stacked' => true, 'max' => 500, 'ticks' => ['stepSize' => 100]],
                'y' => ['stacked' => true, 'ticks' => ['font' => ['size' => 14]]],
            ],
            'plugins' => ['legend' => ['position' => 'bottom', 'labels' => ['font' => ['size' => 14]]]],
        ],
    ], 520, 268);

    $share = Pdf::chart([
        'type' => 'doughnut',
        'data' => [
            'labels' => array_keys($channels),
            'datasets' => [['data' => array_values($channels), 'backgroundColor' => $colors]],
        ],
        'options' => ['cutout' => '65%', 'plugins' => ['legend' => ['display' => false]]],
    ], 252, 164);
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Orders by channel | June 2026</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font: 15px/1.4 Arial, sans-serif; color: #18244a; }
        main { background: #f1f3fa; width: 1000px; height: 600px; padding: 36px 44px; }
        header, .row { display: flex; justify-content: space-between; align-items: center; }
        header, footer { color: #556386; font-size: 14px; }
        header b { font-size: 12px; letter-spacing: 1.8px; color: #324db7; }
        h1 { font-size: 36px; line-height: 44px; margin: 6px 0; letter-spacing: -1px; }
        h2 { font-size: 20px; margin: 0 0 16px; }
        p { font-size: 18px; color: #435071; margin: 0 0 26px; }
        article { display: grid; grid-template-columns: 580px 312px; gap: 20px; }
        section { height: 368px; padding: 28px 30px; border-radius: 16px; background: #fff; }
        svg { display: block; }
        .rows { margin-top: 20px; }
        .row { border-top: 1px solid #e1e5f0; padding: 10px 0; color: #435071; }
        .row b { color: #18244a; }
        i { display: inline-block; height: 11px; width: 11px; border-radius: 50%; margin-right: 8px; }
        footer { margin-top: 18px; font-size: 13px; }
    </style>
</head>
<body>
<main>
    <header><b>SALES REPORT</b><span>June 2026</span></header>
    <h1>Orders by channel</h1>
    <p>Customers placed {{ number_format($total) }} orders in June. Online sales accounted for {{ round($channels['Online'] * 100 / $total) }}% of orders.</p>
    <article>
        <section>
            <h2>Orders by region</h2>
            {{ $orders }}
        </section>
        <section>
            <h2>Share of orders</h2>
            {{ $share }}
            <div class="rows">
                @foreach ($channels as $channel => $count)
                    <div class="row">
                        <span><i style="background: {{ $colors[$loop->index] }}"></i>{{ $channel }}</span>
                        <b>{{ number_format($count) }} &nbsp; · &nbsp; {{ round($count * 100 / $total) }}%</b>
                    </div>
                @endforeach
            </div>
        </section>
    </article>
    <footer>Sample data &nbsp; / &nbsp; Chart.js configuration &nbsp; / &nbsp; Laravel BloodPDF</footer>
</main>
</body>
</html>
