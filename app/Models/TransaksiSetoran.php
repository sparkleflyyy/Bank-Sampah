<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiSetoran extends Model
{
    protected $table = 'transaksi_setoran';

    protected $fillable = [
        'user_id',
        'sampah_id',
        'cabang_id',
        'berat',
        'total_nilai',
        'status',
        'tanggal_setoran',
    ];

    protected function casts(): array
    {
        return [
            'berat' => 'decimal:2',
            'total_nilai' => 'decimal:2',
            'tanggal_setoran' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sampah(): BelongsTo
    {
        return $this->belongsTo(Sampah::class);
    }

    public function cabang(): BelongsTo
    {
        return $this->belongsTo(Cabang::class);
    }
}
