-- ============================================================================
-- KREOVA — Relational Database Schema (MySQL 8+ / MariaDB / Laravel Ready)
-- Designed directly from the KREOVA Public Homepage & Navigation structure
-- Supports bilingual content (id / en) and dynamic section management
-- ============================================================================

CREATE TABLE languages (
  code VARCHAR(5) PRIMARY KEY,            -- 'id', 'en'
  name VARCHAR(50) NOT NULL,
  is_default BOOLEAN NOT NULL DEFAULT FALSE,
  is_active BOOLEAN NOT NULL DEFAULT TRUE
);

CREATE TABLE admin_users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('super_admin', 'editor') NOT NULL DEFAULT 'editor',
  last_login_at TIMESTAMP NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ----------------------------------------------------------------------------
-- 1. Site Settings & Footer (site-settings.json)
-- ----------------------------------------------------------------------------
CREATE TABLE site_settings (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  lang VARCHAR(5) NOT NULL,
  brand_name VARCHAR(100) NOT NULL DEFAULT 'KREOVA',
  positioning VARCHAR(180) NOT NULL,
  tagline VARCHAR(180) NOT NULL,
  description TEXT NOT NULL,
  email VARCHAR(160) NOT NULL,
  phone VARCHAR(40) NOT NULL,
  whatsapp_url VARCHAR(255) NULL,
  location VARCHAR(180) NULL,
  social_links JSON NULL,                 -- [{ name, url, icon }]
  copyright_text VARCHAR(255) NOT NULL,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_site_settings_lang (lang),
  CONSTRAINT fk_site_settings_lang FOREIGN KEY (lang) REFERENCES languages(code)
);

-- ----------------------------------------------------------------------------
-- 2. Navigation & Multi-Level Dropdowns (navigation.json & footer links)
-- ----------------------------------------------------------------------------
CREATE TABLE navigation_items (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  lang VARCHAR(5) NOT NULL,
  location ENUM('header', 'footer_quick', 'footer_services') NOT NULL DEFAULT 'header',
  parent_id BIGINT UNSIGNED NULL,         -- Self-referencing for Level 1 & Level 2 flyouts
  label VARCHAR(120) NOT NULL,
  link VARCHAR(255) NOT NULL,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_nav_lang_loc (lang, location, sort_order),
  CONSTRAINT fk_nav_lang FOREIGN KEY (lang) REFERENCES languages(code),
  CONSTRAINT fk_nav_parent FOREIGN KEY (parent_id) REFERENCES navigation_items(id) ON DELETE CASCADE
);

-- ----------------------------------------------------------------------------
-- 3. Homepage Sections & SEO Metadata (home/{lang}.json)
-- ----------------------------------------------------------------------------
CREATE TABLE home_sections (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  lang VARCHAR(5) NOT NULL,
  section_key ENUM(
    'seo', 'hero', 'trusted_by', 'about',
    'services_header', 'portfolio_header',
    'advantages_header', 'process_header',
    'testimonials_header', 'cta'
  ) NOT NULL,
  eyebrow VARCHAR(160) NULL,
  title VARCHAR(255) NULL,
  description TEXT NULL,
  secondary_description TEXT NULL,
  image_url VARCHAR(255) NULL,
  image_alt VARCHAR(255) NULL,
  primary_cta_label VARCHAR(100) NULL,
  primary_cta_link VARCHAR(255) NULL,
  secondary_cta_label VARCHAR(100) NULL,
  secondary_cta_link VARCHAR(255) NULL,
  extra_payload JSON NULL,                -- e.g. hero highlights, demoBadge, filter labels
  is_enabled BOOLEAN NOT NULL DEFAULT TRUE,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_home_section_lang (lang, section_key),
  CONSTRAINT fk_home_sections_lang FOREIGN KEY (lang) REFERENCES languages(code)
);

-- ----------------------------------------------------------------------------
-- 4. Trusted Sectors / Partner Logos (TrustedBySection)
-- ----------------------------------------------------------------------------
CREATE TABLE trusted_items (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  lang VARCHAR(5) NOT NULL,
  code VARCHAR(20) NULL,
  name VARCHAR(120) NOT NULL,
  logo_url VARCHAR(255) NULL,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  CONSTRAINT fk_trusted_lang FOREIGN KEY (lang) REFERENCES languages(code)
);

