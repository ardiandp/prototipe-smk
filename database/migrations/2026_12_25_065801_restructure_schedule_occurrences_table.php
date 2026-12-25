<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Replace the legacy candidate table with actual schedule occurrence sessions. */
    public function up(): void
    {
        Schema::dropIfExists('schedule_occurrences');

        Schema::create('schedule_occurrences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained()->restrictOnDelete();
            $table->date('session_date');
            $table->time('start_at');
            $table->time('end_at');
            $table->foreignId('teacher_id')->constrained('teachers')->restrictOnDelete();
            $table->foreignId('class_id')->constrained('classes')->restrictOnDelete();
            $table->foreignId('subject_id')->constrained()->restrictOnDelete();
            $table->foreignId('classroom_id')->constrained()->restrictOnDelete();
            $table->string('status')->default('scheduled');
            $table->text('cancellation_reason')->nullable();
            $table->timestamps();

            $table->unique(['schedule_id', 'session_date'], 'schedule_occurrence_schedule_date_unique');
            $table->index('session_date', 'schedule_occurrence_date_index');
            $table->index(['teacher_id', 'session_date'], 'schedule_occurrence_teacher_date_index');
            $table->index(['class_id', 'session_date'], 'schedule_occurrence_class_date_index');
            $table->index(['status', 'session_date'], 'schedule_occurrence_status_date_index');
        });
    }

    /** Restore the legacy candidate table structure. */
    public function down(): void
    {
        Schema::dropIfExists('schedule_occurrences');

        Schema::create('schedule_occurrences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained('classes')->onDelete('cascade');
            $table->foreignId('teacher_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('classroom_id')->constrained()->onDelete('cascade');
            $table->foreignId('period_slot_id')->constrained()->onDelete('cascade');
            $table->string('day_of_week');
            $table->integer('hour_start');
            $table->integer('hour_end');
            $table->integer('student_capacity');
            $table->string('status')->default('draft');
            $table->timestamps();

            $table->index(['class_id', 'day_of_week', 'hour_start']);
            $table->index(['teacher_id', 'day_of_week', 'hour_start']);
            $table->index(['classroom_id', 'day_of_week', 'hour_start']);
        });
    }
};
