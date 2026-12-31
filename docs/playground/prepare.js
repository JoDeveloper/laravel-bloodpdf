import { documentSource } from './examples.js'
import { maxInput, limitMessage } from './engine.js'
import { assetLoader } from './assets.js'

const embed = assetLoader()

export async function prepare(html, css, selected) {
  const original = documentSource(html, css)
  if (new TextEncoder().encode(original).length > maxInput) throw new RangeError(limitMessage)

  if (/\sclass\s*=/i.test(html)) {
    const { tailwindCss } = await import('./tailwind.js')
    const utilities = await tailwindCss(html, css)
    if (utilities) css = utilities + '\n' + css
  }
  if (/\bnew\s+Chart\s*\(/.test(html)) {
    const { renderCharts } = await import('./charts.js')
    html = await renderCharts(html)
  }
  return embed(documentSource(html, css), selected)
}
