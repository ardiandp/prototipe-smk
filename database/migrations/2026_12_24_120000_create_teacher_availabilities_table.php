<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Run the migrations. */
    public function up(): void
    {
        Schema::create('teacher_availabilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained()->restrictOnDelete();
            $table->integer('day_of_week')->comment('1=Senin, 2=Selasa, 3=Rabu, 4=Kamis, 5=Jumat, 6=Sabtu, 7=Minggu');
            $table->foreignId('period_slot_id')->constrained('period_slots')->restrictOnDelete();
            $table->boolean('is_available')->default(true);
            $table->string('reason')->nullable();
            $table->timestamps();

            $table->unique(['teacher_id', 'day_of_week', 'period_slot_id'], 'teacher_availability_unique');
            $table->index(['day_of_week', 'period_slot_id', 'is_available'], 'teacher_availability_slot_index');
            $table->index('period_slot_id');
        });
    }

    /** Reverse the migrations. */
    public function down(): void
    {
        Schema::dropIfExists('teacher_availabilities');
    }
};
