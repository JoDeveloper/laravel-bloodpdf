@php
    use JoDeveloper\LaravelPdf\Facades\Pdf;

    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
    $trips = [1280, 1530, 1460, 1720, 1850, 2160];
    $onTime = [82, 87, 86, 93, 92, 96];
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Coastal ferry service | First-half report</title>
    <style>
        @page {
            size: 680px 800px;
            margin: 64px 46px 58px;
            @top-left { content: element(masthead); }
            @top-right { content: "JAN – JUN 2026"; color: #53677a; font: bold 11px Arial; }
            @bottom-left { content: string(chapter); font: 12px Arial; color: #53677a; }
            @bottom-right { content: counter(page) "   /   " counter(pages); font: bold 12px Arial; color: #087d74; }
            @footnote { border-top: 1px solid #c4d7da; padding-top: 10px; margin-top: 20px; }
        }
        @page :nth(2) { @top-right { content: "SERVICE QUALITY"; } }
        * { box-sizing: border-box; }
        body { margin: 0; color: #172f43; font: 16px/1.5 Arial, sans-serif; }
        header { position: running(masthead); font: bold 12px Arial; color: #087d74; letter-spacing: 1.6px; }
        section { break-before: page; }
        h1 { font-size: 37px; margin: 0 0 8px; line-height: 1.16; letter-spacing: -1px;
             string-set: chapter content(); bookmark-level: 1; bookmark-label: content(); }
        h2 { font-size: 18px; line-height: 1.25; margin: 0 0 12px; bookmark-level: none; }
        p { margin: 0 0 20px; color: #455d70; }
        .summary { background: #e6f4f1; border-left: 4px solid #087d74; padding: 16px 20px; margin: 22px 0; }
        .summary b { font-size: 26px; color: #075f59; }
        .summary p { margin: 2px 0 0; font-size: 14px; }
        .note { float: footnote; font-size: 12px; line-height: 1.4; color: #455d70; }
        ::footnote-call { content: counter(footnote); font-size: 10px; vertical-align: super; color: #087d74; }
        ::footnote-marker { content: counter(footnote) ". "; font-weight: bold; }
        svg { display: block; margin: 6px 0 22px; }
        a { color: #095e5c; text-decoration: none; }
        .next { display: block; font-weight: bold; border-top: 1px solid #c4d7da; padding: 14px 0 0; }
        .next::before { content: target-text(attr(href)) " "; }
        .next::after { content: leader(dotted) " Page " target-counter(attr(href), page); }
        .back::after { content: " on page " target-counter(attr(href), page); }
    </style>
</head>
<body>
<header>COASTAL FERRY SERVICE</header>
<h1 id="trips">Passenger trips</h1>
<p>The ferry carried more passengers in June than in any other month in the first half of 2026.</p>
<div class="summary">
    <b>{{ number_format(array_sum($trips)) }} trips</b>
    <p>Passengers made 5,730 trips in the second quarter, up 34% from the first.</p>
</div>
<h2>Monthly boardings</h2>
{{ Pdf::chart([
    'type' => 'bar',
    'data' => ['labels' => $months, 'datasets' => [[
        'data' => $trips, 'borderRadius' => 5,
        'backgroundColor' => ['#8dc9bf', '#8dc9bf', '#8dc9bf', '#087d74', '#087d74', '#087d74'],
    ]]],
    'options' => [
        'font' => ['family' => 'Arial', 'size' => 13],
        'scales' => ['y' => ['min' => 0, 'max' => 2500, 'ticks' => ['stepSize' => 500]]],
        'plugins' => ['legend' => false, 'datalabels' => ['anchor' => 'end', 'align' => 'top']],
    ],
], 588, 226) }}
<p>June saw 880 more trips than January. A return journey counts as two trips<span class="note">These sample figures count boardings across all four routes, including pass holders.</span>.</p>
<a class="next" href="#reliability"></a>
<section>
    <h1 id="reliability">On-time arrivals</h1>
    <p>From April through June, at least nine out of ten sailings arrived on time<span class="note">A sailing counts as on time when the ferry docks within five minutes of its scheduled arrival.</span>.</p>
    <div class="summary">
        <b>96% in June</b>
        <p>On-time performance rose by 14 percentage points from January to June.</p>
    </div>
    <h2>Monthly on-time rate (%)</h2>
    {{ Pdf::chart([
        'type' => 'line',
        'data' => ['labels' => $months, 'datasets' => [[
            'data' => $onTime, 'borderColor' => '#385bb7', 'borderWidth' => 3,
            'pointRadius' => 4, 'pointBackgroundColor' => '#385bb7',
        ]]],
        'options' => [
            'font' => ['family' => 'Arial', 'size' => 13],
            'scales' => ['y' => ['min' => 80, 'max' => 100, 'ticks' => ['stepSize' => 5]]],
            'plugins' => ['legend' => false, 'annotation' => ['annotations' => [
                'goal' => ['type' => 'line', 'scaleID' => 'y', 'value' => 90,
                    'borderDash' => [6, 4], 'borderColor' => '#087d74',
                    'label' => ['position' => 'start', 'backgroundColor' => '#087d74', 'content' => 'Goal 90%']],
            ]]],
        ],
    ], 588, 226) }}
    <p>April marked the biggest gain, with a seven-point rise from March. The rate stayed above the goal as passenger numbers grew.</p>
    <a class="back" href="#trips">See monthly boardings</a>
</section>
</body>
</html>
