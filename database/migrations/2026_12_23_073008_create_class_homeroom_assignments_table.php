<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Run the migrations. */
    public function up(): void
    {
        Schema::create('class_homeroom_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained()->restrictOnDelete();
            $table->foreignId('class_id')->constrained('classes')->restrictOnDelete();
            $table->foreignId('academic_year_id')->constrained()->restrictOnDelete();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();

            $table->index(
                ['class_id', 'academic_year_id', 'status'],
                'class_homeroom_assignments_class_year_status_index'
            );
            $table->index(
                ['teacher_id', 'academic_year_id', 'status'],
                'class_homeroom_assignments_teacher_year_status_index'
            );
            $table->index('academic_year_id');
            $table->index('status');
        });
    }

    /** Reverse the migrations. */
    public function down(): void
    {
        Schema::dropIfExists('class_homeroom_assignments');
    }
};
