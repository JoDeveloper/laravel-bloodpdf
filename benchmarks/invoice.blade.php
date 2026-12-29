<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $number }}</title>
    <style>
        body { font: 14px Arial, sans-serif; color: #294553 }
        h1 { color: oklch(50% .12 195) }
        table { width: 100%; border-collapse: collapse }
        td, th { padding: 6px; border-bottom: 1px solid #ddd; text-align: left }
        .amount { text-align: right }
    </style>
</head>
<body>
    <h1>Invoice #{{ $number }}</h1>
    <p>Account {{ $number + 500 }}</p>
    <table>
        <tr><th>Item</th><th class="amount">Price</th></tr>
        @foreach ($items as $item => $cents)
            <tr><td>Product {{ $item }}</td><td class="amount">{{ number_format($cents / 100, 2) }}</td></tr>
        @endforeach
    </table>
    <p class="amount">Total USD {{ number_format(array_sum($items) / 100, 2) }}</p>
</body>
</html>
