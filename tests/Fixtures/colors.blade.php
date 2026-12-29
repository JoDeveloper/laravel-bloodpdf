<!doctype html>
<style>
    :root { --brand: {{ $brand }}; }
    body { margin: 0; display: flex; }
    div, svg { display: block; width: 80px; height: 80px; }
    .brand { background: var(--brand); }
    .gradient { background: linear-gradient(90deg, {{ $brand }} 0%, {{ $brand }} 100%); }
</style>
<body>
    <div class="brand"></div>
    <div style="background: {{ $shade }}"></div>
    <div class="gradient"></div>
    <svg viewBox="0 0 80 80"><rect width="80" height="80" fill="{{ $brand }}"/></svg>
</body>
