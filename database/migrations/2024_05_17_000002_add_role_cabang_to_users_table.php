<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['super_admin', 'admin_cabang', 'nasabah'])->default('nasabah')->after('password');
            $table->foreignId('cabang_id')->nullable()->constrained('cabang')->nullOnDelete()->after('role');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif')->after('cabang_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['cabang_id']);
            $table->dropColumn(['role', 'cabang_id', 'status']);
        });
    }
};
