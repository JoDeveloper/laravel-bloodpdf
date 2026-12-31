import { AnnotationMode, GlobalWorkerOptions, PDFWorker, getDocument } from './vendor/pdfjs/pdf.min.mjs'

GlobalWorkerOptions.workerSrc = new URL('./vendor/pdfjs/pdf.worker.min.mjs', import.meta.url).href
const worker = new PDFWorker()

// Keep the viewer worker warm. Each document owns its own loading task.
export async function openPdf(bytes) {
  const loading = getDocument({
    worker,
    data: bytes.slice(), // PDF.js transfers the buffer. Preserve the download.
    standardFontDataUrl: new URL('./vendor/pdfjs/standard_fonts/', import.meta.url).href,
    useSystemFonts: false,
    isEvalSupported: false,
    enableXfa: false,
  })
  let pdf
  try {
    pdf = await loading.promise
  } catch (error) {
    await loading.destroy()
    throw error
  }
  let active
  return {
    pageCount: pdf.numPages,
    async paint(number, width, height, zoom) {
      const page = await pdf.getPage(number)
      const natural = page.getViewport({ scale: 1 })
      const scale = Math.min(width / natural.width, height / natural.height) * zoom
      const viewport = page.getViewport({ scale })
      const w = viewport.width
      const h = viewport.height
      // Bound the backing store on high-DPI devices and unusual paper sizes.
      const ratio = Math.min(devicePixelRatio || 1, 8192 / Math.max(w, h), Math.sqrt(16e6 / (w * h)))
      const canvas = document.createElement('canvas')
      canvas.width = Math.max(1, Math.ceil(w * ratio))
      canvas.height = Math.max(1, Math.ceil(h * ratio))
      canvas.style.width = w + 'px'
      canvas.style.height = h + 'px'
      canvas.setAttribute('aria-label', 'PDF page ' + number + ' of ' + pdf.numPages)
      canvas.setAttribute('role', 'img')
      active?.cancel()
      active = page.render({
        canvasContext: canvas.getContext('2d', { alpha: false }),
        viewport,
        transform: [ratio, 0, 0, ratio, 0, 0],
        annotationMode: AnnotationMode.DISABLE,
      })
      await active.promise
      return canvas
    },
    destroy() {
      active?.cancel()
      return loading.destroy()
    },
  }
}
