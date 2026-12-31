// Set the theme before the first paint. Store only the appearance preference.
(() => {
  const key = 'laravel-bloodpdf-theme'
  const system = matchMedia('(prefers-color-scheme: dark)')
  let preference
  try { preference = localStorage.getItem(key) } catch {}

  function apply() {
    const dark = preference ? preference === 'dark' : system.matches
    document.documentElement.dataset.theme = dark ? 'dark' : 'light'
    const button = document.querySelector('.theme')
    if (button) {
      button.setAttribute('aria-pressed', String(dark))
      button.title = dark ? 'Switch to light mode' : 'Switch to dark mode'
    }
  }

  apply()
  system.addEventListener('change', apply)
  addEventListener('pageshow', () => {
    try { preference = localStorage.getItem(key) } catch {}
    apply()
  })
  addEventListener('DOMContentLoaded', () => {
    apply()
    document.querySelector('.theme').addEventListener('click', () => {
      preference = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark'
      try { localStorage.setItem(key, preference) } catch {}
      apply()
    })
  })
})()
