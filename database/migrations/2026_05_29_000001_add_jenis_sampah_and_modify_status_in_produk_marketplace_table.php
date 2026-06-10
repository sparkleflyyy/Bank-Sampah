<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('produk_marketplace', function (Blueprint $table) {
            $table->enum('jenis_sampah', ['plastik', 'kertas', 'logam', 'kaca'])
                  ->after('cabang_id');
        });

        // Modify status enum to include 'ditutup'
        DB::statement("ALTER TABLE produk_marketplace MODIFY COLUMN status ENUM('tersedia', 'habis', 'ditutup') DEFAULT 'tersedia'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert status enum
        DB::statement("ALTER TABLE produk_marketplace MODIFY COLUMN status ENUM('tersedia', 'habis') DEFAULT 'tersedia'");

        Schema::table('produk_marketplace', function (Blueprint $table) {
            $table->dropColumn('jenis_sampah');
        });
    }
};
