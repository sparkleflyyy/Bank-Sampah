<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PesananMarketplace extends Model
{
    protected $table = 'pesanan_marketplace';

    protected $fillable = [
        'cabang_id',
        'user_id',
        'produk_marketplace_id',
        'jumlah_kg',
        'total_harga',
        'bukti_pembayaran',
        'catatan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_kg' => 'decimal:2',
            'total_harga' => 'decimal:2',
        ];
    }

    public function cabang(): BelongsTo
    {
        return $this->belongsTo(Cabang::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function produkMarketplace(): BelongsTo
    {
        return $this->belongsTo(ProdukMarketplace::class, 'produk_marketplace_id');
    }
}
