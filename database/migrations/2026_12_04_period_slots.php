<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Run the migrations. */
    public function up(): void
    {
        Schema::create('period_slots', function (Blueprint $table) {
            $table->id();
            $table->integer('period_number')->unique();
            $table->string('name');
            $table->time('start_time');
            $table->time('end_time');
            $table->enum('slot_type', ['lesson', 'break', 'ceremony', 'other']);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /** Reverse the migrations. */
    public function down(): void
    {
        Schema::dropIfExists('period_slots');
    }
};