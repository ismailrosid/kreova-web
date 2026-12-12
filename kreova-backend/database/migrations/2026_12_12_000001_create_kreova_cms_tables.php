<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('languages', function (Blueprint $table) {
            $table->string('code', 5)->primary();
            $table->string('name', 50);
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
        });

        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('lang', 5)->unique();
            $table->string('brand_name', 100)->default('KREOVA');
            $table->string('positioning', 180);
            $table->string('tagline', 180);
            $table->text('description');
            $table->string('quick_links_title', 80)->default('Quick Links');
            $table->string('services_title', 80)->default('Services');
            $table->string('contact_title', 80)->default('Contact Us');
            $table->string('email', 160);
            $table->string('phone', 40);
            $table->string('whatsapp_url', 255)->nullable();
            $table->string('location', 180)->nullable();
            $table->json('social_links')->nullable();
            $table->string('copyright_text', 255);
            $table->timestamps();

            $table->foreign('lang')->references('code')->on('languages');
        });

        Schema::create('navigation_items', function (Blueprint $table) {
            $table->id();
            $table->string('lang', 5);
            $table->string('location', 30)->default('header'); // header | footer_quick | footer_services
            $table->foreignId('parent_id')->nullable()->constrained('navigation_items')->cascadeOnDelete();
            $table->string('label', 120);
            $table->string('link', 255);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['lang', 'location', 'sort_order']);
            $table->foreign('lang')->references('code')->on('languages');
        });

        Schema::create('home_sections', function (Blueprint $table) {
            $table->id();
            $table->string('lang', 5);
            $table->string('section_key', 40);
            $table->string('eyebrow', 160)->nullable();
            $table->string('title', 255)->nullable();
            $table->text('description')->nullable();
            $table->text('secondary_description')->nullable();
            $table->string('image_url', 255)->nullable();
            $table->string('image_alt', 255)->nullable();
            $table->string('primary_cta_label', 100)->nullable();
            $table->string('primary_cta_link', 255)->nullable();
            $table->string('secondary_cta_label', 100)->nullable();
            $table->string('secondary_cta_link', 255)->nullable();
            $table->json('extra_payload')->nullable();
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();

            $table->unique(['lang', 'section_key']);
            $table->foreign('lang')->references('code')->on('languages');
        });

        Schema::create('trusted_items', function (Blueprint $table) {
            $table->id();
            $table->string('lang', 5);
            $table->string('code', 20)->nullable();
            $table->string('name', 120);
            $table->string('logo_url', 255)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->foreign('lang')->references('code')->on('languages');
        });

        Schema::create('about_capabilities', function (Blueprint $table) {
            $table->id();
            $table->string('lang', 5);
            $table->string('title', 140);
            $table->text('description');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->foreign('lang')->references('code')->on('languages');
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('lang', 5);
            $table->string('slug', 120);
            $table->string('icon', 60)->default('Globe');
            $table->string('title', 150);
            $table->text('description');
            $table->string('link', 255);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['lang', 'slug']);
            $table->foreign('lang')->references('code')->on('languages');
        });

        Schema::create('service_features', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->string('label', 150);
            $table->string('link', 255)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
        });

        Schema::create('portfolio_categories', function (Blueprint $table) {
            $table->id();
            $table->string('lang', 5);
            $table->string('slug', 80);
            $table->string('label', 100);
            $table->unsignedInteger('sort_order')->default(0);

            $table->unique(['lang', 'slug']);
            $table->foreign('lang')->references('code')->on('languages');
        });

        Schema::create('portfolio_projects', function (Blueprint $table) {
            $table->id();
            $table->string('lang', 5);
            $table->foreignId('category_id')->constrained('portfolio_categories');
            $table->string('slug', 140);
            $table->string('title', 180);
            $table->string('client_or_industry', 160)->nullable();
            $table->text('description');
            $table->string('thumbnail_url', 255);
            $table->json('tags')->nullable();
            $table->boolean('is_sample')->default(true);
            $table->string('sample_label', 80)->nullable();
            $table->boolean('is_featured')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['lang', 'slug']);
            $table->foreign('lang')->references('code')->on('languages');
        });

        Schema::create('advantages', function (Blueprint $table) {
            $table->id();
            $table->string('lang', 5);
            $table->string('icon', 60)->default('Sparkles');
            $table->string('title', 140);
            $table->text('description');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->foreign('lang')->references('code')->on('languages');
        });

        Schema::create('process_steps', function (Blueprint $table) {
            $table->id();
            $table->string('lang', 5);
            $table->string('step_number', 10);
            $table->string('title', 120);
            $table->text('description');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->foreign('lang')->references('code')->on('languages');
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('lang', 5);
            $table->string('client_name', 120);
            $table->string('position', 120);
            $table->string('company', 140);
            $table->text('quote');
            $table->string('avatar_url', 255)->nullable();
            $table->string('initials', 10)->nullable();
            $table->boolean('is_demo')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('lang')->references('code')->on('languages');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('process_steps');
        Schema::dropIfExists('advantages');
        Schema::dropIfExists('portfolio_projects');
        Schema::dropIfExists('portfolio_categories');
        Schema::dropIfExists('service_features');
        Schema::dropIfExists('services');
        Schema::dropIfExists('about_capabilities');
        Schema::dropIfExists('trusted_items');
        Schema::dropIfExists('home_sections');
        Schema::dropIfExists('navigation_items');
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('languages');
    }
};
