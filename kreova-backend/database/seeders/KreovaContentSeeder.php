<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KreovaContentSeeder extends Seeder
{
    public function run(): void
    {
        $dataRoot = base_path('../kreova-frontend/src/data');

        DB::table('languages')->upsert([
            ['code' => 'id', 'name' => 'Bahasa Indonesia', 'is_default' => true, 'is_active' => true],
            ['code' => 'en', 'name' => 'English', 'is_default' => false, 'is_active' => true],
        ], ['code'], ['name', 'is_default', 'is_active']);

        $navigationJson = json_decode(file_get_contents("$dataRoot/navigation.json"), true);
        $servicesJson = json_decode(file_get_contents("$dataRoot/services.json"), true);
        $portfolioJson = json_decode(file_get_contents("$dataRoot/portfolio.json"), true);
        $settingsJson = json_decode(file_get_contents("$dataRoot/site-settings.json"), true);

        foreach (['id', 'en'] as $lang) {
            $home = json_decode(file_get_contents("$dataRoot/home/{$lang}.json"), true);
            $settings = $settingsJson[$lang];

            // 1. Site Settings
            DB::table('site_settings')->updateOrInsert(
                ['lang' => $lang],
                [
                    'brand_name' => $settings['brandName'],
                    'positioning' => $settings['positioning'],
                    'tagline' => $settings['tagline'],
                    'description' => $settings['description'],
                    'quick_links_title' => $settings['quickLinksTitle'],
                    'services_title' => $settings['servicesTitle'],
                    'contact_title' => $settings['contactTitle'],
                    'email' => $settings['contact']['email'],
                    'phone' => $settings['contact']['phone'],
                    'whatsapp_url' => $settings['contact']['whatsappUrl'] ?? null,
                    'location' => $settings['contact']['location'] ?? null,
                    'social_links' => json_encode($settings['socialLinks'] ?? []),
                    'copyright_text' => $settings['copyright'],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );

            // Clear language-scoped tables before re-seeding cleanly
            DB::table('navigation_items')->where('lang', $lang)->delete();
            DB::table('home_sections')->where('lang', $lang)->delete();
            DB::table('trusted_items')->where('lang', $lang)->delete();
            DB::table('about_capabilities')->where('lang', $lang)->delete();
            DB::table('services')->where('lang', $lang)->delete();
            DB::table('portfolio_projects')->where('lang', $lang)->delete();
            DB::table('portfolio_categories')->where('lang', $lang)->delete();
            DB::table('advantages')->where('lang', $lang)->delete();
            DB::table('process_steps')->where('lang', $lang)->delete();
            DB::table('testimonials')->where('lang', $lang)->delete();

            // 2. Header Navigation (3 levels)
            $this->seedNavItems($lang, 'header', $navigationJson[$lang]['items'], null);
            $this->seedNavItems($lang, 'footer_quick', $settings['quickLinks'] ?? [], null);
            $this->seedNavItems($lang, 'footer_services', $settings['servicesLinks'] ?? [], null);

            // 3. Home Sections
            $sections = [
                [
                    'section_key' => 'seo',
                    'title' => $home['seo']['title'],
                    'description' => $home['seo']['description'],
                    'extra_payload' => json_encode([
                        'ogTitle' => $home['seo']['ogTitle'] ?? null,
                        'ogDescription' => $home['seo']['ogDescription'] ?? null,
                    ]),
                    'is_enabled' => true,
                ],
                [
                    'section_key' => 'hero',
                    'eyebrow' => $home['hero']['eyebrow'],
                    'title' => $home['hero']['title'],
                    'description' => $home['hero']['description'],
                    'image_url' => $home['hero']['image'],
                    'image_alt' => $home['hero']['imageAlt'],
                    'primary_cta_label' => $home['hero']['primaryCta']['label'],
                    'primary_cta_link' => $home['hero']['primaryCta']['link'],
                    'secondary_cta_label' => $home['hero']['secondaryCta']['label'],
                    'secondary_cta_link' => $home['hero']['secondaryCta']['link'],
                    'extra_payload' => json_encode(['highlights' => $home['hero']['highlights'] ?? []]),
                    'is_enabled' => true,
                ],
                [
                    'section_key' => 'trusted_by',
                    'eyebrow' => $home['trustedBy']['eyebrow'],
                    'description' => $home['trustedBy']['note'] ?? null,
                    'is_enabled' => (bool) ($home['trustedBy']['isEnabled'] ?? true),
                ],
                [
                    'section_key' => 'about',
                    'eyebrow' => $home['about']['eyebrow'],
                    'title' => $home['about']['title'],
                    'description' => $home['about']['description'],
                    'secondary_description' => $home['about']['secondaryDescription'] ?? null,
                    'image_url' => $home['about']['image'],
                    'image_alt' => $home['about']['imageAlt'],
                    'primary_cta_label' => $home['about']['cta']['label'],
                    'primary_cta_link' => $home['about']['cta']['link'],
                    'is_enabled' => true,
                ],
                [
                    'section_key' => 'services_header',
                    'eyebrow' => $home['servicesSection']['eyebrow'],
                    'title' => $home['servicesSection']['title'],
                    'description' => $home['servicesSection']['description'],
                    'primary_cta_label' => $home['servicesSection']['allServicesLabel'],
                    'primary_cta_link' => $home['servicesSection']['allServicesLink'],
                    'extra_payload' => json_encode(['exploreLabel' => $home['servicesSection']['exploreLabel']]),
                    'is_enabled' => true,
                ],
                [
                    'section_key' => 'portfolio_header',
                    'eyebrow' => $home['portfolioSection']['eyebrow'],
                    'title' => $home['portfolioSection']['title'],
                    'description' => $home['portfolioSection']['description'],
                    'primary_cta_label' => $home['portfolioSection']['viewAllLabel'],
                    'primary_cta_link' => $home['portfolioSection']['viewAllLink'],
                    'extra_payload' => json_encode([
                        'allFilterLabel' => $home['portfolioSection']['allFilterLabel'],
                        'viewProjectLabel' => $home['portfolioSection']['viewProjectLabel'],
                        'emptyMessage' => $home['portfolioSection']['emptyMessage'],
                    ]),
                    'is_enabled' => true,
                ],
                [
                    'section_key' => 'advantages_header',
                    'eyebrow' => $home['advantages']['eyebrow'],
                    'title' => $home['advantages']['title'],
                    'description' => $home['advantages']['description'],
                    'is_enabled' => true,
                ],
                [
                    'section_key' => 'process_header',
                    'eyebrow' => $home['process']['eyebrow'],
                    'title' => $home['process']['title'],
                    'description' => $home['process']['description'],
                    'is_enabled' => true,
                ],
                [
                    'section_key' => 'testimonials_header',
                    'eyebrow' => $home['testimonials']['eyebrow'],
                    'title' => $home['testimonials']['title'],
                    'description' => $home['testimonials']['description'],
                    'extra_payload' => json_encode(['demoBadge' => $home['testimonials']['demoBadge'] ?? 'Demo']),
                    'is_enabled' => (bool) ($home['testimonials']['isEnabled'] ?? true),
                ],
                [
                    'section_key' => 'cta',
                    'eyebrow' => $home['cta']['eyebrow'],
                    'title' => $home['cta']['title'],
                    'description' => $home['cta']['description'],
                    'primary_cta_label' => $home['cta']['primaryCta']['label'],
                    'primary_cta_link' => $home['cta']['primaryCta']['link'],
                    'secondary_cta_label' => $home['cta']['secondaryCta']['label'],
                    'secondary_cta_link' => $home['cta']['secondaryCta']['link'],
                    'is_enabled' => true,
                ],
                [
                    'section_key' => 'placeholder',
                    'eyebrow' => $home['placeholder']['eyebrow'],
                    'description' => $home['placeholder']['description'],
                    'primary_cta_label' => $home['placeholder']['backHomeLabel'],
                    'primary_cta_link' => '/',
                    'is_enabled' => true,
                ],
            ];

            foreach ($sections as $sec) {
                DB::table('home_sections')->insert(array_merge([
                    'lang' => $lang,
                    'eyebrow' => null,
                    'title' => null,
                    'description' => null,
                    'secondary_description' => null,
                    'image_url' => null,
                    'image_alt' => null,
                    'primary_cta_label' => null,
                    'primary_cta_link' => null,
                    'secondary_cta_label' => null,
                    'secondary_cta_link' => null,
                    'extra_payload' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ], $sec));
            }

            // 4. Trusted Items
            foreach ($home['trustedBy']['items'] ?? [] as $idx => $item) {
                DB::table('trusted_items')->insert([
                    'lang' => $lang,
                    'code' => $item['code'] ?? null,
                    'name' => $item['name'],
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ]);
            }

            // 5. About Capabilities
            foreach ($home['about']['capabilities'] ?? [] as $idx => $cap) {
                DB::table('about_capabilities')->insert([
                    'lang' => $lang,
                    'title' => $cap['title'],
                    'description' => $cap['description'],
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ]);
            }

            // 6. Services & Features
            foreach ($servicesJson[$lang] ?? [] as $idx => $srv) {
                $serviceId = DB::table('services')->insertGetId([
                    'lang' => $lang,
                    'slug' => $srv['slug'],
                    'icon' => $srv['icon'],
                    'title' => $srv['title'],
                    'description' => $srv['description'],
                    'link' => $srv['link'],
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($srv['features'] ?? [] as $fIdx => $featLabel) {
                    DB::table('service_features')->insert([
                        'service_id' => $serviceId,
                        'label' => $featLabel,
                        'sort_order' => $fIdx + 1,
                    ]);
                }
            }

            // 7. Portfolio Categories & Projects
            $catMap = [];
            foreach ($portfolioJson[$lang]['categories'] ?? [] as $idx => $cat) {
                $catId = DB::table('portfolio_categories')->insertGetId([
                    'lang' => $lang,
                    'slug' => $cat['slug'],
                    'label' => $cat['label'],
                    'sort_order' => $idx + 1,
                ]);
                $catMap[$cat['slug']] = $catId;
            }

            foreach ($portfolioJson[$lang]['items'] ?? [] as $idx => $proj) {
                DB::table('portfolio_projects')->insert([
                    'lang' => $lang,
                    'category_id' => $catMap[$proj['categorySlug']] ?? array_values($catMap)[0],
                    'slug' => $proj['slug'],
                    'title' => $proj['title'],
                    'client_or_industry' => $proj['clientOrIndustry'] ?? null,
                    'description' => $proj['description'],
                    'thumbnail_url' => $proj['thumbnail'],
                    'tags' => json_encode($proj['tags'] ?? []),
                    'is_sample' => (bool) ($proj['isSample'] ?? true),
                    'sample_label' => $proj['sampleLabel'] ?? null,
                    'is_featured' => true,
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // 8. Advantages
            foreach ($home['advantages']['items'] ?? [] as $idx => $adv) {
                DB::table('advantages')->insert([
                    'lang' => $lang,
                    'icon' => $adv['icon'],
                    'title' => $adv['title'],
                    'description' => $adv['description'],
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ]);
            }

            // 9. Process Steps
            foreach ($home['process']['steps'] ?? [] as $idx => $step) {
                DB::table('process_steps')->insert([
                    'lang' => $lang,
                    'step_number' => $step['step'],
                    'title' => $step['title'],
                    'description' => $step['description'],
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ]);
            }

            // 10. Testimonials
            foreach ($home['testimonials']['items'] ?? [] as $idx => $t) {
                DB::table('testimonials')->insert([
                    'lang' => $lang,
                    'client_name' => $t['name'],
                    'position' => $t['position'],
                    'company' => $t['company'],
                    'quote' => $t['quote'],
                    'initials' => $t['initials'] ?? null,
                    'is_demo' => (bool) ($t['isDemo'] ?? true),
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    private function seedNavItems(string $lang, string $location, array $items, ?int $parentId): void
    {
        foreach ($items as $idx => $item) {
            $id = DB::table('navigation_items')->insertGetId([
                'lang' => $lang,
                'location' => $location,
                'parent_id' => $parentId,
                'label' => $item['label'],
                'link' => $item['link'],
                'sort_order' => $idx + 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if (!empty($item['children'])) {
                $this->seedNavItems($lang, $location, $item['children'], $id);
            }
        }
    }
}
