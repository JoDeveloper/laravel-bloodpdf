@php
    use JoDeveloper\LaravelPdf\Facades\Pdf;

    $teal = '#087d74';
    $navy = '#385bb7';
    $orange = '#db692c';
    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
    $dates = ['2026-01-01', '2026-01-05', '2026-01-12', '2026-01-18', '2026-01-31'];
    $datesAxis = ['time' => ['unit' => 'day'], 'ticks' => ['source' => 'data']];
    $sales = ['data' => [14, 23, 21, 32, 37], 'borderColor' => $teal, 'pointRadius' => 4];
    $charts = [
        [
            'Daily orders', 'Time', $dates, [$sales],
            ['x' => ['type' => 'time'] + $datesAxis, 'y' => ['min' => 0, 'max' => 40]],
        ],
        [
            'The same five observations', 'Time series', $dates, [
                ['borderColor' => $navy] + $sales,
            ], ['x' => ['type' => 'timeseries'] + $datesAxis, 'y' => ['min' => 0, 'max' => 40]],
        ],
        [
            'Cumulative signups', 'Logarithmic', $months, [[
                'data' => [2, 14, 47, 280, 1200, 8500], 'borderColor' => $navy, 'pointRadius' => 5,
                'pointStyle' => 'rectRot', 'cubicInterpolationMode' => 'monotone',
            ]], ['y' => ['type' => 'logarithmic', 'min' => 1, 'max' => 10000]],
        ],
        [
            'Orders and revenue', 'Dual axis', $months, [
                ['type' => 'bar', 'data' => [9, 12, 10, 16, 15, 18], 'backgroundColor' => '#75bfba',
                    'borderRadius' => 4, 'yAxisID' => 'orders'],
                ['data' => [720, 1100, 1050, 1750, 1620, 2250], 'borderColor' => $orange,
                    'yAxisID' => 'revenue', 'pointRadius' => 4],
            ], [
                'orders' => ['position' => 'left', 'min' => 0, 'max' => 20, 'ticks' => ['color' => $teal, 'stepSize' => 5],
                    'title' => ['display' => true, 'text' => 'Orders', 'color' => $teal]],
                'revenue' => ['position' => 'right', 'min' => 0, 'max' => 2500, 'ticks' => ['color' => $orange, 'stepSize' => 500],
                    'title' => ['display' => true, 'text' => 'Revenue ($)', 'color' => $orange], 'grid' => ['drawOnChartArea' => false]],
            ],
        ],
        [
            'Orders by channel', 'Stacked area', $months, [
                ['label' => 'Online', 'data' => [16, 21, 18, 29, 24, 31], 'fill' => 'stack',
                    'backgroundColor' => '#93d4cc', 'borderColor' => $teal, 'pointBackgroundColor' => $teal],
                ['label' => 'Retail', 'data' => [9, 10, 16, 12, 17, 15], 'fill' => 'stack',
                    'backgroundColor' => '#b2c3f2', 'borderColor' => $navy, 'pointBackgroundColor' => $navy],
            ], ['y' => ['stacked' => true, 'max' => 50, 'ticks' => ['stepSize' => 10]]],
        ],
        [
            'Orders against target', 'Line styles', $months, [
                ['label' => 'Actual', 'data' => [25, 31, 34, 41, 41, 46], 'borderColor' => $teal,
                    'borderWidth' => 3, 'pointRadius' => 4, 'pointStyle' => ['circle', 'rectRot']],
                ['label' => 'Target', 'data' => [28, 28, 38, 38, 44, 44], 'borderColor' => $orange,
                    'stepped' => 'middle', 'borderDash' => [7, 5], 'borderCapStyle' => 'round', 'pointRadius' => 0],
            ], ['y' => ['min' => 20, 'max' => 50, 'ticks' => ['stepSize' => 10]]],
        ],
    ];
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Advanced charts | Laravel BloodPDF</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font: 14px/1.4 Arial, sans-serif; color: #172f43; }
        main { width: 1100px; height: 1112px; padding: 36px 40px; background: #eff4f5; }
        header, .row { display: flex; align-items: center; justify-content: space-between; }
        header { margin-bottom: 22px; }
        header b { font-size: 12px; color: #087d74; letter-spacing: 1.7px; }
        header span, footer { color: #486174; }
        h1, h2 { margin: 0; }
        h1 { font-size: 32px; line-height: 42px; letter-spacing: -0.6px; }
        h2 { font-size: 19px; line-height: 26px; }
        .grid { display: grid; grid-template-columns: 500px 500px; gap: 20px; }
        section { height: 290px; background: white; padding: 20px 24px; border-radius: 14px; }
        .row { margin-bottom: 12px; }
        .row span { color: #087d74; font-size: 13px; }
        svg { display: block; }
        footer { margin-top: 18px; font-size: 14px; }
    </style>
</head>
<body>
<main>
    <header>
        <div><b>LARAVEL BLOODPDF</b><h1>Scales and line styles</h1></div>
        <span>Sample retail data &nbsp; / &nbsp; January – June 2026</span>
    </header>
    <div class="grid">
        @foreach ($charts as [$title, $kind, $labels, $datasets, $scales])
            <section>
                <div class="row"><h2>{{ $title }}</h2><span>{{ $kind }}</span></div>
                {{ Pdf::chart([
                    'type' => 'line', 'data' => compact('labels', 'datasets'),
                    'options' => [
                        'font' => ['family' => 'Arial', 'size' => 13], 'color' => '#486174',
                        'scales' => $scales,
                        'plugins' => ['legend' => ['display' => isset($datasets[0]['label']), 'position' => 'bottom']],
                    ],
                ], 452, 212) }}
            </section>
        @endforeach
    </div>
    <footer>The first two charts use identical data. The left chart preserves elapsed time. The right chart spaces observations evenly.</footer>
</main>
</body>
</html>
