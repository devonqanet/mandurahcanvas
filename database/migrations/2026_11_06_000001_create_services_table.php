<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('slug')->unique();

            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();

            $table->string('banner_image')->nullable();
            $table->string('banner_subtitle')->nullable();

            $table->string('heading')->nullable();
            $table->longText('description')->nullable();

            $table->boolean('show_gallery')->default(true);
            $table->boolean('show_faq')->default(true);
            $table->boolean('show_before_after')->default(true);
            $table->boolean('show_related')->default(true);

            $table->boolean('status')->default(true);
            $table->integer('sort_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};