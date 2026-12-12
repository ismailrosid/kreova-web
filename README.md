# KREOVA — Public Website Frontend

Public website for **KREOVA** (*Creative Technology & Digital Solutions Agency*), built with Vue 3 (Composition API), Vite, Vue Router, Pinia, Tailwind CSS, Lucide Icons, and Axios.

## Architecture Overview

This project separates presentation, state, data access, and content so that the frontend can transition seamlessly from local JSON files to a Laravel REST API without modifying UI components:

```text
Vue Component
    ↓
Composable (useHomeContent, useSiteData)
    ↓
Content Service (src/services/content/contentService.js)
    ├── jsonProvider.js  (Current — reads src/data/*.json)
    └── apiProvider      (Future — uses Axios apiClient.js)
```

## Directory Structure

```text
src/
├── assets/styles/main.css       # Tailwind CSS v4 + KREOVA design tokens
├── components/
│   ├── common/                  # AppHeader, AppFooter, BaseButton, BrandLogo, LanguageSwitcher, SectionHeader
│   └── home/                    # 9 modular homepage sections
├── composables/                 # useHomeContent, useSiteData, useSeo, useScrollReveal
├── data/
│   ├── home/
│   │   ├── id.json              # Indonesian homepage content (default)
│   │   └── en.json              # English homepage content
│   ├── navigation.json          # Header navigation & dropdown menus (ID/EN)
│   ├── services.json            # 5 service categories & sub-services (ID/EN)
│   ├── portfolio.json           # Portfolio categories & sample projects (ID/EN)
│   └── site-settings.json       # Brand info, contact details, social links, footer (ID/EN)
├── layouts/DefaultLayout.vue
├── pages/
│   ├── HomePage.vue
│   └── PlaceholderPage.vue
├── router/index.js
├── services/
│   ├── api/apiClient.js         # Pre-configured Axios instance
│   └── content/
│       ├── contentService.js
│       └── jsonProvider.js
└── stores/languageStore.js      # Pinia store for ID/EN persistence in localStorage
```

## How to Add or Modify Content

All website text, navigation, services, portfolio projects, and footer details live in `src/data/`. Components never hardcode copy.

### 1. Update Homepage Sections (`src/data/home/id.json` & `en.json`)
- Edit `hero`, `about`, `advantages`, `process`, `cta`, or `seo` fields directly in both `id.json` and `en.json`.
- To hide **Trusted By** or **Testimonials**, set `"isEnabled": false` inside `trustedBy` or `testimonials`.

### 2. Add a New Service (`src/data/services.json`)
Add a new object inside both `"id"` and `"en"` arrays:
```json
{
  "id": "cloud-consulting",
  "slug": "cloud-consulting",
  "icon": "Layers",
  "title": "Cloud Consulting",
  "description": "Short service summary.",
  "features": ["Architecture Review", "Migration", "DevOps"],
  "link": "/services/cloud-consulting"
}
```
Supported Lucide icon names in `ServicesSection.vue`: `Globe`, `Cpu`, `Palette`, `Film`, `TrendingUp`.

### 3. Add a New Portfolio Project (`src/data/portfolio.json`)
Add a new object inside `"id.items"` and `"en.items"` matching an existing `categorySlug` (`website`, `application`, `branding`, `multimedia`, `marketing`), and place the thumbnail in `public/images/portfolio/`.

### 4. Switch to Laravel Backend API (Future)
Set environment variables in `.env`:
```env
VITE_CONTENT_SOURCE=api
VITE_API_BASE_URL=https://api.kreova.id/api/v1
```

## Development Commands

```bash
npm install
npm run dev
npm run build
npm run preview
```
