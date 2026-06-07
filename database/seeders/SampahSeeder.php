<?php

namespace Database\Seeders;

use App\Models\Cabang;
use App\Models\Sampah;
use Illuminate\Database\Seeder;

class SampahSeeder extends Seeder
{
    /**
     * Seed data jenis sampah untuk setiap cabang yang ada.
     */
    public function run(): void
    {
        $jenisSampah = [
            [
                'nama_sampah'  => 'Botol Plastik PET',
                'jenis_sampah' => 'plastik',
                'harga_per_kg' => 3500,
            ],
            [
                'nama_sampah'  => 'Plastik HDPE',
                'jenis_sampah' => 'plastik',
                'harga_per_kg' => 2000,
            ],
            [
                'nama_sampah'  => 'Kertas HVS',
                'jenis_sampah' => 'kertas',
                'harga_per_kg' => 1500,
            ],
            [
                'nama_sampah'  => 'Kardus Bekas',
                'jenis_sampah' => 'kertas',
                'harga_per_kg' => 2000,
            ],
            [
                'nama_sampah'  => 'Logam/Besi',
                'jenis_sampah' => 'logam',
                'harga_per_kg' => 8000,
            ],
            [
                'nama_sampah'  => 'Aluminium',
                'jenis_sampah' => 'logam',
                'harga_per_kg' => 12000,
            ],
            [
                'nama_sampah'  => 'Kaca/Botol Kaca',
                'jenis_sampah' => 'kaca',
                'harga_per_kg' => 1000,
            ],
        ];

        // Buat data sampah untuk setiap cabang yang ada
        $cabangList = Cabang::all();

        foreach ($cabangList as $cabang) {
            foreach ($jenisSampah as $sampah) {
                Sampah::updateOrCreate(
                    [
                        'cabang_id'    => $cabang->id,
                        'nama_sampah'  => $sampah['nama_sampah'],
                    ],
                    [
                        'jenis_sampah' => $sampah['jenis_sampah'],
                        'harga_per_kg' => $sampah['harga_per_kg'],
                        'stok'         => rand(50, 200),
                    ]
                );
            }
        }
    }
}
