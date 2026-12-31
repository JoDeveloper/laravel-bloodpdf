export const maxInput = 256 * 1024
export const limitMessage = 'Keep the HTML and CSS under 256 KiB.'

// Cache the compiled module, never the instance or its document memory.
export function render(module, source) {
  const input = new TextEncoder().encode(source)
  if (input.length > maxInput) throw new RangeError(limitMessage)
  return renderBytes(module, input)
}

// Chart images, compiled utilities and embedded font data do not count toward
// the editor limit. Bound the expanded input separately before allocating it.
export function renderBytes(module, input) {
  if (input.length > 6 * 1024 * 1024) throw new RangeError('Use fewer or smaller images and fonts.')
  const wasm = new WebAssembly.Instance(module).exports
  wasm.__wasm_call_ctors()
  const handle = wasm.bloodpdf_create()
  const ptr = wasm.blood_alloc(input.length, 16)
  if (!handle || !ptr) throw new Error('Cannot allocate document')
  new Uint8Array(wasm.memory.buffer, ptr, input.length).set(input)
  const size = wasm.bloodpdf_render(handle, ptr, input.length)
  if (size <= 0 || size > 16 * 1024 * 1024) throw new Error('Invalid PDF size')

  const result = wasm.blood_alloc(size, 16)
  if (!result || wasm.bloodpdf_copy_output(handle, result, size) !== size) {
    throw new Error('Cannot copy PDF')
  }
  // Allocations may grow Wasm memory and detach earlier views.
  return new Uint8Array(wasm.memory.buffer, result, size).slice()
}
