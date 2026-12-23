<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Run the migrations. */
    public function up(): void
    {
        Schema::create('curriculum_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curriculum_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->restrictOnDelete();
            $table->foreignId('competency_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('education_level_id')->constrained()->restrictOnDelete();
            $table->integer('weekly_hours');
            $table->timestamps();

            $table->unique(
                ['curriculum_id', 'subject_id', 'competency_id', 'education_level_id'],
                'curriculum_subjects_unique_mapping'
            );
            $table->index(['curriculum_id', 'education_level_id']);
        });
    }

    /** Reverse the migrations. */
    public function down(): void
    {
        Schema::dropIfExists('curriculum_subjects');
    }
};
