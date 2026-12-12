<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicContentController extends Controller
{
    private function resolveLang(Request $request): string
    {
        $lang = $request->query('lang', $request->header('Accept-Language', 'id'));
        return str_starts_with(strtolower((string) $lang), 'en') ? 'en' : 'id';
    }

    public function home(Request $request): JsonResponse
    {
        $lang = $this->resolveLang($request);
        $sections = DB::table('home_sections')
            ->where('lang', $lang)
            ->get()
            ->keyBy('section_key');

        $payload = function (string $key) use ($sections): array {
            $row = $sections->get($key);
            return $row && $row->extra_payload ? json_decode($row->extra_payload, true) : [];
        };

        $seo = $sections->get('seo');
        $seoExtra = $payload('seo');

        $hero = $sections->get('hero');
        $heroExtra = $payload('hero');

        $trusted = $sections->get('trusted_by');
        $trustedItems = DB::table('trusted_items')
            ->where('lang', $lang)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['code', 'name']);

        $about = $sections->get('about');
        $capabilities = DB::table('about_capabilities')
            ->where('lang', $lang)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['title', 'description']);

        $servicesHeader = $sections->get('services_header');
        $servicesExtra = $payload('services_header');

        $portfolioHeader = $sections->get('portfolio_header');
        $portfolioExtra = $payload('portfolio_header');

        $advHeader = $sections->get('advantages_header');
        $advantages = DB::table('advantages')
            ->where('lang', $lang)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['icon', 'title', 'description']);

        $procHeader = $sections->get('process_header');
        $steps = DB::table('process_steps')
            ->where('lang', $lang)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['step_number as step', 'title', 'description']);

        $testHeader = $sections->get('testimonials_header');
        $testExtra = $payload('testimonials_header');
        $testimonials = DB::table('testimonials')
            ->where('lang', $lang)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($t) => [
                'name' => $t->client_name,
                'position' => $t->position,
                'company' => $t->company,
                'quote' => $t->quote,
                'avatar' => $t->avatar_url,
                'initials' => $t->initials,
                'isDemo' => (bool) $t->is_demo,
            ]);

        $cta = $sections->get('cta');
        $placeholder = $sections->get('placeholder');

        return response()->json([
            'seo' => [
                'title' => $seo?->title,
                'description' => $seo?->description,
                'ogTitle' => $seoExtra['ogTitle'] ?? null,
                'ogDescription' => $seoExtra['ogDescription'] ?? null,
            ],
            'hero' => [
                'eyebrow' => $hero?->eyebrow,
                'title' => $hero?->title,
                'description' => $hero?->description,
                'primaryCta' => ['label' => $hero?->primary_cta_label, 'link' => $hero?->primary_cta_link],
                'secondaryCta' => ['label' => $hero?->secondary_cta_label, 'link' => $hero?->secondary_cta_link],
                'image' => $hero?->image_url,
                'imageAlt' => $hero?->image_alt,
                'highlights' => $heroExtra['highlights'] ?? [],
            ],
            'trustedBy' => [
                'isEnabled' => (bool) ($trusted?->is_enabled ?? true),
                'eyebrow' => $trusted?->eyebrow,
                'note' => $trusted?->description,
                'items' => $trustedItems,
            ],
            'about' => [
                'eyebrow' => $about?->eyebrow,
                'title' => $about?->title,
                'description' => $about?->description,
                'secondaryDescription' => $about?->secondary_description,
                'image' => $about?->image_url,
                'imageAlt' => $about?->image_alt,
                'cta' => ['label' => $about?->primary_cta_label, 'link' => $about?->primary_cta_link],
                'capabilities' => $capabilities,
            ],
            'servicesSection' => [
                'eyebrow' => $servicesHeader?->eyebrow,
                'title' => $servicesHeader?->title,
                'description' => $servicesHeader?->description,
                'exploreLabel' => $servicesExtra['exploreLabel'] ?? ($lang === 'id' ? 'Jelajahi Layanan' : 'Explore Service'),
                'allServicesLabel' => $servicesHeader?->primary_cta_label,
                'allServicesLink' => $servicesHeader?->primary_cta_link,
            ],
            'portfolioSection' => [
                'eyebrow' => $portfolioHeader?->eyebrow,
                'title' => $portfolioHeader?->title,
                'description' => $portfolioHeader?->description,
                'allFilterLabel' => $portfolioExtra['allFilterLabel'] ?? ($lang === 'id' ? 'Semua' : 'All'),
                'viewProjectLabel' => $portfolioExtra['viewProjectLabel'] ?? ($lang === 'id' ? 'Lihat Proyek' : 'View Project'),
                'viewAllLabel' => $portfolioHeader?->primary_cta_label,
                'viewAllLink' => $portfolioHeader?->primary_cta_link,
                'emptyMessage' => $portfolioExtra['emptyMessage'] ?? '',
            ],
            'advantages' => [
                'eyebrow' => $advHeader?->eyebrow,
                'title' => $advHeader?->title,
                'description' => $advHeader?->description,
                'items' => $advantages,
            ],
            'process' => [
                'eyebrow' => $procHeader?->eyebrow,
                'title' => $procHeader?->title,
                'description' => $procHeader?->description,
                'steps' => $steps,
            ],
            'testimonials' => [
                'isEnabled' => (bool) ($testHeader?->is_enabled ?? true),
                'eyebrow' => $testHeader?->eyebrow,
                'title' => $testHeader?->title,
                'description' => $testHeader?->description,
                'demoBadge' => $testExtra['demoBadge'] ?? 'Demo',
                'items' => $testimonials,
            ],
            'cta' => [
                'eyebrow' => $cta?->eyebrow,
                'title' => $cta?->title,
                'description' => $cta?->description,
                'primaryCta' => ['label' => $cta?->primary_cta_label, 'link' => $cta?->primary_cta_link],
                'secondaryCta' => ['label' => $cta?->secondary_cta_label, 'link' => $cta?->secondary_cta_link],
            ],
            'placeholder' => [
                'eyebrow' => $placeholder?->eyebrow,
                'description' => $placeholder?->description,
                'backHomeLabel' => $placeholder?->primary_cta_label,
            ],
        ]);
    }

    public function navigation(Request $request): JsonResponse
    {
        $lang = $this->resolveLang($request);
        $rows = DB::table('navigation_items')
            ->where('lang', $lang)
            ->where('location', 'header')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $tree = $this->buildNavTree($rows, null);

        return response()->json([
            'brand' => 'KREOVA',
            'cta' => [
                'label' => $lang === 'id' ? 'Mari Diskusi' : "Let's Talk",
                'link' => '/contact',
            ],
            'menuAriaLabel' => $lang === 'id' ? 'Navigasi utama' : 'Main navigation',
            'openMenuLabel' => $lang === 'id' ? 'Buka menu' : 'Open menu',
            'closeMenuLabel' => $lang === 'id' ? 'Tutup menu' : 'Close menu',
            'items' => $tree,
        ]);
    }

    private function buildNavTree($rows, ?int $parentId): array
    {
        $branch = [];
        foreach ($rows as $row) {
            if ($row->parent_id === $parentId) {
                $item = [
                    'label' => $row->label,
                    'link' => $row->link,
                ];
                $children = $this->buildNavTree($rows, $row->id);
                if (!empty($children)) {
                    $item['children'] = $children;
                }
                $branch[] = $item;
            }
        }
        return $branch;
    }

    public function services(Request $request): JsonResponse
    {
        $lang = $this->resolveLang($request);
        $services = DB::table('services')
            ->where('lang', $lang)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $featuresByService = DB::table('service_features')
            ->whereIn('service_id', $services->pluck('id'))
            ->orderBy('sort_order')
            ->get()
            ->groupBy('service_id');

        $result = $services->map(fn ($s) => [
            'id' => $s->id,
            'slug' => $s->slug,
            'icon' => $s->icon,
            'title' => $s->title,
            'description' => $s->description,
            'features' => ($featuresByService->get($s->id) ?? collect())->pluck('label')->values(),
            'link' => $s->link,
        ]);

        return response()->json($result);
    }

    public function portfolio(Request $request): JsonResponse
    {
        $lang = $this->resolveLang($request);
        $categories = DB::table('portfolio_categories')
            ->where('lang', $lang)
            ->orderBy('sort_order')
            ->get(['id', 'slug', 'label']);

        $catById = $categories->keyBy('id');

        $projects = DB::table('portfolio_projects')
            ->where('lang', $lang)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function ($p) use ($catById) {
                $cat = $catById->get($p->category_id);
                return [
                    'id' => $p->id,
                    'slug' => $p->slug,
                    'title' => $p->title,
                    'category' => $cat?->label ?? '',
                    'categorySlug' => $cat?->slug ?? '',
                    'clientOrIndustry' => $p->client_or_industry,
                    'description' => $p->description,
                    'thumbnail' => $p->thumbnail_url,
                    'isSample' => (bool) $p->is_sample,
                    'sampleLabel' => $p->sample_label,
                    'tags' => $p->tags ? json_decode($p->tags, true) : [],
                ];
            });

        return response()->json([
            'categories' => $categories->map(fn ($c) => ['slug' => $c->slug, 'label' => $c->label])->values(),
            'items' => $projects,
        ]);
    }

    public function siteSettings(Request $request): JsonResponse
    {
        $lang = $this->resolveLang($request);
        $s = DB::table('site_settings')->where('lang', $lang)->first();

        $quickLinks = DB::table('navigation_items')
            ->where('lang', $lang)
            ->where('location', 'footer_quick')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['label', 'link']);

        $servicesLinks = DB::table('navigation_items')
            ->where('lang', $lang)
            ->where('location', 'footer_services')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['label', 'link']);

        return response()->json([
            'brandName' => $s?->brand_name ?? 'KREOVA',
            'positioning' => $s?->positioning,
            'tagline' => $s?->tagline,
            'description' => $s?->description,
            'quickLinksTitle' => $s?->quick_links_title,
            'quickLinks' => $quickLinks,
            'servicesTitle' => $s?->services_title,
            'servicesLinks' => $servicesLinks,
            'contactTitle' => $s?->contact_title,
            'contact' => [
                'email' => $s?->email,
                'phone' => $s?->phone,
                'whatsappUrl' => $s?->whatsapp_url,
                'location' => $s?->location,
            ],
            'socialLinks' => $s?->social_links ? json_decode($s->social_links, true) : [],
            'copyright' => $s?->copyright_text,
        ]);
    }
}
