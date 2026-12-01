<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Run the migrations. */
    public function up(): void
    {
        Schema::table('permission_role', function (Blueprint $table) {
            $table->foreignId('permission_id')->constrained()->onDelete('cascade');
            $table->foreignId('role_id')->constrained()->onDelete('cascade');
            $table->unique(['permission_id', 'role_id']);
        });
    }

    /** Reverse the migrations. */
    public function down(): void
    {
        Schema::table('permission_role', function (Blueprint $table) {
            $table->dropUnique(['permission_id', 'role_id']);
            $table->dropConstrainedForeignId('permission_id');
            $table->dropConstrainedForeignId('role_id');
        });
    }
};
