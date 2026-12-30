@php
    $period ??= 'June 2026';
    $trails ??= [
        ['name' => 'Cedar Ridge', 'km' => 8.2, 'hours' => 56, 'drains' => 14],
        ['name' => 'Spruce Lake', 'km' => 6.3, 'hours' => 40, 'drains' => 12],
        ['name' => 'Fern Hollow', 'km' => 4.1, 'hours' => 28, 'drains' => 11],
    ];
    $note ??= 'The last snow has melted on Cedar Ridge. Crews cleared the upper switchbacks and reopened the route to the summit.';
    $next ??= 'Replace the two footbridge planks at Spruce Lake before the July trail walk.';
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Trail report | {{ $period }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 48px 54px; color: #163e36; font: 16px/1.5 Helvetica, sans-serif; }
        header, footer, .brand { display: flex; align-items: center; justify-content: space-between; }
        .brand { font-size: 20px; font-weight: bold; }
        .brand svg { margin-right: 10px; }
        .label { font-size: 12px; font-weight: bold; letter-spacing: 1.7px; }
        h1, h2, p { margin: 0; }
        h1 { font: 60px/1.1 Helvetica, sans-serif; margin: 32px 0 22px; letter-spacing: -0.5px; }
        svg { display: block; }
        .metrics { display: grid; grid-template-columns: 34% 36% 30%; margin: 28px 0; }
        .metrics div + div { border-left: 1px solid #b6c9c1; padding-left: 32px; }
        .metrics b { display: block; font-size: 36px; line-height: 44px; letter-spacing: -0.8px; }
        .metrics span, footer { font-size: 14px; color: #46665f; }
        p { font-size: 17px; line-height: 26px; }
        h2 { margin: 26px 0 6px; font-size: 21px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 11px 0; text-align: right; border-bottom: 1px solid #d2ded7; }
        th { font-size: 14px; color: #46665f; border-bottom: 2px solid #163e36; }
        th:first-child, td:first-child { text-align: left; }
        aside { margin-top: 28px; padding: 17px 22px; background: #edf4ec; border-left: 4px solid #26755e; }
        aside p { margin-top: 4px; font-size: 16px; }
        footer { margin-top: 38px; border-top: 1px solid #b6c9c1; padding-top: 15px; }
    </style>
</head>
<body>
<header>
    <div class="brand">
        <svg width="42" height="30" viewBox="0 0 42 30">
            <path fill="#163e36" d="M0 28 L16 1 L32 28 H23 L16 16 L9 28 Z"/>
            <path fill="#47987c" d="M25 11 L29 4 L42 28 H34 Z"/>
        </svg>
        Ridgeline Trust
    </div>
    <span class="label">{{ strtoupper($period) }}</span>
</header>
<h1>Monthly trail report</h1>

<svg width="684" height="245" viewBox="0 0 684 245" role="img" aria-label="Sunrise over a forest trail and mountain lake">
    <rect width="684" height="245" fill="#fbe9c9"/>
    <circle cx="490" cy="90" r="62" fill="#f79765"/>
    <path fill="#eebc88" d="M0 116 L55 93 L91 106 L204 59 L256 79 L314 55 L418 109 L503 77 L565 96 L637 56 L684 75 V245 H0 Z"/>
    <path fill="#83aba0" d="M0 103 L92 64 L132 80 L235 21 L311 77 L359 56 L469 126 L582 83 L612 92 L684 51 V245 H0 Z"/>
    <path fill="#fff5df" d="M157 66 L235 21 L298 67 L250 50 L238 57 L220 43 L205 60 L198 53 Z"/>
    <path fill="#52857c" d="M0 88 L144 127 L217 89 L317 134 L352 129 L414 146 L529 110 L588 135 L684 103 V245 H0 Z"/>
    <path fill="#a5d3c5" d="M0 145 H684 V245 H0 Z"/>
    <path stroke="#fff5df" stroke-width="2" d="M425 153 H522 M397 160 H486 M452 168 H544 M368 177 H478 M426 186 H505"/>
    <path fill="#225d53" d="M0 109 L93 128 L243 158 L357 171 L150 195 L0 201 Z M684 108 L566 157 L502 161 L684 193 Z"/>
    <path fill="#113f39" d="M0 154 Q168 221 320 210 T684 173 V245 H0 Z"/>
    @foreach ([[15, 176, 98], [64, 185, 72], [116, 198, 110], [156, 204, 67], [200, 217, 50], [582, 204, 67], [625, 192, 100], [670, 179, 74]] as [$x, $y, $height])
        <path transform="translate({{ $x }} {{ $y }}) scale({{ $height / 100 }})" fill="#113f39"
              d="M0 -100 L-14 -63 H-8 L-21 -32 H-13 L-27 0 H27 L13 -32 H21 L8 -63 H14 Z"/>
    @endforeach
    <path fill="#f9cf98" d="M206 245 Q370 217 330 209 Q394 215 272 245 Z"/>
    <path fill="none" stroke="#173f36" stroke-width="2" d="M357 27 Q364 25 369 32 Q372 25 381 24 M388 44 Q393 42 397 47 Q400 42 406 42"/>
</svg>

<section class="metrics">
    <div><b>{{ number_format(array_sum(array_column($trails, 'km')), 1) }} km</b><span>Trail cleared</span></div>
    <div><b>{{ number_format(array_sum(array_column($trails, 'hours'))) }}</b><span>Volunteer hours</span></div>
    <div><b>{{ number_format(array_sum(array_column($trails, 'drains'))) }}</b><span>Drains repaired</span></div>
</section>
<p>{{ $note }}</p>
<h2>Work by trail</h2>
<table>
    <thead><tr><th>Trail</th><th>Distance</th><th>Hours</th><th>Drains</th></tr></thead>
    <tbody>
        @foreach ($trails as $trail)
            <tr>
                <td>{{ $trail['name'] }}</td>
                <td>{{ number_format($trail['km'], 1) }} km</td>
                <td>{{ $trail['hours'] }}</td>
                <td>{{ $trail['drains'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
<aside>
    <b class="label">NEXT MONTH</b>
    <p>{{ $next }}</p>
</aside>
<footer><span>Ridgeline Trust</span><span>Field operations &nbsp; / &nbsp; {{ $period }}</span></footer>
</body>
</html>
