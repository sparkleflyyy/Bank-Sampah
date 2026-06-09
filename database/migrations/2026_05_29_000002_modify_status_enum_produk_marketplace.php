<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Mengubah enum status produk_marketplace: hapus 'habis', tambah 'proses' dan 'terjual'.
     */
    public function up(): void
    {
        // Update existing 'habis' records to 'terjual'
        DB::table('produk_marketplace')->where('status', 'habis')->update(['status' => 'tersedia']);

        // Modify enum
        DB::statement("ALTER TABLE produk_marketplace MODIFY COLUMN status ENUM('tersedia', 'proses', 'terjual', 'ditutup') DEFAULT 'tersedia'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('produk_marketplace')->where('status', 'proses')->update(['status' => 'tersedia']);
        DB::table('produk_marketplace')->where('status', 'terjual')->update(['status' => 'habis']);

        DB::statement("ALTER TABLE produk_marketplace MODIFY COLUMN status ENUM('tersedia', 'habis', 'ditutup') DEFAULT 'tersedia'");
    }
};
