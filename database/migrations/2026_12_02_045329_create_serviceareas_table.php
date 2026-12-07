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
        Schema::create('serviceareas', function (Blueprint $table) {
            $table->id();
            
            $table->string('title');
            $table->string('slug')->unique();

            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();

            $table->string('banner_image')->nullable();
            $table->string('banner_subtitle')->nullable();

            $table->string('heading')->nullable();
            $table->longText('description')->nullable();

            $table->string('area_image')->nullable();

            $table->boolean('status')->default(true);
            $table->integer('sort_order')->default(0);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('serviceareas');
    }
};
