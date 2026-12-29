<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Project delivery | Sample dashboard</title>
    <style>
        @page { margin: 0; }
        * { box-sizing: border-box; print-color-adjust: exact; -webkit-print-color-adjust: exact; }
        body { margin: 0; font: 16px/1.4 Arial, sans-serif; color: #182f39; }
        main { width: 960px; height: 600px; background: #f2f5f5; padding: 36px 40px; }
        header { display: flex; align-items: center; justify-content: space-between; }
        h1, h2, p { margin: 0; }
        h1 { font-size: 32px; line-height: 42px; letter-spacing: -1px; }
        h2 { font-size: 20px; line-height: 28px; }
        .ar { font-size: 28px; font-weight: bold; color: #12675c; }
        .eyebrow { font-size: 12px; line-height: 18px; font-weight: bold; letter-spacing: 1.6px; color: #53707b; margin-bottom: 4px; }
        .cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; margin: 24px 0; }
        .card, .panel { border-radius: 16px; background: white; box-shadow: 0 3px 10px rgba(26,62,66,.06); }
        .card { height: 132px; padding: 21px 24px; font-size: 16px; }
        .first { background: linear-gradient(115deg,#103a42,#127c70); color: #fff; }
        .number { font-size: 40px; font-weight: bold; line-height: 50px; margin-top: 6px; }
        .good { color: #08775e; }
        .late { color: oklch(58% 0.19 35); }
        .panel { padding: 22px 24px; height: 284px; }
        .labels { display: flex; justify-content: space-between; align-items: center; }
        .legend { font-size: 14px; color: #49656a; }
        .dot { display: inline-block; width: 10px; height: 10px; margin-right: 6px; border-radius: 50%; background: #0b8274; }
        canvas, svg { display: block; margin-top: 14px; }
    </style>
</head>
<body>
<main>
    <header>
        <div>
            <p class="eyebrow">PORTFOLIO &nbsp;/&nbsp; FIRST HALF</p>
            <h1>Project delivery</h1>
        </div>
        <div class="ar" dir="rtl" lang="ar">ملخص أداء المشاريع</div>
    </header>
    <div class="cards">
        <div class="card first">Total projects<div class="number">128</div></div>
        <div class="card">On schedule<div class="number good">116</div></div>
        <div class="card">Behind schedule<div class="number late">12</div></div>
    </div>
    <section class="panel">
        <div class="labels">
            <h2>Monthly completions</h2>
            <span class="legend"><span class="dot"></span>Projects completed</span>
        </div>
        @php
            $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
            $totals = [9, 14, 12, 19, 17, 26];
        @endphp
        @if ($staticChart ?? false)
            <svg width="832" height="200" viewBox="0 0 832 200" xmlns="http://www.w3.org/2000/svg">
                @foreach ([0, 10, 20, 30] as $tick)
                    <rect x="32" y="{{ 164 - $tick * 4.8 }}" width="800" height="1" fill="#dae4e6"/>
                    <text x="21" y="{{ 169 - $tick * 4.8 }}" font-size="14" text-anchor="end" fill="#53707b">{{ $tick }}</text>
                @endforeach
                @foreach ($totals as $i => $value)
                    @php($x = 98 + $i * 133)
                    <rect x="{{ $x - 35 }}" y="{{ 164 - $value * 4.8 }}" width="70" height="{{ $value * 4.8 }}"
                          rx="6" fill="{{ $loop->last ? '#0b8274' : '#9fdbcd' }}"/>
                    <text x="{{ $x }}" y="{{ 154 - $value * 4.8 }}" font-size="14" text-anchor="middle" fill="#183d46">{{ $value }}</text>
                    <text x="{{ $x }}" y="190" font-size="14" text-anchor="middle" fill="#53707b">{{ $months[$i] }}</text>
                @endforeach
            </svg>
        @else
            <canvas id="plot" width="832" height="200"></canvas>
        @endif
    </section>
</main>
@unless ($staticChart ?? false)
<script>
    const totals = @json($totals);
    const months = @json($months);
    const ctx = document.getElementById('plot').getContext('2d');
    ctx.font = '14px Arial';
    ctx.textAlign = 'right';

    for (let tick = 0; tick <= 30; tick += 10) {
        const y = 164 - tick * 4.8;
        ctx.fillStyle = '#dae4e6';
        ctx.fillRect(32, y, 800, 1);
        ctx.fillStyle = '#53707b';
        ctx.fillText(tick, 21, y + 5);
    }

    ctx.textAlign = 'center';
    totals.forEach((value, i) => {
        const x = 98 + i * 133;
        const height = value * 4.8;
        ctx.fillStyle = i === totals.length - 1 ? '#0b8274' : '#9fdbcd';
        ctx.beginPath();
        ctx.roundRect(x - 35, 164 - height, 70, height, [6, 6, 0, 0]);
        ctx.fill();

        ctx.fillStyle = '#183d46';
        ctx.font = 'bold 14px Arial';
        ctx.fillText(value, x, 154 - height);
        ctx.fillStyle = '#53707b';
        ctx.font = '14px Arial';
        ctx.fillText(months[i], x, 190);
    });

    window.pdfReady = true;
</script>
@endunless
</body>
</html>
