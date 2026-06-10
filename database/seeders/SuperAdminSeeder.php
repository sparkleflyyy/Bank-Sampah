<?php

namespace Database\Seeders;

use App\Models\Cabang;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Seed super admin account dan data cabang dummy.
     */
    public function run(): void
    {
        // ── Super Admin Account ──
        User::updateOrCreate(
            ['email' => 'riyannurizqy11@gmail.com'],
            [
                'name'     => 'admin',
                'phone'    => '081223234354',
                'address'  => 'Depok BojonSari',
                'password' => Hash::make('password'),
                'role'     => 'super_admin',
                'status'   => 'aktif',
            ]
        );

        // ── Data Cabang Dummy ──
        $cabangData = [
            [
                'nama_cabang' => 'Bandung Central',
                'kota'        => 'Bandung',
                'alamat'      => 'Jl. Merdeka No. 12, Sumur Bandung, Kota Bandung',
                'latitude'    => -6.9175000,
                'longitude'   => 107.6191000,
                'status'      => 'aktif',
            ],
            [
                'nama_cabang' => 'Jakarta Kemang',
                'kota'        => 'Jakarta',
                'alamat'      => 'Jl. Kemang Raya No. 45, Mampang Prapatan, Jakarta Selatan',
                'latitude'    => -6.2600000,
                'longitude'   => 106.8130000,
                'status'      => 'aktif',
            ],
            [
                'nama_cabang' => 'Surabaya Timur',
                'kota'        => 'Surabaya',
                'alamat'      => 'Kawasan Industri Rungkut, Surabaya',
                'latitude'    => -7.3200000,
                'longitude'   => 112.7700000,
                'status'      => 'aktif',
            ],
        ];

        foreach ($cabangData as $data) {
            $cabang = Cabang::updateOrCreate(
                ['nama_cabang' => $data['nama_cabang']],
                $data
            );

            // Buat admin cabang untuk setiap cabang
            $adminName = 'Admin ' . $data['nama_cabang'];
            $adminEmail = strtolower(str_replace(' ', '.', $data['nama_cabang'])) . '@banksampah.id';

            User::updateOrCreate(
                ['email' => $adminEmail],
                [
                    'name'      => $adminName,
                    'phone'     => '08' . rand(1000000000, 9999999999),
                    'address'   => $data['alamat'],
                    'password'  => Hash::make('password'),
                    'role'      => 'admin_cabang',
                    'cabang_id' => $cabang->id,
                    'status'    => 'aktif',
                ]
            );
        }
    }
}
