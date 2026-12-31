import assert from 'node:assert/strict'
import { createServer } from 'node:http'
import { readFile } from 'node:fs/promises'
import { extname, resolve, sep } from 'node:path'
import { fileURLToPath, pathToFileURL } from 'node:url'

const playwrightEntry = process.env.PLAYWRIGHT_CORE
  ? pathToFileURL(resolve(process.env.PLAYWRIGHT_CORE)).href
  : new URL('../../../node_modules/playwright-core/index.mjs', import.meta.url).href
const { chromium } = await import(playwrightEntry)

const root = resolve(fileURLToPath(new URL('../../../', import.meta.url)))
const mime = { '.html': 'text/html', '.js': 'text/javascript', '.mjs': 'text/javascript', '.wasm': 'application/wasm', '.css': 'text/css' }
const worker = `import { renderCharts } from '/docs/playground/charts.js'; self.onmessage = async ({data}) => { try { self.postMessage({html: await renderCharts(data)}); } catch (error) { self.postMessage({error: error.message}); } };`
const server = createServer(async (request, response) => {
  if (request.url === '/') return response.writeHead(200, { 'content-type': 'text/html' }).end('<!doctype html><title>Chart check</title>')
  if (request.url === '/test-worker.js') {
    response.writeHead(200, { 'content-type': 'text/javascript' }).end(worker)
    return
  }
  const path = resolve(root, '.' + decodeURIComponent(new URL(request.url, 'http://localhost').pathname))
  if (!path.startsWith(resolve(root, 'docs/playground') + sep)) return response.writeHead(403).end()
  try {
    const body = await readFile(path)
    response.writeHead(200, { 'content-type': mime[extname(path)] || 'application/octet-stream' }).end(body)
  } catch {
    console.log('Missing', path)
    response.writeHead(404).end()
  }
})
await new Promise(resolve => server.listen(0, '127.0.0.1', resolve))
const browser = await chromium.launch({
  ...(process.env.CHROMIUM_PATH ? { executablePath: process.env.CHROMIUM_PATH } : {}),
  headless: true,
  chromiumSandbox: true,
})
try {
  const page = await browser.newPage()
  await page.goto('http://127.0.0.1:' + server.address().port)
  const result = await page.evaluate(async () => {
    const worker = new Worker('/test-worker.js', { type: 'module' })
    const render = source => new Promise((resolve, reject) => {
      const timer = setTimeout(() => reject(new Error('Chart worker timed out')), 12000)
      worker.onmessage = ({data}) => resolve(data)
      worker.onerror = event => reject(new Error(event.message || 'Chart module failed to load'))
      worker.postMessage(source)
    })
    const charts = `<h1>Monthly sales</h1>
<canvas id="sales-chart" width="640" height="360"></canvas>
<canvas id="visits-chart" width="640" height="360"></canvas>
<script>
new Chart(document.getElementById('sales-chart').getContext('2d'), {
  type: 'bar', data: { labels: ['Jan', 'Feb', 'Mar'], datasets: [{ label: 'Sales', data: [12, 19, 8], backgroundColor: '#c91b34' }] },
  options: { plugins: { legend: { display: false } } }
});
new Chart(document.querySelector('#visits-chart'), { type: 'line', data: { labels: ['Jan', 'Feb', 'Mar'], datasets: [{ label: 'Visitors', data: [3, 6, 4], borderColor: '#135e50', tension: 0.2 }] } });
window.chartWasExecuted = true;
</script>`
    const output = await render(charts)
    if (output.error) throw new Error(output.error)
    const sampleText = '<p>Use new Chart(...) to create a chart.</p>'
    if ((await render(sampleText)).html !== sampleText) throw new Error('Plain text treated as a chart.')
    const html = output.html
    const { render: renderPdf } = await import('/docs/playground/engine.js')
    const { openPdf } = await import('/docs/playground/preview.js')
    const response = await fetch('/docs/playground/bloodpdf.wasm')
    const module = await WebAssembly.compile(await response.arrayBuffer())
    const pdfBytes = renderPdf(module, html)
    const pdf = await openPdf(pdfBytes)
    const pageCanvas = await pdf.paint(1, 640, 900, 1)
    const pixels = pageCanvas.getContext('2d').getImageData(0, 0, pageCanvas.width, pageCanvas.height).data
    let colored = 0
    for (let i = 0; i < pixels.length; i += 4) {
      if (pixels[i] > 160 && pixels[i] > pixels[i + 1] * 1.7 && pixels[i] > pixels[i + 2] * 1.25) colored++
    }
    await pdf.destroy()
    return { html, executed: window.chartWasExecuted, pdf: new TextDecoder('latin1').decode(pdfBytes.slice(0, 8)), colored }
  })
  assert.equal(result.executed, undefined, 'user JavaScript must stay inert')
  assert.equal((result.html.match(/data:image\/png;base64,/g) || []).length, 2)
  assert.doesNotMatch(result.html, /<canvas\b/)
  assert.doesNotMatch(result.html, /<script\b/)
  assert.match(result.html, /<img[^>]+id="sales-chart"/)
  assert.match(result.html, /Monthly sales/)
  assert.equal(result.pdf, '%PDF-1.7')
  assert.ok(result.colored > 100, 'chart colors must survive BloodPDF and PDF.js rendering')

  const rejected = await page.evaluate(async () => {
    const worker = new Worker('/test-worker.js', { type: 'module' })
    return new Promise(resolve => {
      worker.onmessage = ({data}) => resolve(data)
      worker.postMessage(`<canvas id="bad"></canvas><script>new Chart(document.getElementById('bad'), config)</script>`)
    })
  })
  assert.match(rejected.error, /literal Chart\.js config/)
  console.log('Chart.js renders static bar and line configs in a worker. Editor scripts stay inert, and dynamic configs fail clearly.')
} finally {
  await browser.close()
  await new Promise(resolve => server.close(resolve))
}
