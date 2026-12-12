import { createRouter, createWebHistory } from 'vue-router'
import HomePage from '@/pages/HomePage.vue'
import PlaceholderPage from '@/pages/PlaceholderPage.vue'
import AdminOverviewPage from '@/pages/admin/AdminOverviewPage.vue'
import AdminHomePage from '@/pages/admin/AdminHomePage.vue'
import AdminServicesPage from '@/pages/admin/AdminServicesPage.vue'
import AdminPortfolioPage from '@/pages/admin/AdminPortfolioPage.vue'
import AdminNavigationPage from '@/pages/admin/AdminNavigationPage.vue'
import AdminSettingsPage from '@/pages/admin/AdminSettingsPage.vue'
import AdminDatabasePage from '@/pages/admin/AdminDatabasePage.vue'

const routes = [
  {
    path: '/',
    name: 'home',
    component: HomePage,
    meta: { titleKey: 'Home' },
  },
  {
    path: '/about',
    name: 'about',
    component: PlaceholderPage,
    meta: { titleKey: 'About Us' },
  },
  {
    path: '/services',
    name: 'services',
    component: PlaceholderPage,
    meta: { titleKey: 'Services' },
  },
  {
    path: '/services/:slug',
    name: 'service-detail',
    component: PlaceholderPage,
    meta: { titleKey: 'Service' },
  },
  {
    path: '/services/:category/:slug',
    name: 'sub-service-detail',
    component: PlaceholderPage,
    meta: { titleKey: 'Service' },
  },
  {
    path: '/portfolio',
    name: 'portfolio',
    component: PlaceholderPage,
    meta: { titleKey: 'Portfolio' },
  },
  {
    path: '/portfolio/:slug',
    name: 'portfolio-detail',
    component: PlaceholderPage,
    meta: { titleKey: 'Project' },
  },
  {
    path: '/insights',
    name: 'insights',
    component: PlaceholderPage,
    meta: { titleKey: 'Insights' },
  },
  {
    path: '/contact',
    name: 'contact',
    component: PlaceholderPage,
    meta: { titleKey: 'Contact' },
  },
  {
    path: '/admin',
    name: 'admin-overview',
    component: AdminOverviewPage,
    meta: { layout: 'admin', titleKey: 'Admin Overview' },
  },
  {
    path: '/admin/home',
    name: 'admin-home',
    component: AdminHomePage,
    meta: { layout: 'admin', titleKey: 'Homepage Sections' },
  },
  {
    path: '/admin/services',
    name: 'admin-services',
    component: AdminServicesPage,
    meta: { layout: 'admin', titleKey: 'Services Manager' },
  },
  {
    path: '/admin/portfolio',
    name: 'admin-portfolio',
    component: AdminPortfolioPage,
    meta: { layout: 'admin', titleKey: 'Portfolio Manager' },
  },
  {
    path: '/admin/navigation',
    name: 'admin-navigation',
    component: AdminNavigationPage,
    meta: { layout: 'admin', titleKey: 'Navigation Manager' },
  },
  {
    path: '/admin/settings',
    name: 'admin-settings',
    component: AdminSettingsPage,
    meta: { layout: 'admin', titleKey: 'Site Settings' },
  },
  {
    path: '/admin/database',
    name: 'admin-database',
    component: AdminDatabasePage,
    meta: { layout: 'admin', titleKey: 'Database Schema' },
  },
  {
    path: '/:pathMatch(.*)*',
    name: 'not-found',
    component: PlaceholderPage,
    meta: { titleKey: '404' },
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior(to, _from, savedPosition) {
    if (savedPosition) {
      return savedPosition
    }
    if (to.hash) {
      return {
        el: to.hash,
        behavior: 'smooth',
      }
    }
    return { top: 0 }
  },
})

export default router
