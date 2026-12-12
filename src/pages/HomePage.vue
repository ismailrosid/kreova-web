<script setup>
import HeroSection from '@/components/home/HeroSection.vue'
import TrustedBySection from '@/components/home/TrustedBySection.vue'
import AboutSection from '@/components/home/AboutSection.vue'
import ServicesSection from '@/components/home/ServicesSection.vue'
import PortfolioSection from '@/components/home/PortfolioSection.vue'
import WhyChooseUsSection from '@/components/home/WhyChooseUsSection.vue'
import ProcessSection from '@/components/home/ProcessSection.vue'
import TestimonialsSection from '@/components/home/TestimonialsSection.vue'
import CTASection from '@/components/home/CTASection.vue'
import { useHomeContent } from '@/composables/useHomeContent'
import { useSeo } from '@/composables/useSeo'

const { homeContent, services, portfolio, isLoading, error, reload } = useHomeContent()

useSeo(() => homeContent.value?.seo)
</script>

<template>
  <div v-if="isLoading" class="mx-auto max-w-7xl px-4 py-24 sm:px-6 lg:px-8">
    <div class="animate-pulse space-y-6">
      <div class="h-6 w-48 rounded bg-surface-alt"></div>
      <div class="h-12 w-3/4 rounded bg-surface-alt"></div>
      <div class="h-24 w-1/2 rounded bg-surface-alt"></div>
    </div>
  </div>

  <div v-else-if="error" class="mx-auto max-w-2xl px-4 py-24 text-center">
    <p class="text-sm font-medium text-ink">{{ error }}</p>
    <button
      type="button"
      class="mt-4 rounded-md bg-navy px-4 py-2 text-sm font-medium text-white hover:bg-blue cursor-pointer"
      @click="reload"
    >
      Retry
    </button>
  </div>

  <template v-else-if="homeContent">
    <HeroSection :data="homeContent.hero" />
    <TrustedBySection :data="homeContent.trustedBy" />
    <AboutSection :data="homeContent.about" />
    <ServicesSection :section-meta="homeContent.servicesSection" :services="services" />
    <PortfolioSection :section-meta="homeContent.portfolioSection" :portfolio="portfolio" />
    <WhyChooseUsSection :data="homeContent.advantages" />
    <ProcessSection :data="homeContent.process" />
    <TestimonialsSection :data="homeContent.testimonials" />
    <CTASection :data="homeContent.cta" />
  </template>
</template>
