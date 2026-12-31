import { examples } from './examples.js'
import { editor } from './editor.js'
import { limitMessage, maxInput } from './engine.js'

const el = id => document.getElementById(id)
const html = editor('html', schedule)
const css = editor('css', schedule)
const viewport = el('viewport')
const templates = el('example')
const requested = new URL(location.href).searchParams.get('example')
if (Object.hasOwn(examples, requested)) templates.value = requested
const drafts = new Map()
const viewer = import('./preview.js').catch(() => null)
let example = templates.value
let renderer, timer, watchdog, current
let revision = 0
let paintId = 0
let page = 1
let zoom = 1

function status(text, state = 'busy') {
  el('status').textContent = text
  el('status').dataset.state = state
}

function controls() {
  const count = current?.pdf?.pageCount
  el('position').textContent = count ? page + ' / ' + count : '– / –'
  el('prev').disabled = !count || page <= 1
  el('next').disabled = !count || page >= count
  el('minus').disabled = !count || zoom <= .5
  el('plus').disabled = !count || zoom >= 3
  el('fit').disabled = !count
  el('fit').textContent = zoom === 1 ? 'Fit' : Math.round(zoom * 100) + '%'
}

function message(text) {
  el('paper').replaceChildren()
  el('message').textContent = text
  el('message').hidden = false
}

function fail(text) {
  status('Render failed', 'error')
  message(text)
}

function previewFailed() {
  status('PDF ready', 'ready')
  message('Preview unavailable. Download the PDF to view your changes.')
}

function showFiles(files) {
  const panel = el('assets')
  panel.hidden = files.length === 0
  if (!files.length) return
  const pending = files.filter(file => !file.loaded && !file.blocked)
  const errors = files.filter(file => file.error)
  const hosts = [...new Set(pending.map(file => new URL(file.url).hostname))]
  const label = files.length === 1 ? 'file' : 'files'
  el('file-count').textContent = errors.length ? errors.length + ' unavailable · Review files'
    : pending.length ? pending.length + ' remote ' + (pending.length === 1 ? 'file' : 'files') +
      (hosts.length === 1 ? ' from ' + hosts[0] : ' from ' + hosts.length + ' hosts')
      : files.length + ' ' + label + ' loaded'
  panel.querySelector('details').open = errors.length > 0
  el('file-list').replaceChildren(...files.map(file => {
    const item = document.createElement('li')
    item.textContent = (file.loaded ? 'Loaded · ' : '') + file.url
    if (file.error) {
      const warning = document.createElement('strong')
      warning.textContent = file.error
      item.append(warning)
    }
    return item
  }))
  const button = el('load-files')
  button.hidden = !pending.length
  button.textContent = pending.some(file => file.error) ? 'Retry' : 'Load files'
  button.onclick = () => schedule(0, pending.map(file => file.key))
}

async function paint() {
  const ticket = ++paintId
  const result = current
  if (!result?.pdf || result.id !== revision) return
  controls()
  const inset = 2 * parseFloat(getComputedStyle(viewport).paddingLeft)
  try {
    const canvas = await result.pdf.paint(page, Math.max(1, viewport.clientWidth - inset),
      Math.max(1, viewport.clientHeight - inset), zoom)
    if (ticket !== paintId) return
    el('paper').replaceChildren(canvas)
    el('message').hidden = true
    status('Live · ' + Math.max(1, Math.round(result.duration)) + ' ms', 'ready')
  } catch {
    if (ticket === paintId) previewFailed()
  }
}

async function receive({ data }) {
  clearTimeout(watchdog)
  watchdog = null
  if (data.id !== revision) return
  if (data.error) return fail(data.error)
  current = data
  showFiles(data.assets)
  el('copy-code').disabled = false
  el('download').disabled = false
  try {
    const { openPdf } = await viewer
    const pdf = await openPdf(data.bytes)
    if (data.id !== revision) return pdf.destroy()
    current.pdf = pdf
    page = Math.min(page, pdf.pageCount)
    await paint()
  } catch {
    if (data.id === revision) previewFailed()
  }
}

