export const examples = {
  invoice: {
    html: `<header>
  <b>Studio North</b>
  <span>INV-0042</span>
</header>

<h1>Invoice</h1>
<section>
  <div>Bill to<br><b>Juniper Books</b></div>
  <div>Issued<br><b>June 1, 2026</b></div>
  <div>Due<br><b>June 30, 2026</b></div>
</section>

<table>
  <tr><th>Service</th><th>Amount</th></tr>
  <tr><td>Art direction</td><td>$500</td></tr>
  <tr><td>Cover illustration</td><td>$1,800</td></tr>
  <tr><td>Page layout</td><td>$1,000</td></tr>
  <tr><td>Print preparation</td><td>$400</td></tr>
</table>

<footer>
  <span>Amount due</span>
  <b>$3,700</b>
</footer>
<p>Thank you for working with us.</p>
<small>billing@studionorth.example</small>`,
    css: `:root {
  --accent: #135e50;
  --ink: #152e2a;
}

@page { size: A4; margin: 0; }
body {
  margin: 64px;
  color: var(--ink);
  font: 20px/1.5 Helvetica, sans-serif;
}

header, section, footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
header {
  color: var(--accent);
  border-top: 10px solid var(--accent);
  padding-top: 22px;
}
header b { font-size: 28px; }
h1 {
  margin: 48px 0 24px;
  font-size: 80px;
  line-height: 1.1;
  color: var(--accent);
}
section, small { color: #526561; }
section b { color: var(--ink); }
table {
  margin: 58px 0 26px;
  width: 100%;
  border-collapse: collapse;
}
th, td {
  text-align: left;
  padding: 16px;
  border-bottom: 1px solid #ccd8d4;
}
th { background: #eef3ef; }
th:last-child, td:last-child { text-align: right; }
footer {
  background: var(--accent);
  color: white;
  padding: 22px;
  border-radius: 10px;
}
footer b { font-size: 36px; }
p { margin: 56px 0 0; }`,
  },
  report: {
    html: `<small>FIELD NOTES / 01</small>
<h1>Trail survey</h1>
<p>Our team walked 45 km across three routes
  this spring.</p>

<h2>Distance by route</h2>
<div style="width: 100%">Ridge · 20 km</div>
<div style="width: 75%">Cove · 15 km</div>
<div style="width: 50%">Lake · 10 km</div>

<section>
  <small>FIELD NOTES / 02</small>
  <h1>Repair list</h1>
  <h2>Ridge</h2>
  <p>Replace the handrail at the overlook.</p>
  <h2>Cove</h2>
  <p>Clear the two drainage channels.</p>
  <h2>Lake</h2>
  <p>Repaint the wayfinding signs.</p>
</section>`,
    css: `@page { size: A4; margin: 20mm; }

body {
  font: 24px/1.5 Helvetica, sans-serif;
  color: #142643;
}
small { color: #2156bd; font-weight: bold; }
h1 { font-size: 64px; margin: 18px 0; }
h2 { margin: 54px 0 8px; font-size: 32px; }
div {
  box-sizing: border-box;
  background: #2156bd;
  color: white;
  padding: 18px;
  margin: 18px 0;
}
section { break-before: page; }`,
  },
  tailwind: {
    html: `<section class="bg-slate-900 text-white p-10 rounded-2xl">
  <div class="text-teal-300 font-bold">STUDIO NORTH</div>
  <div class="text-4xl font-bold mt-8">Design review</div>
  <div class="mt-3 text-slate-200">Wednesday, April 22</div>
  <div class="flex justify-between bg-teal-300 text-slate-900 p-5 mt-10 rounded-xl">
    <b>Studio A</b>
    <span>10:30 AM</span>
  </div>
</section>
<p class="text-slate-600 mt-6">
  Bring your sketches and a notebook.
</p>`,
    css: `@page { size: A5; margin: 12mm; }
body { font: 18px/1.4 Helvetica, sans-serif; }

/* Try changing bg-teal-300 to bg-amber-300. */`,
  },
  chart: {
    html: `<small>STUDIO NORTH / QUARTERLY REPORT</small>
<h1>Orders by month</h1>
<canvas id="orders" width="620" height="330"></canvas>
<script>
new Chart(document.getElementById('orders'), {
  type: 'bar',
  data: {
    labels: ['January', 'February', 'March'],
    datasets: [{
      label: 'Orders',
      data: [140, 185, 245],
      backgroundColor: ['#9ad8c7', '#328576', '#135e50'],
      borderRadius: 6
    }]
  },
  options: {
    plugins: { legend: { display: false } }
  }
})
</script>`,
    css: `@page { size: A4; margin: 16mm; }
body { font: 20px/1.4 Helvetica, sans-serif; color: #143e35; }
small { font-weight: bold; color: #328576; }
h1 { margin: 14px 0 36px; font-size: 48px; }`,
  },
  remote: {
    html: `<img width="60" height="66" alt=""
  src="https://raw.githubusercontent.com/JoDeveloper/laravel-bloodpdf/v2.3.0/docs/mark.svg">

<h1>Laravel BloodPDF</h1>
<p>One PDF, ready to share.</p>
<footer>IBM Plex Sans / Regular</footer>`,
    css: `@font-face {
  font-family: 'IBM Plex Sans';
  src: url('https://cdn.jsdelivr.net/npm/@fontsource/ibm-plex-sans@6.0.2/files/ibm-plex-sans-latin-400-normal.woff2') format('woff2');
}

@page { size: A5; margin: 16mm; }
body { font: 24px/1.4 'IBM Plex Sans', sans-serif; color: #19191f; }
h1 { font-size: 42px; font-weight: 400; margin: 56px 0 0; }
p { margin-top: 8px; }
footer { color: #c91b34; margin-top: 120px; border-top: 3px solid; padding-top: 18px; font-size: 16px; }`,
  },
  starter: {
    html: `<h1>Hello, Laravel!</h1>
<p>This PDF updates as you type.</p>`,
    css: `@page { size: A5; margin: 16mm; }

body { font: 18px/1.5 Helvetica, sans-serif; }
h1 { color: #c91b34; }`,
  },
}

export function documentSource(html, css) {
  const style = '<style>\n' + css + '\n</style>'
  return /<\/head\s*>/i.test(html)
    ? html.replace(/<\/head\s*>/i, tag => style + '\n' + tag)
    : style + '\n' + html
}
