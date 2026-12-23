<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Run the migrations. */
    public function up(): void
    {
        Schema::create('teacher_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained()->restrictOnDelete();
            $table->foreignId('subject_id')->constrained()->restrictOnDelete();
            $table->foreignId('class_id')->constrained('classes')->restrictOnDelete();
            $table->foreignId('academic_year_id')->constrained()->restrictOnDelete();
            $table->foreignId('semester_id')->constrained()->restrictOnDelete();
            $table->integer('allocated_hours');
            $table->string('status')->default('active');
            $table->timestamps();

            $table->index(['teacher_id', 'academic_year_id', 'semester_id', 'status'], 'teacher_assignments_teacher_period_status_index');
            $table->index(['class_id', 'academic_year_id', 'semester_id'], 'teacher_assignments_class_period_index');
            $table->index('subject_id');
            $table->index('semester_id');
            $table->index(['academic_year_id', 'status']);
            $table->index('status');
        });
    }

    /** Reverse the migrations. */
    public function down(): void
    {
        Schema::dropIfExists('teacher_assignments');
    }
};
