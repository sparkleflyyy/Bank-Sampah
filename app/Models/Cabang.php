<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cabang extends Model
{
    protected $table = 'cabang';

    protected $fillable = [
        'nama_cabang',
        'kota',
        'alamat',
        'latitude',
        'longitude',
        'status',
        'nama_bank',
        'nomor_rekening',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    // ── Relationships ──

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function adminCabang()
    {
        return $this->users()->where('role', 'admin_cabang')->first();
    }

    public function nasabah(): HasMany
    {
        return $this->users()->where('role', 'nasabah');
    }

    public function sampah(): HasMany
    {
        return $this->hasMany(Sampah::class);
    }

    public function transaksiSetoran(): HasMany
    {
        return $this->hasMany(TransaksiSetoran::class);
    }

    public function pesananMarketplace(): HasMany
    {
        return $this->hasMany(PesananMarketplace::class);
    }

    public function produkMarketplace(): HasMany
    {
        return $this->hasMany(ProdukMarketplace::class);
    }

    public function logAktivitas(): HasMany
    {
        return $this->hasMany(LogAktivitas::class);
    }

    // ── Helpers ──

    public function isAktif(): bool
    {
        return $this->status === 'aktif';
    }
}
