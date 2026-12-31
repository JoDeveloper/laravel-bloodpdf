import assert from 'node:assert/strict'
import { readFileSync } from 'node:fs'
import { execFileSync } from 'node:child_process'
import { assetLoader } from '../../docs/playground/assets.js'
import { render } from '../../docs/playground/engine.js'
import { examples } from '../../docs/playground/examples.js'
import { prepare } from '../../docs/playground/prepare.js'

const read = file => readFileSync(new URL('../../' + file, import.meta.url))
const engine = new WebAssembly.Module(read('docs/playground/bloodpdf.wasm'))
const decoder = read('docs/playground/vendor/woff2/decode.wasm')
assert.deepEqual(WebAssembly.Module.imports(new WebAssembly.Module(decoder)), [])
const font = read('tests/Fixtures/fonts/ibm-plex-sans-latin-400-normal.woff2')
const image = read('docs/mark.svg')
const requests = []
const keys = result => result.assets.map(file => file.key)

// Never make a real network request in this test, including to a CDN.
globalThis.fetch = async (url, options) => {
  if (url instanceof URL && url.protocol === 'file:' && url.pathname.endsWith('/decode.wasm')) {
    return new Response(decoder)
  }
  assert.equal(options.mode, 'cors')
  assert.equal(options.credentials, 'omit')
  assert.equal(options.referrerPolicy, 'no-referrer')
  assert.equal(options.redirect, 'error')
  requests.push(url)
  if (url.endsWith('.woff2')) return new Response(font)
  if (url.endsWith('/font.css')) return new Response(
    'body{color:red} @font-face{font-family:Example;src:url(./regular.woff2);unicode-range:U+0000-00FF}' +
    '@font-face{font-family:Example;src:url(./extra.woff2);unicode-range:U+0100-017F}')
  if (url.endsWith('/large')) return new Response(new Uint8Array(2097153))
  if (url.endsWith('/retry') && requests.filter(s => s === url).length === 1) return new Response(null, { status: 503 })
  return new Response(image)
}

const { html, css } = examples.remote
const preview = await prepare(html, css)
assert.equal(preview.assets.length, 2)
assert.deepEqual(requests, [])
const loaded = await prepare(html, css, keys(preview))
assert.equal(requests.length, 2)
assert.ok(loaded.assets.every(file => file.loaded && !file.error))
assert.match(loaded.source, /data:image\/svg\+xml;base64,/)
assert.match(loaded.source, /data:font\/ttf;base64,/)
assert.doesNotMatch(loaded.source, /https:|format\('woff2'\)/)
const pdf = render(engine, loaded.source)
assert.match(Buffer.from(pdf).toString('latin1'), /IBMPlexSans/)
if (process.env.BLOODPDF_COMPARE_WORKER) {
  const native = execFileSync(process.env.BLOODPDF_COMPARE_WORKER, [], { input: loaded.source })
  assert.ok(native.equals(pdf), 'Embedded image and font differ from the native PDF')
}
await prepare(html + '<p>Edit</p>', css)
assert.equal(requests.length, 2)
await assert.rejects(() => prepare('é'.repeat(131073), ''), /256 KiB/)

const embed = assetLoader()
const linked = '<link rel="stylesheet" href="https://assets.example/font.css"><p>Example</p>'
const sheet = await embed(linked)
const pending = await embed(linked, keys(sheet))
assert.equal(requests.length, 3)
assert.deepEqual(keys(pending), ['sheet https://assets.example/font.css', 'font https://assets.example/regular.woff2'])
const embedded = await embed(linked, keys(pending))
assert.equal(requests.length, 4)
assert.match(embedded.source, /data:font\/ttf/)
assert.doesNotMatch(embedded.source, /body\{|<link|https:/)

const blocked = '<img src="http://assets.example/a"><img src="https://localhost/a">' +
  '<img src="https://127.0.0.1/a"><img src="https://user@assets.example/a">' +
  '<script>const skip = \'<img src="https://assets.example/a">\'</script>'
const skipped = await embed(blocked, keys(await embed(blocked)))
assert.equal(skipped.assets.length, 4)
assert.ok(skipped.assets.every(file => file.blocked))
assert.equal(requests.length, 4)

const retry = '<div style="background:url(https://assets.example/retry)"></div>'
const failed = await embed(retry, keys(await embed(retry)))
assert.match(failed.assets[0].error, /503/)
const retried = await embed(retry, keys(failed))
assert.equal(retried.assets[0].error, '')
assert.match(retried.source, /data:image\/svg/)
const changed = '<img src="https://assets.example/large">'
const edited = await embed(changed, keys(failed))
assert.equal(requests.length, 6, 'an old approval cannot fetch a new URL')
assert.match((await embed(changed, keys(edited))).assets[0].error, /2 MiB/)
await assert.rejects(() => embed(Array.from({ length: 13 }, (_, i) => '<img src="https://assets.example/' + i + '">').join('')), /12 remote/)
console.log('Verified remote file approval, retries, limits, image embedding and WOFF2 rendering.')
