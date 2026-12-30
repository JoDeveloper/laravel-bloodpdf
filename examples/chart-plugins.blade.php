@php
    use JoDeveloper\LaravelPdf\Facades\Pdf;

    $teal = '#087d74';
    $blue = '#385bb7';
    $orange = '#c05726';
    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
    $bold = ['family' => 'Arial', 'size' => 13, 'weight' => 'bold'];
    $charts = [
        ['Monthly passenger trips', 'PNG pattern', [
            'type' => 'bar',
            'data' => ['labels' => $months, 'datasets' => [[
                'data' => [1280, 1530, 1460, 1720, 1850, 2160], 'borderRadius' => 5,
            ]]],
            'options' => [
                'scales' => ['y' => ['min' => 0, 'max' => 2500, 'ticks' => ['stepSize' => 500]]],
                'plugins' => [
                    'ferry-report' => ['waves' => true],
                    'datalabels' => ['anchor' => 'end', 'align' => 'top', 'font' => $bold],
                ],
            ],
        ]],
        ['Trips by ticket type', 'PHP drawing hook', [
            'type' => 'doughnut',
            'data' => ['labels' => ['Single', 'Pass', 'Junior'], 'datasets' => [[
                'data' => [5200, 3100, 1700], 'backgroundColor' => [$teal, $blue, $orange], 'borderWidth' => 3,
            ]]],
            'options' => ['cutout' => '56%', 'plugins' => [
                'legend' => ['position' => 'bottom', 'labels' => ['font' => ['size' => 12]]],
                'ferry-report' => ['total' => true],
                'datalabels' => ['formatter' => '{percent}%', 'color' => '#ffffff', 'font' => $bold],
            ]],
        ]],
        ['On-time arrivals (%)', 'Target and highlight', [
            'type' => 'line',
            'data' => ['labels' => $months, 'datasets' => [[
                'data' => [82, 87, 86, 93, 92, 96], 'borderColor' => $blue, 'borderWidth' => 3,
                'pointBackgroundColor' => $blue, 'pointRadius' => 4, 'cubicInterpolationMode' => 'monotone',
            ]]],
            'options' => [
                'scales' => ['y' => ['min' => 80, 'max' => 100, 'ticks' => ['stepSize' => 5]]],
                'plugins' => ['annotation' => ['annotations' => [
                    'onTarget' => ['type' => 'box', 'yMin' => 90, 'yMax' => 100, 'borderWidth' => 0,
                        'backgroundColor' => '#def4ed', 'drawTime' => 'beforeDatasetsDraw'],
                    'target' => ['type' => 'line', 'scaleID' => 'y', 'value' => 90, 'borderDash' => [6, 4],
                        'borderColor' => $teal, 'label' => ['content' => 'Goal 90%', 'position' => 'start', 'backgroundColor' => $teal]],
                    'best' => ['type' => 'point', 'xValue' => 'Jun', 'yValue' => 96, 'radius' => 6,
                        'backgroundColor' => $blue, 'borderColor' => '#ffffff'],
                ]]],
            ],
        ]],
        ['Share of trips by route', 'Percentage labels', [
            'type' => 'bar',
            'data' => ['labels' => ['Harbour', 'East Bay', 'Lighthouse', 'North Pier'], 'datasets' => [[
                'data' => [3900, 2800, 2100, 1200], 'backgroundColor' => [$teal, $blue, '#5374ba', '#60768d'],
                'borderRadius' => 5, 'barPercentage' => 0.8,
            ]]],
            'options' => [
                'indexAxis' => 'y', 'scales' => ['x' => ['display' => false, 'min' => 0, 'max' => 4000]],
                'plugins' => ['datalabels' => [
                    'formatter' => '{percent}%', 'anchor' => 'end', 'align' => 'start', 'offset' => 10,
                    'font' => $bold, 'color' => '#ffffff',
                ]],
            ],
        ]],
    ];
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Ferry service | Laravel BloodPDF</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font: 14px/1.4 Arial, sans-serif; color: #172f43; }
        main { width: 1100px; height: 800px; padding: 36px 40px; background: #eff4f5; }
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
        <div><b>LARAVEL BLOODPDF</b><h1>Coastal ferry service</h1></div>
        <span>Sample operating data &nbsp; / &nbsp; January – June 2026</span>
    </header>
    <div class="grid">
        @foreach ($charts as [$title, $kind, $chart])
            <section>
                <div class="row"><h2>{{ $title }}</h2><span>{{ $kind }}</span></div>
                @php
                    $chart['options'] += ['font' => ['family' => 'Arial', 'size' => 13], 'color' => '#486174'];
                    $chart['options']['plugins'] += ['legend' => false];
                @endphp
                {{ Pdf::chart($chart, 452, 212) }}
            </section>
        @endforeach
    </div>
    <footer>On-time arrivals met the 90% goal from April through June. Harbour accounted for 39% of the 10,000 passenger trips.</footer>
</main>
</body>
</html>
