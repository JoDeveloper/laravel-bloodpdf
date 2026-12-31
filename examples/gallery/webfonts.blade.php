{{-- Allow the stylesheet and font files in Native mode: BLOODPDF_REMOTE_ASSET_HOSTS=cdn.jsdelivr.net --}}
{{-- Pdf::route('demos.webfonts')->format('A4')->margin(0)->tagged()->inline('webfonts.pdf'); --}}
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Wayfarer | Boarding pass</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/ibm-plex-sans@6.0.2/latin-400.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/ibm-plex-sans@6.0.2/latin-700.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/noto-sans-arabic@5.3.0/arabic-400.css">
    <style>
        * {
            box-sizing: border-box;
        }

        @page {
            size: A4;
            margin: 0;
        }

        body {
            margin: 0;
            background: #f2f4f1;
            color: #152c35;
            font: 14px/1.45 'IBM Plex Sans', sans-serif;
        }

        .sheet {
            height: 842pt;
            padding: 35pt 38pt;
            background: #f6f7f3;
        }

        .top,
        .tickethead,
        .details,
        .bottom,
        .extra,
        .foot {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top {
            border-bottom: 1px solid #d4ddd9;
            padding-bottom: 14pt;
        }

        .wordmark {
            color: #174f50;
            font-size: 16pt;
            font-weight: 700;
            letter-spacing: 1.2pt;
        }

        .mark {
            display: inline-block;
            width: 25pt;
            height: 25pt;
            margin-right: 8pt;
            border-radius: 50%;
            background: #e2a85f;
            color: #17373d;
            font-weight: 700;
            line-height: 25pt;
            text-align: center;
        }

        .eyebrow {
            color: #577276;
            font-size: 8pt;
            font-weight: 700;
            letter-spacing: 1.5pt;
        }

        .ar {
            direction: rtl;
            font-family: 'Noto Sans Arabic', sans-serif;
            unicode-bidi: embed;
        }

        .langs {
            color: #577276;
            font-size: 9pt;
        }

        .hero {
            position: relative;
            height: 270pt;
            margin-top: 23pt;
            padding: 23pt 25pt 0;
            overflow: hidden;
            border-radius: 15pt;
            background: #174f50;
            color: #fff;
        }

        .hero h1 {
            margin: 6pt 0 3pt;
            font-size: 34pt;
            letter-spacing: -.7pt;
            line-height: 1.1;
        }

        .sub {
            color: #c5d9d2;
            font-size: 11pt;
        }

        .scene {
            position: absolute;
            right: 0;
            bottom: 0;
            z-index: 0;
            width: 100%;
            height: 42pt;
        }

        .route {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            margin-top: 24pt;
        }

        .city {
            width: 38%;
        }

        .city.right {
            text-align: right;
        }

        .code {
            font-size: 27pt;
            font-weight: 700;
            line-height: 1;
        }

        .cityname {
            margin-top: 5pt;
            color: #c5d9d2;
            font-size: 10pt;
        }

        .plane {
            display: flex;
            width: 24%;
            align-items: center;
            justify-content: center;
            gap: 5pt;
            color: #edb96f;
            font-size: 7pt;
            font-weight: 700;
            letter-spacing: 1pt;
        }

        .plane span {
            width: 25%;
            border-top: 1px dashed #edb96f;
        }

        .rule {
            position: relative;
            margin: 18pt 0 15pt;
            border-top: 1px dashed #91b0a8;
        }

        .details {
            position: relative;
            z-index: 1;
            padding-bottom: 10pt;
        }

        .detail .eyebrow {
            color: #9fbcb5;
            font-size: 7pt;
        }

        .detail b {
            display: block;
            margin-top: 3pt;
            font-size: 11pt;
        }

        .ticket {
            margin-top: 18pt;
            padding: 19pt 22pt;
            border: 1px solid #dbe3df;
            border-radius: 14pt;
            background: #fff;
            box-shadow: 0 4pt 18pt rgba(23, 79, 80, .06);
        }

        .tickethead {
            align-items: flex-start;
        }

        .ticket h2 {
            margin: 2pt 0 0;
            color: #174f50;
            font-size: 18pt;
        }

        .ticket .ar {
            color: #577276;
            font-size: 11pt;
        }

        .badge {
            padding: 5pt 10pt;
            border-radius: 12pt;
            background: #e9f2ec;
            color: #245b4f;
            font-size: 8pt;
            font-weight: 700;
        }

        .grid {
            display: flex;
            flex-wrap: wrap;
            margin-top: 18pt;
            padding-top: 15pt;
            border-top: 1px solid #e2e8e4;
        }

        .cell {
            width: 25%;
            padding: 0 5pt 12pt 0;
        }

        .cell .eyebrow {
            font-size: 7pt;
        }

        .cell b {
            display: block;
            margin-top: 4pt;
            font-size: 11pt;
        }

        .cell .ar {
            color: #577276;
            font-size: 9pt;
            font-weight: 400;
        }

        .bottom {
            margin-top: 16pt;
            padding: 0 2pt;
        }

        .note {
            color: #577276;
            font-size: 9pt;
            line-height: 1.6;
        }

        .note strong {
            color: #174f50;
        }

        .barcode {
            width: 130pt;
            height: 37pt;
            background: repeating-linear-gradient(
                90deg,
                #174f50 0 1.4pt,
                transparent 1.4pt 3pt,
                #174f50 3pt 4pt,
                transparent 4pt 6pt
            );
            opacity: .82;
        }

        .extra {
            margin-top: 18pt;
            padding: 12pt 15pt;
            border-radius: 10pt;
            background: #e9efeb;
            color: #174f50;
        }

        .extra b {
            display: block;
            margin-top: 4pt;
            font-size: 9pt;
        }

        .extra .ar {
            color: #577276;
            font-size: 9pt;
        }

        .foot {
            margin-top: 20pt;
            padding-top: 12pt;
            border-top: 1px solid #d4ddd9;
            color: #577276;
            font-size: 8pt;
        }

        .foot strong {
            color: #174f50;
        }
    </style>
</head>
<body>
    <main class="sheet">
        <header class="top">
            <div class="wordmark">
                <span class="mark">W</span>WAYFARER <span class="eyebrow">AIR</span>
            </div>
            <div class="langs">
                A better way between places
                <span class="ar" lang="ar">· طريق أجمل بين المدن</span>
            </div>
        </header>

        <section class="hero">
            <div class="eyebrow" style="color: #edb96f">
                YOUR JOURNEY / <span class="ar" lang="ar">رحلتك</span>
            </div>
            <h1>Boarding pass</h1>
            <div class="sub">A little room for the long way around.</div>

            <svg class="scene" viewBox="0 0 520 140" preserveAspectRatio="none" aria-hidden="true">
                <path fill="#246a68" d="M0 95 Q95 50 185 86 T360 74 T520 58 V140 H0Z"/>
                <path fill="#37807a" d="M0 116 Q115 78 230 104 T420 89 T520 81 V140 H0Z"/>
                <ellipse cx="440" cy="50" rx="10" ry="33" fill="#efbd70"/>
                <path d="M0 120 Q120 100 240 118T520 98" fill="none" stroke="#a9cdc0" stroke-width="2" opacity=".7"/>
            </svg>

            <div class="route">
                <div class="city">
                    <div class="code">AMM</div>
                    <div class="cityname">Amman <span class="ar" lang="ar">عمّان</span></div>
                </div>
                <div class="plane" aria-label="Direct flight">
                    <span></span>DIRECT<span></span>
                </div>
                <div class="city right">
                    <div class="code">BEY</div>
                    <div class="cityname">Beirut <span class="ar" lang="ar">بيروت</span></div>
                </div>
            </div>

            <div class="rule"></div>
            <div class="details">
                <div class="detail">
                    <div class="eyebrow">FLIGHT / <span class="ar" lang="ar">الرحلة</span></div>
                    <b>WF 218</b>
                </div>
                <div class="detail">
                    <div class="eyebrow">DATE / <span class="ar" lang="ar">التاريخ</span></div>
                    <b>18 Sep 2026</b>
                </div>
                <div class="detail">
                    <div class="eyebrow">BOARDING / <span class="ar" lang="ar">الصعود</span></div>
                    <b>09:20</b>
                </div>
                <div class="detail">
                    <div class="eyebrow">GATE / <span class="ar" lang="ar">البوابة</span></div>
                    <b>B12</b>
                </div>
            </div>
        </section>

        <section class="ticket">
            <div class="tickethead">
                <div>
                    <div class="eyebrow">TRAVELER / <span class="ar" lang="ar">المسافر</span></div>
                    <h2>Samira Haddad</h2>
                    <div class="ar" lang="ar">سميرة حدّاد</div>
                </div>
                <div class="badge">CONFIRMED · OK</div>
            </div>

            <div class="grid">
                <div class="cell">
                    <div class="eyebrow">SEAT <span class="ar" lang="ar">المقعد</span></div>
                    <b>14A</b>
                </div>
                <div class="cell">
                    <div class="eyebrow">ZONE <span class="ar" lang="ar">المنطقة</span></div>
                    <b>02</b>
                </div>
                <div class="cell">
                    <div class="eyebrow">CLASS <span class="ar" lang="ar">الدرجة</span></div>
                    <b>Economy</b>
                </div>
                <div class="cell">
                    <div class="eyebrow">BOOKING <span class="ar" lang="ar">الحجز</span></div>
                    <b>Q7M4K2</b>
                </div>
            </div>
        </section>

        <div class="bottom">
            <div class="note">
                <strong>Ready when you are.</strong><br>
                Arrive at the gate 30 minutes before departure.<br>
                <span class="ar" lang="ar">يرجى الحضور إلى البوابة قبل موعد المغادرة بثلاثين دقيقة.</span>
            </div>
            <div class="barcode" aria-label="Decorative boarding pass barcode"></div>
        </div>

        <section class="extra">
            <div>
                <span class="eyebrow">BEFORE YOU FLY</span>
                <b>Passport ready · One cabin bag · Easy check-in</b>
            </div>
            <div class="ar" lang="ar">تأكد من جواز السفر وحقيبة المقصورة قبل السفر</div>
        </section>

        <footer class="foot">
            <span>WAYFARER AIR · A fictional sample ticket</span>
            <strong>AMM / BEY</strong>
            <span class="ar" lang="ar">رحلة آمنة وسعيدة</span>
        </footer>
    </main>
</body>
</html>
