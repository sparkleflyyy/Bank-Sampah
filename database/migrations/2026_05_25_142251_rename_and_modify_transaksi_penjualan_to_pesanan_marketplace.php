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
        // 1. Rename table if it exists
        if (Schema::hasTable('transaksi_penjualan')) {
            Schema::rename('transaksi_penjualan', 'pesanan_marketplace');
        }

        // 2. Modify columns
        Schema::table('pesanan_marketplace', function (Blueprint $table) {
            // Drop foreign key with its original constraint name
            $table->dropForeign('transaksi_penjualan_sampah_id_foreign');
            $table->dropColumn('sampah_id');

            // Drop column tanggal_penjualan
            $table->dropColumn('tanggal_penjualan');

            // Add new columns
            $table->foreignId('produk_marketplace_id')->after('cabang_id')->constrained('produk_marketplace')->cascadeOnDelete();
            $table->string('bukti_pembayaran')->nullable()->after('total_harga');
            $table->text('catatan')->nullable()->after('bukti_pembayaran');

            // Drop old status column
            $table->dropColumn('status');
        });

        // Re-add status column with new enum options
        Schema::table('pesanan_marketplace', function (Blueprint $table) {
            $table->enum('status', ['menunggu_pembayaran', 'dibayar', 'dikonfirmasi', 'selesai', 'ditolak'])
                  ->default('menunggu_pembayaran')
                  ->after('total_harga');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pesanan_marketplace', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('pesanan_marketplace', function (Blueprint $table) {
            $table->enum('status', ['pending', 'selesai'])->default('pending')->after('total_harga');
            
            $table->dropForeign(['produk_marketplace_id']);
            $table->dropColumn('produk_marketplace_id');
            $table->dropColumn('bukti_pembayaran');
            $table->dropColumn('catatan');

            $table->foreignId('sampah_id')->after('cabang_id')->constrained('sampah')->cascadeOnDelete();
            $table->date('tanggal_penjualan')->after('status');
        });

        if (Schema::hasTable('pesanan_marketplace')) {
            Schema::rename('pesanan_marketplace', 'transaksi_penjualan');
        }
    }
};
