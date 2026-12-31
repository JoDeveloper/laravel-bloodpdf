import { renderBytes } from './engine.js'
import { prepare } from './prepare.js'

let compiled
async function load() {
  const response = await fetch(new URL('./bloodpdf.wasm', import.meta.url))
  if (!response.ok) throw new Error('Cannot load renderer')
  const module = await WebAssembly.compile(await response.arrayBuffer())
  if (WebAssembly.Module.imports(module).length) throw new Error('Unexpected host imports')
  return module
}

self.onmessage = async ({ data: { id, html, css, selected } }) => {
  let module
  try {
    compiled ??= load()
    module = await compiled
  } catch {
    compiled = null
    self.postMessage({ id, error: 'Could not load BloodPDF. Check your connection and reload the page.' })
    return
  }
  let document
  try {
    document = await prepare(html, css, selected)
  } catch (error) {
    self.postMessage({ id, error: error.message || 'Check your HTML and CSS.' })
    return
  }
  try {
    const start = performance.now()
    const bytes = renderBytes(module, new TextEncoder().encode(document.source))
    self.postMessage({ id, bytes, ...document, duration: performance.now() - start }, [bytes.buffer])
  } catch (error) {
    self.postMessage({ id, error: error instanceof RangeError ? error.message
      : 'Could not render this document. Try simplifying the HTML or CSS.' })
  }
}
