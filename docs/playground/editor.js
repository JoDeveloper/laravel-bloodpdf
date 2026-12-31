// The visible code layer contains only text nodes. The browser never parses
// the user's document as page content or follows any links in it.
const tokens = {
  html: /<!--[\s\S]*?-->|<\/?[\w:-]+|\/?>|"[^"\n]*"|'[^'\n]*'/g,
  css: /\/\*[\s\S]*?\*\/|#[\da-fA-F]{3,8}\b|@[\w-]+|[-\w]{1,64}(?=\s*:)|-?\d+(?:\.\d+)?(?:px|pt|mm|rem|em|%)?|"[^"\n]*"|'[^'\n]*'/g,
}

function color(token, language) {
  if (token.startsWith('<!--') || token.startsWith('/*')) return 'comment'
  if (/^["']/.test(token)) return 'str'
  if (language === 'html') return 'tag'
  if (token.startsWith('@')) return 'kw'
  return /^[#\d]/.test(token) ? 'str' : 'num'
}

export function editor(id, onEdit) {
  const input = document.getElementById(id)
  const box = input.parentElement
  const lines = box.querySelector('.lines')
  const syntax = box.querySelector('.syntax')

  function syncScroll() {
    lines.style.transform = 'translateY(' + (-input.scrollTop) + 'px)'
    syntax.scrollTop = input.scrollTop
    syntax.scrollLeft = input.scrollLeft
  }

  function refresh() {
    const code = input.value
    const highlight = code.length < 24000
    box.classList.toggle('highlight', highlight)
    syntax.replaceChildren()
    lines.textContent = highlight ? code.split('\n').map((_, i) => i + 1).join('\n') : ''
    if (!highlight) return
    const fragment = document.createDocumentFragment()
    let pos = 0
    for (const match of code.matchAll(tokens[id])) {
      const span = document.createElement('span')
      span.className = color(match[0], id)
      span.textContent = match[0]
      fragment.append(code.slice(pos, match.index), span)
      pos = match.index + match[0].length
    }
    fragment.append(code.slice(pos) + '\n')
    syntax.append(fragment)
    syncScroll()
  }

  input.addEventListener('scroll', syncScroll)
  input.addEventListener('input', () => { refresh(); onEdit() })
  return {
    get value() { return input.value },
    set value(value) {
      input.value = value
      input.scrollTop = input.scrollLeft = 0
      refresh()
    },
  }
}
