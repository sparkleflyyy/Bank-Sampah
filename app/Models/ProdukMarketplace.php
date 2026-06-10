<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProdukMarketplace extends Model
{
    protected $table = 'produk_marketplace';

    protected $fillable = [
        'cabang_id',
        'jenis_sampah',
        'nama_produk',
        'deskripsi',
        'harga',
        'stok_tersedia',
        'gambar',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'stok_tersedia' => 'decimal:2',
            'gambar' => 'array',
        ];
    }

    public function cabang(): BelongsTo
    {
        return $this->belongsTo(Cabang::class);
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(PesananMarketplace::class, 'produk_marketplace_id');
    }
}
