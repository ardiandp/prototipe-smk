<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Run the migrations. */
    public function up(): void
    {
        Schema::create('home_settings', function (Blueprint $table) {
            $table->id();
            $table->string('browser_title')->default('Portal SMK ISLAM');
            $table->string('brand_name')->default('SMK ISLAM');
            $table->string('hero_title')->nullable();
            $table->text('hero_description')->nullable();
            $table->string('hero_primary_label')->nullable();
            $table->string('hero_primary_url')->nullable();
            $table->string('hero_secondary_label')->nullable();
            $table->string('hero_secondary_url')->nullable();
            $table->string('hero_image_url')->nullable();
            $table->string('hero_image_caption')->nullable();
            $table->string('quick_access_heading')->nullable();
            $table->string('programs_heading')->nullable();
            $table->string('news_heading')->nullable();
            $table->string('copyright_text')->nullable();
            $table->timestamps();
        });
    }

    /** Reverse the migrations. */
    public function down(): void
    {
        Schema::dropIfExists('home_settings');
    }
};
