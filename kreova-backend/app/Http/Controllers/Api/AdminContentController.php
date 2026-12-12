<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminContentController extends Controller
{
    public function storeService(Request $request): JsonResponse
    {
        $data = $request->validate([
            'lang' => 'required|in:id,en',
            'slug' => 'required|string|max:120',
            'icon' => 'required|string|max:60',
            'title' => 'required|string|max:150',
            'description' => 'required|string',
            'link' => 'required|string|max:255',
            'features' => 'array',
        ]);

        $id = DB::table('services')->insertGetId([
            'lang' => $data['lang'],
            'slug' => $data['slug'],
            'icon' => $data['icon'],
            'title' => $data['title'],
            'description' => $data['description'],
            'link' => $data['link'],
            'sort_order' => (int) DB::table('services')->where('lang', $data['lang'])->max('sort_order') + 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach ($data['features'] ?? [] as $idx => $label) {
            DB::table('service_features')->insert([
                'service_id' => $id,
                'label' => $label,
                'sort_order' => $idx + 1,
            ]);
        }

        return response()->json(['id' => $id, 'message' => 'Service created'], 201);
    }

    public function updateService(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'title' => 'sometimes|string|max:150',
            'icon' => 'sometimes|string|max:60',
            'description' => 'sometimes|string',
            'features' => 'sometimes|array',
        ]);

        DB::table('services')->where('id', $id)->update([
            'title' => $data['title'] ?? DB::raw('title'),
            'icon' => $data['icon'] ?? DB::raw('icon'),
            'description' => $data['description'] ?? DB::raw('description'),
            'updated_at' => now(),
        ]);

        if (isset($data['features'])) {
            DB::table('service_features')->where('service_id', $id)->delete();
            foreach ($data['features'] as $idx => $label) {
                DB::table('service_features')->insert([
                    'service_id' => $id,
                    'label' => $label,
                    'sort_order' => $idx + 1,
                ]);
            }
        }

        return response()->json(['message' => 'Service updated']);
    }

    public function destroyService(int $id): JsonResponse
    {
        DB::table('services')->where('id', $id)->delete();
        return response()->json(['message' => 'Service deleted']);
    }

    public function storePortfolio(Request $request): JsonResponse
    {
        $data = $request->validate([
            'lang' => 'required|in:id,en',
            'categorySlug' => 'required|string',
            'slug' => 'required|string|max:140',
            'title' => 'required|string|max:180',
            'clientOrIndustry' => 'nullable|string|max:160',
            'description' => 'required|string',
            'thumbnail' => 'required|string|max:255',
            'tags' => 'array',
            'isSample' => 'boolean',
        ]);

        $cat = DB::table('portfolio_categories')
            ->where('lang', $data['lang'])
            ->where('slug', $data['categorySlug'])
            ->first();

        $id = DB::table('portfolio_projects')->insertGetId([
            'lang' => $data['lang'],
            'category_id' => $cat?->id ?? 1,
            'slug' => $data['slug'],
            'title' => $data['title'],
            'client_or_industry' => $data['clientOrIndustry'] ?? null,
            'description' => $data['description'],
            'thumbnail_url' => $data['thumbnail'],
            'tags' => json_encode($data['tags'] ?? []),
            'is_sample' => $data['isSample'] ?? true,
            'sample_label' => $data['lang'] === 'id' ? 'Proyek Contoh' : 'Sample Project',
            'is_featured' => true,
            'sort_order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['id' => $id, 'message' => 'Portfolio project created'], 201);
    }

    public function destroyPortfolio(int $id): JsonResponse
    {
        DB::table('portfolio_projects')->where('id', $id)->delete();
        return response()->json(['message' => 'Portfolio project deleted']);
    }

    public function updateSiteSettings(Request $request): JsonResponse
    {
        $data = $request->validate([
            'lang' => 'required|in:id,en',
            'brandName' => 'required|string|max:100',
            'positioning' => 'required|string|max:180',
            'tagline' => 'required|string|max:180',
            'description' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string|max:40',
            'location' => 'nullable|string|max:180',
            'copyright' => 'required|string|max:255',
        ]);

        DB::table('site_settings')->where('lang', $data['lang'])->update([
            'brand_name' => $data['brandName'],
            'positioning' => $data['positioning'],
            'tagline' => $data['tagline'],
            'description' => $data['description'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'location' => $data['location'] ?? null,
            'copyright_text' => $data['copyright'],
            'updated_at' => now(),
        ]);

        return response()->json(['message' => 'Site settings updated']);
    }
}
