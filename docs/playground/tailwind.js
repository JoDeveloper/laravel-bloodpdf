const maxCandidates = 512
const maxGeneratedBytes = 512 * 1024
let compiler

// Pass only simple theme variables to the compiler. The original stylesheet
// still goes to BloodPDF, including @page and other document styles.
function themeBlocks(css) {
  const blocks = []
  const plain = css.replace(/\/\*[\s\S]*?\*\//g, '')
  for (const [, mode, body] of plain.matchAll(/@theme(?:\s+(inline|static|default))?\s*\{([^{}]*)\}/g)) {
    const variables = body.split(';').map(item => item.trim())
      .filter(item => /^--[\w-]+\s*:\s*[^@{};]+$/.test(item))
    if (variables.length) blocks.push('@theme ' + (mode || '') + '{' + variables.join(';') + ';}')
  }
  return blocks.join('\n')
}

/**
 * Compile Tailwind 4 utilities from literal classes in the supplied HTML.
 * Only @theme blocks from the CSS editor enter the compiler. User HTML and CSS
 * are never executed or passed to a network loader.
 */
export async function tailwindCss(html, css) {
  const classes = []
  for (const match of html.matchAll(
    /\sclass\s*=\s*(?:"([^"]*)"|'([^']*)'|([^\s>]+))/gi,
  )) {
    classes.push(match[1] ?? match[2] ?? match[3])
  }
  const classSource = classes.join(' ')
  if (!classSource.trim()) return ''
  compiler ??= import('./vendor/tailwind/tailwindcss-in-browser.js')
  const { compileCss, extractClassNameCandidates } = await compiler
  const candidates = [...new Set(extractClassNameCandidates(classSource))]
  if (!candidates.length) return ''
  if (candidates.length > maxCandidates) {
    throw new RangeError('Use 512 or fewer distinct HTML class candidates.')
  }

  const output = await compileCss(candidates, themeBlocks(css), {
    addPreflight: false,
  })
  if (new TextEncoder().encode(output).length > maxGeneratedBytes) {
    throw new RangeError('Tailwind output is too large. Use fewer utility classes.')
  }
  return output
}
