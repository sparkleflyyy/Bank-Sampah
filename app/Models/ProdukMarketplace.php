<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProdukMarketplace extends Model
{
    protected $table = 'produk_marketplace';

    protected $fillable = [
        'cabang_id',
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
        ];
    }

    public function cabang(): BelongsTo
    {
        return $this->belongsTo(Cabang::class);
    }
}
