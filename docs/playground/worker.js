import { render, limitMessage } from './engine.js'

let compiled
async function load() {
  const response = await fetch(new URL('./bloodpdf.wasm', import.meta.url))
  if (!response.ok) throw new Error('Cannot load renderer')
  const module = await WebAssembly.compile(await response.arrayBuffer())
  if (WebAssembly.Module.imports(module).length) throw new Error('Unexpected host imports')
  return module
}

self.onmessage = async ({ data: { id, source } }) => {
  let module
  try {
    compiled ??= load()
    module = await compiled
  } catch {
    compiled = null
    self.postMessage({ id, error: 'Could not load BloodPDF. Check your connection and reload the page.' })
    return
  }
  try {
    const start = performance.now()
    const bytes = render(module, source)
    self.postMessage({ id, bytes, duration: performance.now() - start }, [bytes.buffer])
  } catch (error) {
    self.postMessage({ id, error: error.message === limitMessage ? limitMessage
      : 'Could not render this document. Try simplifying the HTML or CSS.' })
  }
}
