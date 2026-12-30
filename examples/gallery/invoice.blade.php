@php
    $reference ??= 'INV-2026-042';
    $issued ??= 'June 1, 2026';
    $due ??= 'June 30, 2026';
    $client ??= 'Juniper Books';
    $billingEmail ??= 'accounts@juniper.example';
    $project ??= 'Summer catalogue';
    $depositCents ??= isset($items) ? 0 : 120000;
    $items ??= [
        ['description' => 'Art direction', 'hours' => 4, 'rateCents' => 12500],
        ['description' => 'Cover illustration', 'hours' => 12, 'rateCents' => 15000],
        ['description' => 'Page layout', 'hours' => 8, 'rateCents' => 12500],
        ['description' => 'Print preparation', 'hours' => 4, 'rateCents' => 10000],
    ];

    $money = static fn (int $cents): string => '$'.number_format($cents / 100, 2);
    $lineTotal = static fn (array $item): int => $item['hours'] * $item['rateCents'];
    $subtotal = array_sum(array_map($lineTotal, $items));
    $balance = $subtotal - $depositCents;
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $reference }} | Offset Studio</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 52px; color: #181933; font: 16px/1.45 Helvetica, sans-serif; }
        header, .brand, .banner, .pair, footer { display: flex; justify-content: space-between; align-items: center; }
        .brand { font-size: 23px; font-weight: bold; }
        .brand svg { margin-right: 12px; }
        .small, footer { color: #575b77; font-size: 14px; }
        .label { display: block; font-size: 12px; font-weight: bold; letter-spacing: 1.4px; }
        .banner { background: #3734be; color: #fff; padding: 34px 32px; margin: 36px 0; border-radius: 14px; }
        h1 { margin: 0 0 4px; font-size: 54px; line-height: 60px; }
        .right { text-align: right; }
        .balance { display: block; font-size: 36px; margin-top: 5px; }
        .details { display: grid; grid-template-columns: 46% 27% 27%; }
        .details b { display: block; margin-bottom: 5px; }
        .details .label { color: #656984; margin-bottom: 10px; }
        h2 { font-size: 20px; margin: 38px 0 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: right; padding: 15px 0; border-bottom: 1px solid #dfe0ec; }
        th { font-size: 14px; color: #505579; background: #f1f2fa; padding: 11px 0; }
        th:first-child, td:first-child { text-align: left; padding-left: 14px; }
        th:last-child, td:last-child { padding-right: 14px; font-weight: bold; }
        .summary { display: grid; grid-template-columns: 300px 332px; gap: 58px; margin-top: 30px; }
        .pair { padding: 8px 14px; }
        .total { padding: 14px; color: #292897; background: #eeedff; font-size: 18px; font-weight: bold; margin-top: 9px; }
        .terms { color: #575b77; font-size: 15px; line-height: 24px; }
        .terms b { display: block; color: #181933; margin: 6px 0; }
        footer { border-top: 1px solid #dfe0ec; margin-top: 74px; padding-top: 20px; }
        footer b { color: #3734be; }
    </style>
</head>
<body>
<header>
    <div class="brand">
        <svg width="40" height="40" viewBox="0 0 40 40">
            <path fill="#3934c4" d="M0 20 A20 20 0 0 1 20 0 V20 Z M20 20 H40 A20 20 0 0 1 20 40 Z"/>
            <path fill="#9682fb" d="M20 0 A20 20 0 0 1 40 20 H20 Z M0 20 H20 V40 A20 20 0 0 1 0 20"/>
            <circle cx="20" cy="20" r="8" fill="#fff"/>
        </svg>
        Offset Studio
    </div>
    <span class="small">billing@offset.example</span>
</header>

<section class="banner">
    <div><h1>Invoice</h1><span>{{ $reference }}</span></div>
    <div class="right">
        <span class="label">AMOUNT DUE IN USD</span>
        <b class="balance">{{ $money($balance) }}</b>
    </div>
</section>
<section class="details">
    <div>
        <span class="label">BILL TO</span>
        <b>{{ $client }}</b>
        <span class="small">{{ $billingEmail }}</span>
    </div>
    <div><span class="label">ISSUED</span><b>{{ $issued }}</b></div>
    <div class="right"><span class="label">DUE DATE</span><b>{{ $due }}</b></div>
</section>

<h2>{{ $project }}</h2>
<table>
    <thead><tr><th>Service</th><th>Hours</th><th>Rate</th><th>Amount</th></tr></thead>
    <tbody>
        @foreach ($items as $item)
            <tr>
                <td>{{ $item['description'] }}</td>
                <td>{{ $item['hours'] }}</td>
                <td>{{ $money($item['rateCents']) }}</td>
                <td>{{ $money($lineTotal($item)) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
<section class="summary">
    <div class="terms">
        <b>Payment instructions</b>
        Please pay by {{ $due }} using the account on file. Include {{ $reference }} as the payment reference.
    </div>
    <div>
        <div class="pair"><span>Subtotal</span><span>{{ $money($subtotal) }}</span></div>
        @if ($depositCents > 0)
            <div class="pair"><span>Deposit paid</span><span>-{{ $money($depositCents) }}</span></div>
        @endif
        <div class="pair total"><span>Balance due</span><span>{{ $money($balance) }}</span></div>
    </div>
</section>
<footer><b>Thank you for working with us.</b><span>Offset Studio &nbsp; / &nbsp; {{ $reference }}</span></footer>
</body>
</html>
