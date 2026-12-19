<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('material_ledger', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained('materials')->onDelete('cascade');
            $table->foreignId('work_order_id')->constrained()->onDelete('set null')->nullable();
            $table->foreignId('teacher_id')->constrained('users')->onDelete('set null')->nullable();
            $table->enum('type', ['issue', 'return', 'adjustment'])->default('issue');
            $table->integer('quantity');
            $table->integer('balance_after')->default(0);
            $table->text('reason')->nullable();
            $table->timestamps();

            $table->index(['material_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_ledger');
    }
};