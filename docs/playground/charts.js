import './vendor/charts/chart.umd.min.js'
import { dataUrl } from './files.js'

const Chart = globalThis.Chart

const supported = new Set(['bar', 'line', 'pie', 'doughnut', 'polarArea', 'radar', 'scatter', 'bubble'])
const maxCharts = 4
const maxConfigBytes = 32 * 1024
const maxValues = 300

class LiteralParser {
  constructor(source) {
    this.source = source
    this.index = 0
    this.nodes = 0
  }

  whitespace() {
    while (this.index < this.source.length) {
      if (/\s/.test(this.source[this.index])) this.index++
      else if (this.source.startsWith('//', this.index)) {
        const end = this.source.indexOf('\n', this.index + 2)
        this.index = end < 0 ? this.source.length : end + 1
      } else if (this.source.startsWith('/*', this.index)) {
        const end = this.source.indexOf('*/', this.index + 2)
        if (end < 0) throw new Error('Chart.js config has an unclosed comment.')
        this.index = end + 2
      } else break
    }
  }

  value(depth = 0) {
    this.whitespace()
    if (++this.nodes > 5000 || depth > 24) throw new Error('Chart.js config is too complex for the playground.')
    const char = this.source[this.index]
    if (char === '{') return this.object(depth + 1)
    if (char === '[') return this.array(depth + 1)
    if (char === '"' || char === "'") return this.string()
    const rest = this.source.slice(this.index)
    const number = rest.match(/^-?(?:\d+\.?\d*|\.\d+)(?:[eE][+-]?\d+)?/)
    if (number) {
      this.index += number[0].length
      const result = Number(number[0])
      if (!Number.isFinite(result)) throw new Error('Chart.js config contains a non-finite number.')
      return result
    }
    const word = rest.match(/^[A-Za-z_$][\w$]*/)?.[0]
    if (word === 'true' || word === 'false' || word === 'null') {
      this.index += word.length
      return word === 'null' ? null : word === 'true'
    }
    throw new Error('Use a literal Chart.js config with strings, numbers, arrays and objects. Functions and variables cannot run in the playground.')
  }

  string() {
    const quote = this.source[this.index++]
    let result = ''
    let closed = false
    while (this.index < this.source.length) {
      const char = this.source[this.index++]
      if (char === quote) {
        closed = true
        break
      } else if (char !== '\\') result += char
      else {
        const escape = this.source[this.index++]
        if (escape === undefined) break
        const simple = { n: '\n', r: '\r', t: '\t', b: '\b', f: '\f', v: '\v', '0': '\0' }
        if (Object.hasOwn(simple, escape)) result += simple[escape]
        else if (escape === 'x' && /^[\da-f]{2}$/i.test(this.source.slice(this.index, this.index + 2))) {
          result += String.fromCharCode(parseInt(this.source.slice(this.index, this.index + 2), 16))
          this.index += 2
        } else if (escape === 'u' && /^[\da-f]{4}$/i.test(this.source.slice(this.index, this.index + 4))) {
          result += String.fromCharCode(parseInt(this.source.slice(this.index, this.index + 4), 16))
          this.index += 4
        } else result += escape
      }
    }
    if (!closed) throw new Error('Chart.js config has an unclosed string.')
    return result
  }

  object(depth) {
    const result = Object.create(null)
    this.index++
    this.whitespace()
    while (this.source[this.index] !== '}') {
      const char = this.source[this.index]
      const key = char === '"' || char === "'" ? this.string() : this.source.slice(this.index).match(/^[A-Za-z_$][\w$]*/)?.[0]
      if (!key) throw new Error('Chart.js config object keys must be plain names or strings.')
      if (char !== '"' && char !== "'") this.index += key.length
      if (key === '__proto__' || key === 'prototype' || key === 'constructor') throw new Error('Chart.js config contains a blocked object key.')
      this.whitespace()
      if (this.source[this.index++] !== ':') throw new Error('Chart.js config needs a colon after each object key.')
      result[key] = this.value(depth)
      this.whitespace()
      if (this.source[this.index] === '}') break
      if (this.source[this.index++] !== ',') throw new Error('Chart.js config needs a comma between object values.')
      this.whitespace()
    }
    if (this.source[this.index++] !== '}') throw new Error('Chart.js config has an unclosed object.')
    return result
  }

  array(depth) {
    const result = []
    this.index++
    this.whitespace()
    while (this.source[this.index] !== ']') {
      result.push(this.value(depth))
      this.whitespace()
      if (this.source[this.index] === ']') break
      if (this.source[this.index++] !== ',') throw new Error('Chart.js config needs a comma between array values.')
      this.whitespace()
    }
    if (this.source[this.index++] !== ']') throw new Error('Chart.js config has an unclosed array.')
    return result
  }
}

function splitCall(source, open) {
  const args = []
  let start = open + 1
  let stack = []
  let quote = ''
  let escaped = false
  for (let i = start; i < source.length; i++) {
    const char = source[i]
    if (quote) {
      if (escaped) escaped = false
      else if (char === '\\') escaped = true
      else if (char === quote) quote = ''
      continue
    }
    if (char === '"' || char === "'" || char === '`') quote = char
    else if (char === '(' || char === '[' || char === '{') stack.push(char)
    else if (char === ')' || char === ']' || char === '}') {
      if (char === ')' && stack.length === 0) {
        args.push(source.slice(start, i).trim())
        return { args, end: i + 1 }
      }
      stack.pop()
    } else if (char === ',' && stack.length === 0) {
      args.push(source.slice(start, i).trim())
      start = i + 1
    }
  }
  throw new Error('Chart.js constructor has an unclosed call.')
}

