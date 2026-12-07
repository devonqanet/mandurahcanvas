<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_pages', function (Blueprint $table) {
            $table->id();

            // Banner
            $table->string('banner_image')->nullable();
            $table->string('banner_title')->default('About Us');
            $table->text('banner_description')->nullable();

            // Contact
            $table->string('phone')->nullable();
            $table->string('phone_display')->nullable();
            $table->string('quote_url')->nullable();
            $table->string('quote_button_text')->nullable();

            // Welcome
            $table->string('welcome_image')->nullable();
            $table->string('established_year')->nullable();
            $table->string('welcome_subtitle')->nullable();
            $table->string('welcome_heading')->nullable();
            $table->json('welcome_paragraphs')->nullable();

            // Custom Work
            $table->string('custom_image')->nullable();
            $table->string('custom_small_image')->nullable();
            $table->string('custom_subtitle')->nullable();
            $table->string('custom_heading')->nullable();
            $table->text('custom_description')->nullable();
            $table->json('custom_bullet_points')->nullable();
            $table->string('custom_link_text')->nullable();
            $table->string('custom_link_url')->nullable();

            // Why Choose Us
            $table->string('why_subtitle')->nullable();
            $table->string('why_heading')->nullable();
            $table->text('why_description')->nullable();

            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();

            $table->boolean('is_published')->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_pages');
    }
};