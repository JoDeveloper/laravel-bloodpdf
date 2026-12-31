const examples = {
  report: ['Monthly report', 'monthly trail report with a mountain lake and a table of repairs'],
  invoice: ['Itemized invoice', 'studio invoice with a deposit and remaining balance'],
  dashboard: ['Sales dashboard', 'sales dashboard with line, bar and doughnut charts'],
  webfonts: ['Bilingual boarding pass', 'English and Arabic boarding pass with embedded WOFF2 fonts'],
}

const one = selector => document.querySelector(selector)
const choices = document.querySelectorAll('[data-demo]')

function selectDemo(name) {
  if (!Object.hasOwn(examples, name)) return
  const [title, description] = examples[name]
  const file = name + '.pdf'
  for (const link of choices) {
    if (link.dataset.demo === name) link.setAttribute('aria-current', 'true')
    else link.removeAttribute('aria-current')
  }
  one('#example-name').textContent = title
  one('#method').textContent = name === 'webfonts' ? 'route' : 'view'
  one('#template').textContent = "'demos." + name + "'"
  one('#filename').textContent = "'" + file + "'"
  one('#source').href = 'https://github.com/JoDeveloper/laravel-bloodpdf/blob/main/examples/gallery/' + name + '.blade.php'
  one('#preview img').src = 'demos/' + name + '.png'
  one('#preview img').alt = 'Open the ' + description + ' PDF'
  one('#open span').textContent = file
  for (const id of ['#preview', '#open', '#download']) one(id).href = 'demos/' + file
}

selectDemo(new URL(location.href).searchParams.get('demo'))
for (const link of choices) {
  link.addEventListener('click', event => {
    if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return
    event.preventDefault()
    selectDemo(link.dataset.demo)
    const url = new URL(location.href)
    url.searchParams.set('demo', link.dataset.demo)
    url.hash = ''
    history.replaceState(null, '', url)
  })
}

for (const box of document.querySelectorAll('.codebox')) {
  const button = document.createElement('button')
  button.className = 'copy'
  button.setAttribute('aria-label', 'Copy code')
  button.innerHTML = '<svg aria-hidden="true"><use href="#copy"/></svg><span aria-live="polite"></span>'
  const status = button.querySelector('span')
  const label = box.classList.contains('featured') ? 'Copy' : ''
  status.textContent = label
  let reset
  button.addEventListener('click', async () => {
    const code = box.querySelector('code')
    try {
      await navigator.clipboard.writeText(code.textContent)
      status.textContent = 'Copied'
    } catch {
      window.getSelection().selectAllChildren(code)
      status.textContent = 'Selected'
    }
    clearTimeout(reset)
    reset = setTimeout(() => { status.textContent = label }, 1800)
  })
  box.append(button)
}

const topics = [...document.querySelectorAll('article section')]
function highlightTopic() {
  let current = topics.findLast(section => section.getBoundingClientRect().top <= 122)
  if (scrollY + innerHeight >= document.documentElement.scrollHeight - 2) current = topics.at(-1)
  for (const link of document.querySelectorAll('aside a')) {
    if (link.hash === '#' + current?.id) link.setAttribute('aria-current', 'location')
    else link.removeAttribute('aria-current')
  }
}
window.addEventListener('scroll', highlightTopic, { passive: true })
highlightTopic()
