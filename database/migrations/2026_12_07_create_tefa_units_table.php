<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tefa_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competency_id')->constrained('competencies')->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('code')->unique();
            $table->integer('capacity')->default(30);
            $table->enum('status', ['active', 'inactive', 'planned'])->default('planned');
            $table->timestamps();

            $table->unique(['name', 'competency_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tefa_units');
    }
};