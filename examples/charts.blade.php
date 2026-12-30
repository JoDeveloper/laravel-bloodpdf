@php
    use JoDeveloper\LaravelPdf\Facades\Pdf;

    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
    $done = [9, 14, 12, 19, 17, 26];
    $plan = [10, 12, 14, 16, 19, 24];
    $states = ['Completed' => array_sum($done), 'In progress' => 24, 'Blocked' => 7];
    $palette = ['#077c71', '#9bcfc1', '#e77a46'];
    $text = ['fontFamily' => 'Arial', 'fontSize' => 14, 'color' => '#506d76'];

    $monthly = Pdf::chart([
        'textStyle' => $text,
        'grid' => ['left' => 32, 'right' => 8, 'top' => 20, 'bottom' => 36],
        'xAxis' => [
            'type' => 'category', 'data' => $months, 'axisTick' => ['show' => false],
            'axisLine' => ['show' => false], 'axisLabel' => $text + ['margin' => 12],
        ],
        'yAxis' => [
            'type' => 'value', 'max' => 30, 'interval' => 10, 'axisLabel' => $text,
            'splitLine' => ['lineStyle' => ['color' => '#dfe8e8']],
        ],
        'series' => [
            [
                'type' => 'bar', 'data' => $done, 'barWidth' => 46,
                'itemStyle' => ['color' => $palette[0], 'borderRadius' => [5, 5, 0, 0]],
                'label' => ['show' => true, 'position' => 'insideBottom', 'distance' => 9,
                    'fontSize' => 14, 'fontWeight' => 'bold', 'color' => '#ffffff'],
            ],
            [
                'type' => 'line', 'data' => $plan, 'symbol' => 'circle', 'symbolSize' => 8,
                'lineStyle' => ['color' => '#e77a46', 'width' => 3],
                'itemStyle' => ['color' => '#e77a46'],
            ],
        ],
    ], 530, 226);

    $slices = array_values($states);
    $slices[0] = [
        'value' => $states['Completed'],
        'label' => [
            'show' => true, 'position' => 'center',
            'formatter' => round(100 * $states['Completed'] / array_sum($states)).'%',
            'fontSize' => 26, 'fontWeight' => 'bold', 'fontFamily' => 'Arial', 'color' => '#122f39',
        ],
    ];
    $status = Pdf::chart([
        'color' => $palette,
        'series' => [[
            'type' => 'pie', 'radius' => ['68%', '93%'], 'label' => ['show' => false],
            'data' => $slices,
        ]],
    ], 234, 158);
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Project delivery | January to June 2026</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font: 15px/1.4 Arial, sans-serif; color: #122f39; }
        main { width: 1000px; height: 600px; background: #f0f5f4; padding: 36px 44px; }
        header, .row { display: flex; justify-content: space-between; align-items: center; }
        h1, h2, p { margin: 0; }
        h1 { font-size: 36px; line-height: 46px; letter-spacing: -1px; }
        h2 { font-size: 20px; line-height: 28px; }
        .kicker { color: #077c71; font-weight: bold; font-size: 12px; letter-spacing: 2px; margin-bottom: 4px; }
        .date { color: #506d76; font-size: 15px; }
        .summary { font-size: 18px; line-height: 26px; margin: 10px 0 24px; color: #345661; }
        .charts { display: grid; grid-template-columns: 590px 300px; gap: 22px; }
        section { background: white; padding: 28px 30px; border-radius: 16px; height: 360px; }
        .side { padding: 28px 33px; }
        .row { margin-top: 7px; font-size: 14px; color: #345661; }
        b { font-size: 15px; color: #122f39; }
        .key { display: inline-block; width: 11px; height: 11px; border-radius: 3px; margin-right: 7px; }
        .legend { margin: 8px 0 14px; font-size: 14px; color: #345661; }
        .plan { background: #e77a46; border-radius: 50%; margin-left: 22px; }
        svg { display: block; }
        .side svg { margin: 12px 0 14px; }
        footer { margin-top: 19px; font-size: 13px; color: #506d76; }
    </style>
</head>
<body>
<main>
    <header>
        <div>
            <p class="kicker">PORTFOLIO REVIEW</p>
            <h1>Project delivery</h1>
        </div>
        <p class="date">January – June 2026</p>
    </header>
    <p class="summary">Teams completed {{ array_sum($done) }} of {{ array_sum($states) }} projects in the first half of the year, {{ array_sum($done) - array_sum($plan) }} ahead of plan.</p>
    <div class="charts">
        <section>
            <h2>Monthly completions</h2>
            <div class="legend"><i class="key" style="background: {{ $palette[0] }}"></i>Completed<i class="key plan"></i>Planned</div>
            {{ $monthly }}
        </section>
        <section class="side">
            <h2>Project status</h2>
            {{ $status }}
            @foreach ($states as $label => $value)
                <div class="row">
                    <span><i class="key" style="background: {{ $palette[$loop->index] }}"></i>{{ $label }}</span>
                    <b>{{ $value }}</b>
                </div>
            @endforeach
        </section>
    </div>
    <footer>Sample data &nbsp; / &nbsp; Native vector charts &nbsp; / &nbsp; Laravel BloodPDF Native</footer>
</main>
</body>
</html>