-- ----------------------------------------------------------------------------
-- 5. About Capabilities (AboutSection)
-- ----------------------------------------------------------------------------
CREATE TABLE about_capabilities (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  lang VARCHAR(5) NOT NULL,
  title VARCHAR(140) NOT NULL,
  description TEXT NOT NULL,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  CONSTRAINT fk_about_cap_lang FOREIGN KEY (lang) REFERENCES languages(code)
);

-- ----------------------------------------------------------------------------
-- 6. Services & Sub-Services (services.json)
-- ----------------------------------------------------------------------------
CREATE TABLE services (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  lang VARCHAR(5) NOT NULL,
  slug VARCHAR(120) NOT NULL,
  icon VARCHAR(60) NOT NULL DEFAULT 'Globe',
  title VARCHAR(150) NOT NULL,
  description TEXT NOT NULL,
  link VARCHAR(255) NOT NULL,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_services_lang_slug (lang, slug),
  CONSTRAINT fk_services_lang FOREIGN KEY (lang) REFERENCES languages(code)
);

CREATE TABLE service_features (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  service_id BIGINT UNSIGNED NOT NULL,
  label VARCHAR(150) NOT NULL,
  link VARCHAR(255) NULL,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  CONSTRAINT fk_service_features_service FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
);

-- ----------------------------------------------------------------------------
-- 7. Portfolio Categories & Projects (portfolio.json)
-- ----------------------------------------------------------------------------
CREATE TABLE portfolio_categories (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  lang VARCHAR(5) NOT NULL,
  slug VARCHAR(80) NOT NULL,
  label VARCHAR(100) NOT NULL,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  UNIQUE KEY uq_port_cat_lang_slug (lang, slug),
  CONSTRAINT fk_port_cat_lang FOREIGN KEY (lang) REFERENCES languages(code)
);

CREATE TABLE portfolio_projects (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  lang VARCHAR(5) NOT NULL,
  category_id BIGINT UNSIGNED NOT NULL,
  slug VARCHAR(140) NOT NULL,
  title VARCHAR(180) NOT NULL,
  client_or_industry VARCHAR(160) NULL,
  description TEXT NOT NULL,
  thumbnail_url VARCHAR(255) NOT NULL,
  tags JSON NULL,                         -- ["Company Profile", "SEO-Ready"]
  is_sample BOOLEAN NOT NULL DEFAULT TRUE,
  sample_label VARCHAR(80) NULL,
  is_featured BOOLEAN NOT NULL DEFAULT TRUE,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_port_proj_lang_slug (lang, slug),
  CONSTRAINT fk_port_proj_lang FOREIGN KEY (lang) REFERENCES languages(code),
  CONSTRAINT fk_port_proj_cat FOREIGN KEY (category_id) REFERENCES portfolio_categories(id)
);

-- ----------------------------------------------------------------------------
-- 8. Why Choose KREOVA (WhyChooseUsSection)
-- ----------------------------------------------------------------------------
CREATE TABLE advantages (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  lang VARCHAR(5) NOT NULL,
  icon VARCHAR(60) NOT NULL DEFAULT 'Sparkles',
  title VARCHAR(140) NOT NULL,
  description TEXT NOT NULL,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  CONSTRAINT fk_advantages_lang FOREIGN KEY (lang) REFERENCES languages(code)
);

-- ----------------------------------------------------------------------------
-- 9. Working Process Steps (ProcessSection)
-- ----------------------------------------------------------------------------
CREATE TABLE process_steps (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  lang VARCHAR(5) NOT NULL,
  step_number VARCHAR(10) NOT NULL,       -- '01', '02', ...
  title VARCHAR(120) NOT NULL,
  description TEXT NOT NULL,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  CONSTRAINT fk_process_lang FOREIGN KEY (lang) REFERENCES languages(code)
);

-- ----------------------------------------------------------------------------
-- 10. Testimonials (TestimonialsSection)
-- ----------------------------------------------------------------------------
CREATE TABLE testimonials (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  lang VARCHAR(5) NOT NULL,
  client_name VARCHAR(120) NOT NULL,
  position VARCHAR(120) NOT NULL,
  company VARCHAR(140) NOT NULL,
  quote TEXT NOT NULL,
  avatar_url VARCHAR(255) NULL,
  initials VARCHAR(10) NULL,
  is_demo BOOLEAN NOT NULL DEFAULT TRUE,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_testimonials_lang FOREIGN KEY (lang) REFERENCES languages(code)
);
