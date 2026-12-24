<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Run the migrations. */
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_version_id')->constrained()->restrictOnDelete();
            $table->foreignId('teacher_assignment_id')->constrained()->restrictOnDelete();
            $table->foreignId('class_id')->constrained('classes')->restrictOnDelete();
            $table->foreignId('teacher_id')->constrained('teachers')->restrictOnDelete();
            $table->foreignId('subject_id')->constrained()->restrictOnDelete();
            $table->foreignId('classroom_id')->constrained()->restrictOnDelete();
            $table->integer('day_of_week');
            $table->foreignId('start_period_slot_id')->constrained('period_slots')->restrictOnDelete();
            $table->foreignId('end_period_slot_id')->constrained('period_slots')->restrictOnDelete();
            $table->string('status')->default('draft');
            $table->timestamps();

            $table->index(['schedule_version_id', 'day_of_week'], 'schedule_version_day_index');
            $table->index(['class_id', 'day_of_week'], 'schedule_class_day_index');
            $table->index(['teacher_id', 'day_of_week'], 'schedule_teacher_day_index');
            $table->index(['classroom_id', 'day_of_week'], 'schedule_room_day_index');
            $table->index('teacher_assignment_id');
            $table->index('subject_id');
            $table->index('start_period_slot_id');
            $table->index('end_period_slot_id');
        });
    }

    /** Reverse the migrations. */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
