<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Run the migrations. */
    public function up(): void
    {
        Schema::create('student_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_occurrence_id')->constrained()->restrictOnDelete();
            $table->foreignId('student_id')->constrained()->restrictOnDelete();
            $table->string('status')->default('present');
            $table->text('notes')->nullable();
            $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('corrected_at')->nullable();
            $table->timestamps();

            $table->unique(
                ['schedule_occurrence_id', 'student_id'],
                'student_attendances_occurrence_student_unique'
            );
            $table->index(
                ['schedule_occurrence_id', 'status'],
                'student_attendances_occurrence_status_index'
            );
            $table->index(
                ['student_id', 'status'],
                'student_attendances_student_status_index'
            );
            $table->index('submitted_at');
        });
    }

    /** Reverse the migrations. */
    public function down(): void
    {
        Schema::dropIfExists('student_attendances');
    }
};
