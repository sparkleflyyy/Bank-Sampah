<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Konversi data lama: string → JSON array
        $produkList = DB::table('produk_marketplace')->whereNotNull('gambar')->get();
        foreach ($produkList as $produk) {
            // Jika sudah JSON valid, skip
            $decoded = json_decode($produk->gambar);
            if (is_array($decoded)) continue;

            // Konversi string path menjadi JSON array
            DB::table('produk_marketplace')
                ->where('id', $produk->id)
                ->update(['gambar' => json_encode([$produk->gambar])]);
        }

        Schema::table('produk_marketplace', function (Blueprint $table) {
            $table->json('gambar')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Konversi kembali: ambil elemen pertama dari array JSON
        $produkList = DB::table('produk_marketplace')->whereNotNull('gambar')->get();
        foreach ($produkList as $produk) {
            $decoded = json_decode($produk->gambar, true);
            $firstImage = is_array($decoded) ? ($decoded[0] ?? null) : $produk->gambar;
            DB::table('produk_marketplace')
                ->where('id', $produk->id)
                ->update(['gambar' => $firstImage]);
        }

        Schema::table('produk_marketplace', function (Blueprint $table) {
            $table->string('gambar')->nullable()->change();
        });
    }
};