function chartCalls(script, calls) {
  const pattern = /\bnew\s+Chart\s*\(/g
  let match
  while ((match = pattern.exec(script))) {
    if (calls.length >= maxCharts) throw new Error('The playground supports up to four charts per PDF.')
    const { args, end } = splitCall(script, pattern.lastIndex - 1)
    if (args.length < 2) throw new Error('Chart.js needs a chart target and a config object.')
    const id = args[0].match(/^['"]([^'"]+)['"]$/)?.[1] ??
      args[0].match(/^document\s*\.\s*(?:getElementById|querySelector)\s*\(\s*['"]([^'"]+)['"]\s*\)(?:\s*\.\s*getContext\s*\(\s*['"]2d['"]\s*\))?$/)?.[1]
    const canvasId = id?.startsWith('#') ? id.slice(1) : id
    if (!canvasId || canvasId.length > 128 || /[\u0000-\u001f]/.test(canvasId)) throw new Error('Give Chart.js a direct target such as document.getElementById("salesChart").')
    const parser = new LiteralParser(args[1])
    const config = parser.value()
    parser.whitespace()
    if (parser.index !== args[1].length || !config || typeof config !== 'object' || Array.isArray(config)) {
      throw new Error('Chart.js config must be one plain object literal.')
    }
    calls.push({ id: canvasId, config })
    pattern.lastIndex = end
  }
}

function validate(config) {
  if (!supported.has(config.type)) throw new Error('Supported Chart.js types are bar, line, pie, doughnut, polarArea, radar, scatter and bubble.')
  const datasets = config.data?.datasets
  if (!Array.isArray(datasets) || datasets.length < 1 || datasets.length > 8) throw new Error('A chart needs one to eight data sets.')
  let count = 0
  for (const dataset of datasets) {
    if (!dataset || !Array.isArray(dataset.data)) throw new Error('Chart.js data sets need a literal data array.')
    count += dataset.data.length
  }
  if (count > maxValues) throw new Error('Keep each chart to 300 data values or fewer.')
}

function dimensions(tag) {
  const width = Number(tag.match(/\bwidth\s*=\s*["']?(\d+)/i)?.[1] || 640)
  const height = Number(tag.match(/\bheight\s*=\s*["']?(\d+)/i)?.[1] || 360)
  if (width < 64 || height < 64 || width > 1200 || height > 800) {
    throw new Error('Chart canvas dimensions must be between 64×64 and 1200×800 pixels.')
  }
  return { width, height }
}

async function draw(config, width, height) {
  const canvas = new OffscreenCanvas(width, height)
  const chart = new Chart(canvas, {
    ...config,
    options: { ...config.options, responsive: false, animation: false, devicePixelRatio: 1 },
  })
  try {
    chart.update('none')
    const blob = await canvas.convertToBlob({ type: 'image/png' })
    return dataUrl('image/png', new Uint8Array(await blob.arrayBuffer()))
  } finally {
    chart.destroy()
  }
}

export async function renderCharts(html) {
  const calls = []
  html = html.replace(/<!--[\s\S]*?-->|<script\b[^>]*>([\s\S]*?)<\/script\s*>/gi, (tag, script) => {
    if (!script) return tag
    const count = calls.length
    chartCalls(script, calls)
    return calls.length === count ? tag : ''
  })
  if (!calls.length) return html
  const seen = new Set()
  for (const call of calls) {
    if (seen.has(call.id)) throw new Error('Each Chart.js chart needs its own canvas ID.')
    seen.add(call.id)
    if (new TextEncoder().encode(JSON.stringify(call.config)).length > maxConfigBytes) throw new Error('Keep each Chart.js config under 32 KiB.')
    validate(call.config)
  }
  const replacements = []
  for (const call of calls) {
    const escaped = call.id.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')
    const pattern = new RegExp(`<canvas\\b(?=[^>]*\\bid\\s*=\\s*["']${escaped}["'])[^>]*>[\\s\\S]*?<\\/canvas\\s*>`, 'i')
    const match = pattern.exec(html)
    if (!match) throw new Error('Add a <canvas id="' + call.id + '"> for each Chart.js chart.')
    const tag = match[0].match(/^<canvas\b[^>]*>/i)[0]
    const { width, height } = dimensions(tag)
    const src = await draw(call.config, width, height)
    const image = tag.replace(/^<canvas\b/i, '<img')
      .replace(/\s*\bwidth\s*=\s*(["'])?\d+\1?/i, '')
      .replace(/\s*\bheight\s*=\s*(["'])?\d+\1?/i, '')
      .replace(/\s*\/>$/, '>')
      .replace(/>$/, ' width="' + width + '" height="' + height + '" src="' + src + '" alt="Chart preview">')
    replacements.push({ start: match.index, end: match.index + match[0].length, text: image })
  }
  replacements.sort((a, b) => b.start - a.start)
  for (const replacement of replacements) {
    html = html.slice(0, replacement.start) + replacement.text + html.slice(replacement.end)
  }
  return html
}
