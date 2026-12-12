<script setup>
import { RouterLink } from 'vue-router'
import { Mail, Phone, MapPin, Linkedin, Instagram, Github, ArrowUpRight } from 'lucide-vue-next'
import BrandLogo from './BrandLogo.vue'

defineProps({
  settings: {
    type: Object,
    default: null,
  },
})

const socialIconMap = {
  Linkedin,
  Instagram,
  Github,
}
</script>

<template>
  <footer v-if="settings" class="bg-navy text-white border-t border-navy-dark">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
      <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-12">
        <!-- Brand Column -->
        <div class="lg:col-span-4">
          <RouterLink to="/" class="inline-block">
            <BrandLogo light />
          </RouterLink>
          <p class="mt-3 text-xs font-semibold tracking-wider text-cyan uppercase">
            {{ settings.tagline }}
          </p>
          <p class="mt-4 max-w-sm text-sm leading-relaxed text-slate-300">
            {{ settings.description }}
          </p>

          <!-- Social Media -->
          <div class="mt-6 flex items-center gap-3">
            <a
              v-for="social in settings.socialLinks"
              :key="social.name"
              :href="social.url"
              target="_blank"
              rel="noopener noreferrer"
              :aria-label="social.name"
              class="inline-flex h-9 w-9 items-center justify-center rounded-md border border-white/15 bg-white/5 text-slate-300 transition-colors hover:border-cyan hover:bg-cyan/15 hover:text-white"
            >
              <component :is="socialIconMap[social.icon]" class="h-4 w-4" />
            </a>
          </div>
        </div>

        <!-- Quick Links -->
        <div class="lg:col-span-2">
          <h3 class="font-heading text-sm font-semibold tracking-wide text-white">
            {{ settings.quickLinksTitle }}
          </h3>
          <ul class="mt-4 space-y-2.5">
            <li v-for="item in settings.quickLinks" :key="item.link">
              <RouterLink
                :to="item.link"
                class="text-sm text-slate-300 transition-colors hover:text-cyan"
              >
                {{ item.label }}
              </RouterLink>
            </li>
          </ul>
        </div>

        <!-- Services Links -->
        <div class="lg:col-span-3">
          <h3 class="font-heading text-sm font-semibold tracking-wide text-white">
            {{ settings.servicesTitle }}
          </h3>
          <ul class="mt-4 space-y-2.5">
            <li v-for="item in settings.servicesLinks" :key="item.link">
              <RouterLink
                :to="item.link"
                class="text-sm text-slate-300 transition-colors hover:text-cyan"
              >
                {{ item.label }}
              </RouterLink>
            </li>
          </ul>
        </div>

        <!-- Contact Information -->
        <div class="lg:col-span-3">
          <h3 class="font-heading text-sm font-semibold tracking-wide text-white">
            {{ settings.contactTitle }}
          </h3>
          <ul class="mt-4 space-y-3 text-sm text-slate-300">
            <li>
              <a
                :href="`mailto:${settings.contact.email}`"
                class="inline-flex items-center gap-2.5 transition-colors hover:text-cyan"
              >
                <Mail class="h-4 w-4 shrink-0 text-cyan" />
                <span>{{ settings.contact.email }}</span>
              </a>
            </li>
            <li>
              <a
                :href="settings.contact.whatsappUrl"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-2.5 transition-colors hover:text-cyan"
              >
                <Phone class="h-4 w-4 shrink-0 text-cyan" />
                <span>{{ settings.contact.phone }}</span>
                <ArrowUpRight class="h-3.5 w-3.5 opacity-60" />
              </a>
            </li>
            <li class="flex items-start gap-2.5">
              <MapPin class="mt-0.5 h-4 w-4 shrink-0 text-cyan" />
              <span>{{ settings.contact.location }}</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- Bottom Bar -->
      <div
        class="mt-12 flex flex-col items-start justify-between gap-4 border-t border-white/10 pt-8 text-xs text-slate-400 sm:flex-row sm:items-center"
      >
        <p>{{ settings.copyright }}</p>
        <p class="text-slate-400">{{ settings.positioning }}</p>
      </div>
    </div>
  </footer>
</template>
