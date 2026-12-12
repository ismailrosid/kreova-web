import { watchEffect } from 'vue'

export function useSeo(seoGetter) {
  watchEffect(() => {
    const seo = typeof seoGetter === 'function' ? seoGetter() : seoGetter
    if (!seo) return

    if (seo.title) {
      document.title = seo.title
    }

    const updateMeta = (selector, attrName, attrValue, content) => {
      if (!content) return
      let el = document.querySelector(selector)
      if (!el) {
        el = document.createElement('meta')
        el.setAttribute(attrName, attrValue)
        document.head.appendChild(el)
      }
      el.setAttribute('content', content)
    }

    updateMeta('meta[name="description"]', 'name', 'description', seo.description)
    updateMeta('meta[property="og:title"]', 'property', 'og:title', seo.ogTitle || seo.title)
    updateMeta(
      'meta[property="og:description"]',
      'property',
      'og:description',
      seo.ogDescription || seo.description
    )
  })
}
