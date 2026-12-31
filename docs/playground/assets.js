import { loadFile } from './files.js'

const urlValue = /url\(\s*(?:"([^"]*)"|'([^']*)'|([^'")\s]+))\s*\)/gi
const attr = /(\s)([\w:-]+)(\s*=\s*)("[^"]*"|'[^']*'|[^\s>]+)/g
const unquote = value => value.replace(/^(['"])([\s\S]*)\1$/, '$2')

// Only extract font declarations. A remote stylesheet cannot inject markup or scripts.
function fontRules(sheet, base) {
  const rules = []
  for (const [, body] of sheet.replace(/\/\*[\s\S]*?\*\//g, '').matchAll(/@font-face\s*\{([^{}]+)\}/gi)) {
    const family = body.match(/font-family\s*:\s*['"]?([\p{L}\d _.-]+)/iu)?.[1]?.trim()
    const weight = body.match(/font-weight\s*:\s*(\d+|bold)/i)?.[1] || '400'
    const style = body.match(/font-style\s*:\s*(italic|oblique)/i)?.[1] || 'normal'
    const match = body.matchAll(urlValue).next().value
    if (!family || !match) continue
    const address = new URL(match[1] || match[2] || match[3], base)
    if (address.protocol !== 'https:') continue
    rules.push({ family, weight, style, url: address.href, range: body.match(/unicode-range\s*:\s*([^;]+)/i)?.[1] })
  }
  if (!rules.length) throw Error('No supported @font-face rules found')
  return rules
}

function usesRange(range, text) {
  if (!range) return true
  for (const [, start, end] of range.matchAll(/U\+([0-9a-f]{1,6})(?:-([0-9a-f]{1,6}))?/gi)) {
    const first = parseInt(start, 16)
    const last = end ? parseInt(end, 16) : first
    if (first <= last && last <= 0x10ffff && new RegExp('[\\u{' + start + '}-\\u{' + (end || start) + '}]', 'u').test(text)) return true
  }
  return false
}

function publicUrl(raw) {
  let url
  try { url = new URL(raw.replace(/&amp;/gi, '&')) } catch { return }
  url.hash = ''
  if (url.protocol !== 'https:' || url.port || url.username || url.password || url.href.length > 2048) return
  if (!/\.[a-z]{2,}$/i.test(url.hostname) || /\.(?:local|localhost|internal|test|home|lan)$/i.test(url.hostname)) return
  return url.href
}

// Never fetch a new address just because a visitor types, pastes or edits it.
// Fonts discovered in a linked stylesheet get a separate review before loading.
export function assetLoader() {
  const cache = new Map()
  return async (source, selected = []) => {
    const files = new Map()
    const text = source.replace(/<(style|script)\b[^>]*>[\s\S]*?<\/\1\s*>|<[^>]*>/gi, '')
    function replace() {
      let size = 0
      function resolve(raw, kind) {
        if (!/^(?:https?:)?\/\//i.test(raw)) return
        const url = publicUrl(raw)
        const key = kind + ' ' + (url || raw)
        if (!files.has(key)) {
          if (files.size >= 12) throw Error('Use up to 12 remote files per example.')
          files.set(key, { key, url: url || raw, kind, error: url ? '' : 'Use a public HTTPS URL', blocked: !url })
        }
        const value = cache.get(key)
        if (typeof value === 'string') {
          size += value.length
          if (size > 5 * 1024 * 1024) {
            cache.delete(key)
            throw Error('Embedded files exceed 5 MiB. Use fewer or smaller images and fonts.')
          }
        }
        return value
      }
      function sheet(url) {
        const rules = resolve(url, 'sheet')
        if (!rules) return ''
        return rules.filter(rule => usesRange(rule.range, text)).map(({family, weight, style, url}) => {
          const data = resolve(url, 'font')
          return data ? '@font-face{font-family:"' + family + '";font-weight:' + weight +
            ';font-style:' + style + ';src:url(' + data + ')}' : ''
        }).join('\n')
      }
      function css(value) {
        return value.replace(/\/\*[\s\S]*?\*\/|@import\s+(?:url\(\s*)?["']?(https?:\/\/[^\s"')]+)["']?\s*\)?\s*;|@font-face\s*\{[^{}]*\}|(?:background(?:-image)?|list-style(?:-image)?)\s*:[^;{}]+/gi, (part, imported) => {
          if (part.startsWith('/*')) return part
          if (imported) return sheet(imported) || part
          const kind = /^@font-face/i.test(part) ? 'font' : 'image'
          const embedded = part.replace(urlValue, (token, a, b, c) => {
            const data = resolve(a || b || c || '', kind)
            return data ? 'url(' + data + ')' : token
          })
          return kind === 'font'
            ? embedded.replace(/(url\(data:font\/ttf;base64,[^)]+\))\s*format\(\s*['"]?woff2['"]?\s*\)/gi, '$1')
            : embedded
        })
      }
      return source.replace(/<!--[\s\S]*?-->|<(script|style)\b[^>]*>[\s\S]*?<\/\1\s*>|<[a-z](?:[^<>"']|"[^"]*"|'[^']*')*>/gi, (tag, element) => {
        if (tag.startsWith('<!--') || element?.toLowerCase() === 'script') return tag
        if (element) return css(tag)
        if (/^<link\b/i.test(tag)) {
          const attrs = Object.fromEntries([...tag.matchAll(attr)].map(m => [m[2].toLowerCase(), unquote(m[4])]))
          if (attrs.rel?.toLowerCase() !== 'stylesheet' || !attrs.href) return tag
          const rules = sheet(attrs.href)
          return rules ? '<style>' + rules + '</style>' : tag
        }
        return tag.replace(attr, (token, space, key, equals, value) => {
          if (/^style$/i.test(key)) return space + key + equals + css(value)
          if (!/^<img\b/i.test(tag) || !/^src$/i.test(key)) return token
          const data = resolve(unquote(value), 'image')
          return data ? space + key + equals + '"' + data + '"' : token
        })
      })
    }
    let prepared = replace()
    for (const key of cache.keys()) if (!files.has(key)) cache.delete(key)
    if (selected.length) {
      await Promise.all([...files.values()].map(async item => {
        if (item.blocked || cache.has(item.key) || !selected.includes(item.key)) return
        try {
          const data = await loadFile(item.url, item.kind)
          cache.set(item.key, item.kind === 'sheet' ? fontRules(data, item.url) : data)
        } catch (error) {
          item.error = error.constructor === Error ? error.message : 'Check CORS, file format and availability'
        }
      }))
      prepared = replace()
    }
    const assets = [...files.values()].map(item => ({ ...item, loaded: cache.has(item.key) }))
    return { source: prepared, assets }
  }
}
