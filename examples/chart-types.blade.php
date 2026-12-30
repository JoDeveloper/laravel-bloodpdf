@php
    use JoDeveloper\LaravelPdf\Facades\Pdf;

    $teal = '#06796d';
    $blue = '#4264bd';
    $orange = '#e97b45';
    $colors = [$teal, $blue, $orange, '#82c6bd'];
    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
    $channels = ['Web', 'Retail', 'Partner', 'Direct'];
    $mix = ['data' => [42, 28, 18, 12], 'backgroundColor' => $colors, 'borderWidth' => 2];
    $radial = ['r' => ['min' => 0, 'max' => 100, 'ticks' => ['display' => false, 'stepSize' => 20]]];
    $linear = ['x' => ['min' => 0, 'max' => 10], 'y' => ['min' => 0, 'max' => 100]];
    $charts = [
        'bar' => [
            'Orders by month', $months,
            [['data' => [21, 34, 26, 39, 31, 45], 'backgroundColor' => $teal, 'borderRadius' => 4]],
        ],
        'line' => [
            'Repeat customers', $months,
            [['data' => [18, 33, 29, 48, 44, 56], 'borderColor' => $blue, 'borderWidth' => 3,
                'pointRadius' => 4, 'tension' => 0.32, 'fill' => true]],
        ],
        'scatter' => [
            'Visits and order value', [],
            [['data' => [[1, 16], [2, 40], [2.3, 24], [3.8, 48], [4.2, 29], [5, 67], [5.8, 42], [6.3, 49], [7.5, 77], [8, 60], [9, 84]],
                'pointRadius' => 5, 'backgroundColor' => $teal]], ['scales' => $linear],
        ],
        'bubble' => [
            'Visits, order value and volume', [],
            [['data' => [
                ['x' => 1, 'y' => 19, 'r' => 7], ['x' => 2.5, 'y' => 50, 'r' => 15],
                ['x' => 4, 'y' => 32, 'r' => 10], ['x' => 5.5, 'y' => 70, 'r' => 19],
                ['x' => 7, 'y' => 50, 'r' => 12], ['x' => 8.6, 'y' => 77, 'r' => 23],
            ], 'backgroundColor' => [$teal, $blue, $orange]]], ['scales' => $linear],
        ],
        'pie' => ['Share of orders', $channels, [$mix]],
        'doughnut' => ['Order share, June and May', $channels, [
            $mix, ['data' => [31, 33, 14, 22], 'backgroundColor' => $colors, 'borderWidth' => 2],
        ], ['cutout' => '48%']],
        'radar' => [
            'Customer survey', ['Speed', 'Service', 'Choice', 'Value', 'Quality'],
            [['data' => [92, 78, 64, 88, 75], 'borderColor' => $teal, 'fill' => true,
                'pointRadius' => 4, 'borderWidth' => 2]], ['scales' => $radial],
        ],
        'polarArea' => [
            'Satisfaction by channel', $channels,
            [['data' => [89, 71, 52, 78], 'backgroundColor' => $colors]], ['scales' => $radial],
        ],
    ];
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Native charts | Laravel BloodPDF</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font: 14px/1.35 Arial, sans-serif; color: #152e43; }
        main { width: 1000px; height: 1336px; padding: 34px 44px; background: #f0f5f6; }
        header, .row { display: flex; justify-content: space-between; align-items: center; }
        header { height: 60px; margin-bottom: 22px; }
        header b { font-size: 12px; color: #06796d; letter-spacing: 1.5px; }
        header span, footer { color: #486174; }
        h1, h2 { margin: 0; }
        h1 { font-size: 32px; line-height: 40px; letter-spacing: -0.7px; }
        h2 { font-size: 18px; line-height: 24px; }
        .grid { display: grid; grid-template-columns: 448px 448px; gap: 16px; }
        section { height: 274px; background: #fff; border-radius: 14px; padding: 20px 24px; }
        .row { margin-bottom: 10px; }
        .row span { font: 13px Arial; color: #06796d; }
        svg { display: block; }
        footer { font-size: 13px; margin-top: 18px; }
    </style>
</head>
<body>
<main>
    <header>
        <div><b>LARAVEL BLOODPDF</b><h1>Native chart gallery</h1></div>
        <span>Chart.js configuration arrays &nbsp; / &nbsp; PHP + Blood</span>
    </header>
    <div class="grid">
        @foreach ($charts as $type => $spec)
            @php
                [$title, $labels, $datasets] = $spec;
                $options = ($spec[3] ?? []) + [
                    'color' => '#486174', 'font' => ['family' => 'Arial', 'size' => 12],
                    'plugins' => ['legend' => ['display' => in_array($type, ['pie', 'doughnut', 'polarArea']), 'position' => 'bottom']],
                ];
            @endphp
            <section>
                <div class="row"><h2>{{ $title }}</h2><span>{{ $type }}</span></div>
                {{ Pdf::chart(['type' => $type, 'data' => compact('labels', 'datasets'), 'options' => $options], 400, 200) }}
            </section>
        @endforeach
    </div>
    <footer>Sample retail data &nbsp; / &nbsp; Bubble radius represents order volume. The outer ring shows June and the inner ring shows May.</footer>
</main>
</body>
</html>
