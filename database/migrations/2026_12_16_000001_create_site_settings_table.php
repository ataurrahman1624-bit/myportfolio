<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();

            // SEO & Brand
            $table->string('site_title');
            $table->text('meta_description');
            $table->string('brand_name');
            $table->string('logo_path')->nullable();

            // Hero section
            $table->string('hero_eyebrow');
            $table->string('hero_greeting');
            $table->string('hero_first_name');
            $table->string('hero_last_name');
            $table->string('hero_rotator_prefix');
            $table->json('hero_rotator_words');
            $table->text('hero_description');
            $table->string('hero_cta_text');
            $table->string('hero_image_path')->nullable();
            $table->json('hero_chips');

            // Section headings
            $table->string('projects_eyebrow');
            $table->string('projects_title');
            $table->text('projects_description');
            $table->string('expertise_eyebrow');
            $table->string('expertise_title');
            $table->string('testimonials_eyebrow');
            $table->string('testimonials_title');

            // About section
            $table->string('about_eyebrow');
            $table->string('about_heading_first');
            $table->string('about_heading_accent');
            $table->string('about_image_path')->nullable();
            $table->string('about_headline_primary');
            $table->string('about_headline_muted');
            $table->json('about_chips');
            $table->text('about_bio');
            $table->string('about_cta_text');

            // Contact & Footer
            $table->string('contact_eyebrow');
            $table->string('contact_heading_first');
            $table->string('contact_heading_accent');
            $table->string('contact_email');
            $table->string('resume_path')->nullable();
            $table->string('footer_copyright_name');
            $table->string('footer_note');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
