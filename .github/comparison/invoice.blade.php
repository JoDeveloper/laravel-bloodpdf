<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $number }}</title>
    <style>
        @page { size: A4; margin: 12mm; }
        body { margin: 0; font-family: sans-serif; font-size: 10pt; color: #18324a; }
        h1 { font-size: 18pt; color: #145e63; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 4pt; text-align: left; border-bottom: 1px solid #bcccd8; }
        th { background-color: #eaf2f5; }
        tr { page-break-inside: avoid; }
        .amount { text-align: right; }
    </style>
</head>
<body>
    <h1>Invoice {{ $number }}</h1>
    <p>Customer 2001</p>
    <table>
        <tr><th>Item</th><th class="amount">Price (USD)</th></tr>
        @foreach ($items as $sku => $cents)
            <tr><td>Product {{ $sku }}</td><td class="amount">{{ number_format($cents / 100, 2) }}</td></tr>
        @endforeach
    </table>
    <p class="amount"><strong>Total USD {{ $total }}</strong></p>
</body>
</html>
