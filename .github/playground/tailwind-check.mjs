import assert from 'node:assert/strict'
import { mkdtempSync, readFileSync, rmSync, writeFileSync } from 'node:fs'
import { tmpdir } from 'node:os'
import { join } from 'node:path'
import { execFileSync } from 'node:child_process'
import { render } from '../../docs/playground/engine.js'
import { tailwindCss } from '../../docs/playground/tailwind.js'

const html = '<h1 class="text-3xl font-bold text-brand">Tailwind heading</h1>' +
  '<p class="mt-4 rounded-lg bg-blue-600 p-4 text-white">Blue utility card</p>' +
  '<div class="mt-4 grid grid-cols-2 gap-3"><span>A</span><span>B</span></div>'
const css = '@import "https://example.invalid/styles.css";' +
  '@plugin "https://example.invalid/plugin.js";' +
  '@theme { --color-brand: #123456; }' +
  '@page { size: A5; margin: 16mm; }' +
  'body { font-family: Helvetica, sans-serif; }'

const generated = await tailwindCss(html, css)
assert.match(generated, /\.text-3xl/)
assert.match(generated, /grid-template-columns/)
assert.match(generated, /#123456/)
assert.doesNotMatch(generated, /example\.invalid/)
assert.equal(await tailwindCss('<p>ordinary text, no utility classes</p>', ''), '')
assert.equal(await tailwindCss('<p>' + 'ordinary text '.repeat(700) + '</p>', ''), '')
await assert.rejects(
  () => tailwindCss('<p class="' + Array.from({ length: 513 }, (_, i) => 'p-[' + i + 'px]').join(' ') + '">x</p>', ''),
  /512 or fewer/,
)

const module = new WebAssembly.Module(readFileSync(new URL('../../docs/playground/bloodpdf.wasm', import.meta.url)))
const pdf = render(module, '<style>' + generated + css + '</style>' + html)
const dir = mkdtempSync(join(tmpdir(), 'bloodpdf-test-'))
try {
  writeFileSync(join(dir, 'test.pdf'), pdf)
  execFileSync('pdftotext', ['-layout', 'test.pdf', 'test.txt'], { cwd: dir })
  const text = readFileSync(join(dir, 'test.txt'), 'utf8')
  assert.match(text, /Tailwind heading/)
  assert.match(text, /Blue utility card/)
  assert.match(text, /A\s+B/)
} finally {
  rmSync(dir, { recursive: true })
}
if (process.env.BLOODPDF_COMPARE_WORKER) {
  const native = execFileSync(process.env.BLOODPDF_COMPARE_WORKER, [], {
    input: '<style>' + generated + css + '</style>' + html,
  })
  assert.ok(native.equals(pdf), 'Tailwind PDF differs from the native worker')
}
console.log('Tailwind 4 utilities compiled and rendered by the native engine.')
