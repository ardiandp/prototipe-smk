<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedule_occurrences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained('classes')->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained('users')->onDelete('set null')->nullable();
            $table->foreignId('classroom_id')->constrained()->onDelete('cascade');
            $table->foreignId('period_slot_id')->constrained()->onDelete('cascade');
            $table->string('day_of_week'); // 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'
            $table->integer('hour_start');
            $table->integer('hour_end');
            $table->integer('student_capacity');
            $table->enum('status', ['draft', 'feasible', 'published', 'cancelled'])->default('draft');
            $table->timestamps();

            $table->index(['class_id', 'day_of_week', 'hour_start']);
            $table->index(['teacher_id', 'day_of_week', 'hour_start']);
            $table->index(['classroom_id', 'day_of_week', 'hour_start']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedule_occurrences');
    }
};
