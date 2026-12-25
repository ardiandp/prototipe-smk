<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Run the migrations. */
    public function up(): void
    {
        Schema::create('home_news', function (Blueprint $table) {
            $table->id();
            $table->string('badge_label')->nullable();
            $table->string('badge_color')->default('green');
            $table->string('icon')->nullable();
            $table->string('title');
            $table->string('url')->nullable();
            $table->date('published_date')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /** Reverse the migrations. */
    public function down(): void
    {
        Schema::dropIfExists('home_news');
    }
};
