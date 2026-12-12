import { onMounted, onBeforeUnmount, ref } from 'vue'

export function useScrollReveal(options = { threshold: 0.12 }) {
  const targetRef = ref(null)
  const isVisible = ref(false)
  let observer = null

  onMounted(() => {
    if (typeof IntersectionObserver === 'undefined' || !targetRef.value) {
      isVisible.value = true
      return
    }

    observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          isVisible.value = true
          observer?.unobserve(entry.target)
        }
      })
    }, options)

    observer.observe(targetRef.value)
  })

  onBeforeUnmount(() => {
    observer?.disconnect()
  })

  return {
    targetRef,
    isVisible,
  }
}
