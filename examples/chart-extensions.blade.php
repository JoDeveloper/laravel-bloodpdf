@php
    use JoDeveloper\LaravelPdf\Facades\Pdf;

    $teal = '#087d74';
    $navy = '#385bb7';
    $orange = '#d26931';
    $gradient = ['type' => 'linear', 'stops' => [
        ['offset' => 0, 'color' => '#087d74'],
        ['offset' => 1, 'color' => '#a0e1d3'],
    ]];
    $radial = ['type' => 'radial', 'stops' => [
        ['offset' => 0, 'color' => '#a9bff9'],
        ['offset' => 1, 'color' => $navy],
    ]];
    $stripe = ['type' => 'pattern', 'motif' => 'diagonal', 'size' => 10, 'width' => 2, 'color' => $teal, 'backgroundColor' => '#cceae5'];
    $dots = ['type' => 'pattern', 'motif' => 'dots', 'size' => 14, 'width' => 2, 'color' => $orange, 'backgroundColor' => '#fce2cf'];
    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
    $legend = ['plugins' => ['legend' => ['position' => 'bottom']]];
    $charts = [
        ['Orders shipped', 'Linear gradient', [
            'type' => 'bar',
            'data' => ['labels' => $months, 'datasets' => [[
                'data' => [21, 34, 26, 31, 41, 46], 'backgroundColor' => $gradient, 'borderRadius' => 5,
            ]]],
        ]],
        ['Orders by channel', 'Patterns and radial gradient', [
            'type' => 'doughnut',
            'data' => ['labels' => ['Online', 'Retail', 'Partner'], 'datasets' => [[
                'data' => [47, 33, 20], 'backgroundColor' => [$radial, $stripe, $dots], 'borderWidth' => 3,
            ]]],
            'options' => $legend + ['cutout' => '55%'],
        ]],
        ['Demand and capacity', 'Dataset fill', [
            'type' => 'line',
            'data' => ['datasets' => [
                ['label' => 'Demand', 'data' => [[1, 27], [2, 52], [3, 47], [4, 28], [5, 25], [6, 55], [7, 50]],
                    'borderColor' => $teal, 'cubicInterpolationMode' => 'monotone',
                    'fill' => ['target' => 1, 'above' => '#a0e1d3', 'below' => '#fac7a9']],
                ['label' => 'Capacity', 'data' => [[1, 38], [3.5, 35], [5.5, 43], [7, 40]], 'borderColor' => $navy],
            ]],
            'options' => $legend + ['scales' => [
                'x' => ['type' => 'linear', 'min' => 1, 'max' => 7, 'ticks' => ['stepSize' => 1]],
                'y' => ['min' => 20, 'max' => 60, 'ticks' => ['stepSize' => 10]],
            ]],
        ]],
        ['Margin against 30% goal', 'Threshold fill', [
            'type' => 'line',
            'data' => ['labels' => $months, 'datasets' => [[
                'data' => [21, 37, 41, 22, 33, 39], 'borderColor' => $navy, 'pointRadius' => 4,
                'fill' => ['target' => ['value' => 30], 'above' => '#a0e1d3', 'below' => $dots],
            ]]],
            'options' => ['scales' => ['y' => ['min' => 15, 'max' => 45, 'ticks' => ['stepSize' => 5]]]],
        ]],
        ['Orders in New York', 'Local calendar', [
            'type' => 'line',
            'data' => ['labels' => ['2026-03-06', '2026-03-07', '2026-03-08', '2026-03-09', '2026-03-10'],
                'datasets' => [['data' => [14, 19, 16, 28, 32], 'pointRadius' => 4, 'borderWidth' => 3, 'borderColor' => $teal]]],
            'options' => ['scales' => [
                'x' => ['type' => 'time', 'time' => ['unit' => 'day'], 'adapters' => ['date' => ['name' => 'new-york']]],
                'y' => ['min' => 0, 'max' => 40],
            ]],
        ]],
        ['Progress against targets', 'PHP controller', [
            'type' => 'bullet', 'data' => ['rows' => [['Online', 84, 75], ['Retail', 62, 70], ['Partner', 76, 72]]],
        ]],
    ];
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Chart extensions | Laravel BloodPDF</title>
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
        <div><b>LARAVEL BLOODPDF</b><h1>Orders and performance</h1></div>
        <span>Sample retail data &nbsp; / &nbsp; January – June 2026</span>
    </header>
    <div class="grid">
        @foreach ($charts as [$title, $kind, $chart])
            <section>
                <div class="row"><h2>{{ $title }}</h2><span>{{ $kind }}</span></div>
                @php
                    if ($chart['type'] !== 'bullet') {
                        $chart['options'] = ($chart['options'] ?? []) + [
                            'font' => ['family' => 'Arial', 'size' => 13], 'color' => '#486174', 'plugins' => false,
                        ];
                    }
                @endphp
                {{ Pdf::chart($chart, 452, 212) }}
            </section>
        @endforeach
    </div>
    <footer>Green shows values above the comparison line. Orange shows values below it. The dark marks on the bars show each channel’s target.</footer>
</main>
</body>
</html>
