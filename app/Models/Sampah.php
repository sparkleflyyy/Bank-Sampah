<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sampah extends Model
{
    protected $table = 'sampah';

    protected $fillable = [
        'cabang_id',
        'nama_sampah',
        'jenis_sampah',
        'harga_per_kg',
        'stok',
    ];

    protected function casts(): array
    {
        return [
            'harga_per_kg' => 'decimal:2',
            'stok' => 'decimal:2',
        ];
    }

    public function cabang(): BelongsTo
    {
        return $this->belongsTo(Cabang::class);
    }

    public function transaksiSetoran(): HasMany
    {
        return $this->hasMany(TransaksiSetoran::class);
    }

    public function transaksiPenjualan(): HasMany
    {
        return $this->hasMany(TransaksiPenjualan::class);
    }
}
