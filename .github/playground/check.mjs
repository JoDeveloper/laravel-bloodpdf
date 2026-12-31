import assert from 'node:assert/strict'
import { readFileSync } from 'node:fs'
import { execFileSync } from 'node:child_process'
import { render } from '../../docs/playground/engine.js'
import { examples, documentSource } from '../../docs/playground/examples.js'

const file = process.argv[2] || new URL('../../docs/playground/bloodpdf.wasm', import.meta.url)
const module = new WebAssembly.Module(readFileSync(file))
assert.deepEqual(WebAssembly.Module.imports(module), [])
for (const [key, {html, css}] of Object.entries(examples)) {
  const input = documentSource(html, css)
  const pdf = render(module, input)
  if (process.env.BLOODPDF_COMPARE_WORKER) {
    const native = execFileSync(process.env.BLOODPDF_COMPARE_WORKER, [], { input })
    assert.ok(native.equals(pdf), key + ' differs from the native worker')
  }
  const text = Buffer.from(pdf).toString('latin1')
  assert.match(text, /^%PDF-/)
  assert.match(text, /%%EOF\s*$/)
  assert.equal(text.match(/\/Type\s*\/Page\b/g)?.length, key === 'report' ? 2 : 1, key)
}
assert.throws(() => render(module, 'é'.repeat(131073)), /256 KiB/)
console.log('Verified the standalone renderer, all example PDFs and the input limit.')
