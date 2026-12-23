<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Run the migrations. */
    public function up(): void
    {
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competency_id')->constrained('competencies')->restrictOnDelete();
            $table->foreignId('education_level_id')->constrained('education_levels')->restrictOnDelete();
            $table->string('name');
            $table->integer('capacity')->default(30);
            $table->boolean('status')->default(true);
            $table->timestamps();

            $table->unique(['name', 'competency_id', 'education_level_id']);
            $table->index(['status', 'name']);
        });
    }

    /** Reverse the migrations. */
    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
