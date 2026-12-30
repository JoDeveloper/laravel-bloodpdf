@php
    use JoDeveloper\LaravelPdf\Facades\Pdf;

    $period ??= 'January to June 2026';
    $sales ??= [
        'Jan' => ['revenue' => 18400, 'shop' => 310, 'web' => 210, 'trade' => 100],
        'Feb' => ['revenue' => 22300, 'shop' => 385, 'web' => 250, 'trade' => 110],
        'Mar' => ['revenue' => 20800, 'shop' => 365, 'web' => 225, 'trade' => 100],
        'Apr' => ['revenue' => 27100, 'shop' => 445, 'web' => 300, 'trade' => 150],
        'May' => ['revenue' => 25400, 'shop' => 430, 'web' => 280, 'trade' => 128],
        'Jun' => ['revenue' => 32600, 'shop' => 520, 'web' => 375, 'trade' => 157],
    ];

    $months = array_keys($sales);
    $revenue = array_column($sales, 'revenue');
    $gross = array_sum($revenue);
    $channels = [
        'In store' => array_sum(array_column($sales, 'shop')),
        'Online' => array_sum(array_column($sales, 'web')),
        'Wholesale' => array_sum(array_column($sales, 'trade')),
    ];
    $orders = array_map(static fn ($row) => $row['shop'] + $row['web'] + $row['trade'], array_values($sales));
    $count = array_sum($orders);
    $palette = ['#137f76', '#6854cc', '#f0ab4d'];

    $plugins = ['legend' => ['display' => false]];
    $ticks = ['color' => '#516076', 'font' => ['size' => 13]];
    $axes = [
        'x' => ['ticks' => $ticks, 'grid' => ['display' => false]],
        'y' => ['beginAtZero' => true, 'ticks' => $ticks, 'grid' => ['color' => '#e2e8ec']],
    ];
    $trend = Pdf::chart([
        'type' => 'line',
        'data' => ['labels' => $months, 'datasets' => [[
            'data' => $revenue, 'borderColor' => $palette[0], 'borderWidth' => 4,
            'pointRadius' => 5, 'pointBackgroundColor' => $palette[0],
            'backgroundColor' => '#d2f4eb', 'fill' => true, 'tension' => 0.25,
        ]]],
        'options' => ['plugins' => $plugins, 'scales' => $axes],
    ], 652, 218);
    $volume = Pdf::chart([
        'type' => 'bar',
        'data' => ['labels' => $months, 'datasets' => [[
            'data' => $orders, 'backgroundColor' => $palette[1], 'borderRadius' => 5,
        ]]],
        'options' => ['plugins' => $plugins, 'scales' => $axes],
    ], 322, 225);
    $share = $count ? Pdf::chart([
        'type' => 'doughnut',
        'data' => ['labels' => array_keys($channels), 'datasets' => [[
            'data' => array_values($channels), 'backgroundColor' => $palette, 'borderWidth' => 3,
        ]]],
        'options' => ['plugins' => $plugins, 'cutout' => '66%'],
    ], 256, 148) : null;
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Sales dashboard | {{ $period }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; color: #152943; font: 15px/1.4 Helvetica, sans-serif; background: #f0f4f7; }
        header { padding: 38px 46px 34px; background: #102340; color: #fff; }
        .row, .brand, footer { display: flex; align-items: center; justify-content: space-between; }
        .brand { font-size: 18px; font-weight: bold; }
        svg { display: block; }
        .brand svg { margin-right: 10px; }
        header span { color: #d6e5f5; }
        h1 { margin: 24px 0 22px; font-size: 43px; line-height: 52px; }
        .metrics { display: grid; grid-template-columns: 37% 29% 34%; padding-top: 22px; border-top: 1px solid #435570; }
        .metrics b { display: block; margin-top: 4px; font-size: 32px; }
        .metrics div:first-child b { color: #70e6c9; }
        main { padding: 26px 46px 0; }
        section { padding: 22px 24px; background: white; border-radius: 16px; }
        h2 { font-size: 20px; margin: 0; }
        p { color: #55667a; margin: 4px 0 14px; font-size: 14px; }
        .pair { display: grid; grid-template-columns: 370px 310px; gap: 20px; margin-top: 20px; }
        .pair section { min-height: 337px; }
        .legend { margin-top: 8px; }
        .legend .row { font-size: 14px; padding: 6px 0; border-top: 1px solid #e3e8ee; }
        i { display: inline-block; width: 10px; height: 10px; margin-right: 8px; border-radius: 50%; }
        footer { margin: 26px 46px 0; font-size: 13px; color: #516076; }
    </style>
</head>
<body>
<header>
    <div class="row">
        <div class="brand">
            <svg width="36" height="36" viewBox="0 0 36 36">
                <circle cx="18" cy="18" r="17" fill="#ffbf66"/>
                <path d="M6 22 L30 14 M7 26 L31 18 M8 30 L32 22 M10 34 L34 26" stroke="#102340" stroke-width="2"/>
            </svg>
            Beacon Coffee
        </div>
        <span>{{ $period }}</span>
    </div>
    <h1>Sales dashboard</h1>
    <div class="metrics">
        <div><span>Revenue</span><b>${{ number_format($gross) }}</b></div>
        <div><span>Orders</span><b>{{ number_format($count) }}</b></div>
        <div><span>Average order value</span><b>{{ $count ? '$'.number_format($gross / $count, 2) : 'N/A' }}</b></div>
    </div>
</header>
<main>
    <section>
        <h2>Monthly revenue</h2>
        <p>Sales in USD across all channels</p>
        {{ $trend }}
    </section>
    <div class="pair">
        <section>
            <h2>Order volume</h2>
            <p>Completed orders by month</p>
            {{ $volume }}
        </section>
        <section>
            <h2>Orders by channel</h2>
            <p>Share of completed orders</p>
            @if ($share)
                {{ $share }}
            @else
                <p>No orders in this period.</p>
            @endif
            <div class="legend">
                @foreach ($channels as $channel => $value)
                    <div class="row">
                        <span><i style="background: {{ $palette[$loop->index] }}"></i>{{ $channel }}</span>
                        <b>{{ number_format($value) }} &nbsp; / &nbsp; {{ $count ? round(100 * $value / $count) : 0 }}%</b>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</main>
<footer><span>Beacon Coffee &nbsp; / &nbsp; Sales analytics</span><span>{{ $period }}</span></footer>
</body>
</html>