function stopRenderer() {
  clearTimeout(watchdog)
  watchdog = null
  renderer?.terminate()
  renderer = null
}

function generate(selected) {
  // A slow render must not keep the next edit queued behind it.
  if (watchdog) stopRenderer()
  if (html.value.length + css.value.length > maxInput) return fail(limitMessage)
  try {
    if (!renderer) {
      renderer = new Worker(new URL('./worker.js', import.meta.url), { type: 'module' })
      renderer.onmessage = receive
      renderer.onerror = () => {
        stopRenderer()
        fail('Could not start the renderer. Reload the page in a modern browser.')
      }
    }
    renderer.postMessage({ id: revision, html: html.value, css: css.value, selected })
    const id = revision
    watchdog = setTimeout(() => {
      stopRenderer()
      if (id === revision) fail('Rendering took too long. Try a smaller document or reset the example.')
    }, 15000)
  } catch {
    fail('This playground requires WebAssembly and Web Workers. Try a modern browser.')
  }
}

function schedule(delay = 150, selected = []) {
  revision++
  paintId++
  clearTimeout(timer)
  current?.pdf?.destroy()
  current = null
  controls()
  el('assets').hidden = true
  el('copy-code').disabled = true
  el('download').disabled = true
  if (!html.value.trim()) {
    if (watchdog) stopRenderer()
    status('Waiting for HTML')
    message('Type HTML to generate a PDF.')
    return
  }
  status(selected.length ? 'Loading files…' : 'Rendering…')
  timer = setTimeout(() => generate(selected), delay)
}

function loadExample() {
  const draft = drafts.get(example) || examples[example]
  html.value = draft.html
  css.value = draft.css
  page = zoom = 1
  viewport.scrollTo(0, 0)
  schedule(0)
}

templates.onchange = () => {
  drafts.set(example, { html: html.value, css: css.value })
  example = templates.value
  loadExample()
}
el('reset').onclick = () => {
  const initial = examples[example]
  if ((html.value !== initial.html || css.value !== initial.css) &&
      !confirm('Discard your edits to this example?')) return
  drafts.delete(example)
  loadExample()
}
el('download').onclick = () => {
  if (!current) return
  const link = document.createElement('a')
  link.href = URL.createObjectURL(new Blob([current.bytes], { type: 'application/pdf' }))
  link.download = example + '.pdf'
  link.click()
  setTimeout(() => URL.revokeObjectURL(link.href), 30000)
}
let feedbackTimer
el('copy-code').onclick = async () => {
  try {
    await navigator.clipboard.writeText(current.source)
    el('feedback').textContent = 'Copied HTML and CSS'
  } catch {
    el('feedback').textContent = 'Clipboard unavailable. Select and copy from the editors.'
  }
  clearTimeout(feedbackTimer)
  feedbackTimer = setTimeout(() => { el('feedback').textContent = '' }, 2200)
}

for (const button of document.querySelectorAll('.tabs button')) {
  button.onclick = () => {
    document.querySelector('.editors').dataset.show = button.getAttribute('aria-controls')
    for (const tab of button.parentElement.children) tab.setAttribute('aria-pressed', tab === button)
  }
}
el('prev').onclick = () => { page--; viewport.scrollTo(0, 0); paint() }
el('next').onclick = () => { page++; viewport.scrollTo(0, 0); paint() }
el('minus').onclick = () => { zoom -= .25; paint() }
el('plus').onclick = () => { zoom += .25; paint() }
el('fit').onclick = () => { zoom = 1; paint() }
const expand = el('expand-view')
expand.onclick = () => {
  const expanded = document.querySelector('main').classList.toggle('expanded')
  expand.setAttribute('aria-pressed', expanded)
  expand.title = expanded ? 'Show editors' : 'Expand preview'
  expand.setAttribute('aria-label', expand.title)
}
document.addEventListener('keydown', event => {
  if (event.key === 'Escape' && expand.getAttribute('aria-pressed') === 'true') expand.click()
})
new ResizeObserver(paint).observe(viewport)
loadExample()
