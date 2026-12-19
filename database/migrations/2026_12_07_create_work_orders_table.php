<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('work_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('tefa_unit_id')->constrained('tefa_units')->onDelete('cascade');
            $table->foreignId('customer_id')->constrained('users')->onDelete('set null')->nullable();
            $table->string('order_number')->unique();
            $table->text('description')->nullable();
            $table->integer('quantity')->default(1);
            $table->decimal('produced_quantity', 15, 2)->default(0);
            $table->enum('status', ['draft', 'pending', 'approved', 'in_production', 'completed', 'cancelled'])->default('draft');
            $table->timestamps();

            $table->index(['product_id', 'status']);
            $table->index('order_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_orders');
    }
};