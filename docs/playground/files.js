const maxFile = 2 * 1024 * 1024
let decoder

async function unpack(bytes) {
  if (bytes.length < 48 || bytes.length > maxFile) throw Error('Invalid WOFF2 file')
  decoder ??= await WebAssembly.compile(await (await fetch(new URL('./vendor/woff2/decode.wasm', import.meta.url))).arrayBuffer())
  const { memory, BUFFER, decode } = new WebAssembly.Instance(decoder).exports
  new Uint8Array(memory.buffer, BUFFER.value, bytes.length).set(bytes)
  const size = decode(bytes.length)
  if (!size) throw Error('Use a static WOFF2 font with TrueType outlines')
  return new Uint8Array(memory.buffer, BUFFER.value, size)
}

export function dataUrl(type, bytes) {
  let raw = ''
  for (let i = 0; i < bytes.length; i += 16384) raw += String.fromCharCode(...bytes.subarray(i, i + 16384))
  return 'data:' + type + ';base64,' + btoa(raw)
}

export async function loadFile(url, kind) {
  const response = await fetch(url, {
    mode: 'cors', credentials: 'omit', referrerPolicy: 'no-referrer', redirect: 'error',
    signal: AbortSignal.timeout(8000),
  })
  if (!response.ok || !response.body) throw Error('HTTP ' + response.status)
  const limit = kind === 'sheet' ? 128 * 1024 : maxFile
  const reader = response.body.getReader()
  const chunks = []
  let size = 0
  while (true) {
    const { value, done } = await reader.read()
    if (done) break
    size += value.length
    if (size > limit) {
      await reader.cancel()
      throw Error(kind === 'sheet' ? 'Font stylesheet exceeds 128 KiB' : 'File exceeds 2 MiB')
    }
    chunks.push(value)
  }
  const blob = new Blob(chunks)
  if (kind === 'sheet') return blob.text()
  let bytes = new Uint8Array(await blob.arrayBuffer())
  const tag = String.fromCharCode(...bytes.subarray(0, 4))
  if (kind === 'font') {
    if (tag === 'wOF2') bytes = await unpack(bytes)
    else if (!['\0\x01\0\0', 'true', 'wOFF'].includes(tag)) throw Error('Use TTF, WOFF or WOFF2')
    return dataUrl(tag === 'wOFF' ? 'font/woff' : 'font/ttf', bytes)
  }
  if (tag === '\x89PNG') return dataUrl('image/png', bytes)
  if (tag.startsWith('\xff\xd8\xff')) return dataUrl('image/jpeg', bytes)
  if (tag === 'GIF8') return dataUrl('image/gif', bytes)
  if (/<svg[\s>]/i.test(new TextDecoder().decode(bytes.subarray(0, 2048)))) return dataUrl('image/svg+xml', bytes)
  if (tag === 'RIFF' && String.fromCharCode(...bytes.subarray(8, 12)) === 'WEBP') {
    const image = await createImageBitmap(blob)
    if (image.width * image.height > 4e6) {
      image.close()
      throw Error('WebP exceeds four megapixels')
    }
    const canvas = new OffscreenCanvas(image.width, image.height)
    canvas.getContext('2d').drawImage(image, 0, 0)
    image.close()
    const png = await canvas.convertToBlob()
    if (png.size > maxFile) throw Error('Converted image exceeds 2 MiB')
    return dataUrl('image/png', new Uint8Array(await png.arrayBuffer()))
  }
  throw Error('Unsupported image')
}
