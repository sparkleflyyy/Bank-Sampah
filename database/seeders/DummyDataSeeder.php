<?php

namespace Database\Seeders;

use App\Models\Cabang;
use App\Models\User;
use App\Models\Sampah;
use App\Models\TransaksiSetoran;
use App\Models\ProdukMarketplace;
use App\Models\PesananMarketplace;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cabangs = Cabang::all();
        if ($cabangs->isEmpty()) {
            return;
        }

        $firstCabang = $cabangs->first();

        // 1. Buat Nasabah Utama
        $nasabahUtama = User::updateOrCreate(
            ['email' => 'nasabah@banksampah.id'],
            [
                'name'      => 'Budi Santoso',
                'phone'     => '081234567890',
                'address'   => 'Jl. Raya Bandung No. 123, Bandung',
                'password'  => Hash::make('password'),
                'role'      => 'nasabah',
                'cabang_id' => $firstCabang->id,
                'status'    => 'aktif',
                'saldo'     => 150000.00,
            ]
        );

        // Buat Nasabah Lainnya
        $nasabahs = [
            [
                'name'      => 'Ani Wijaya',
                'email'     => 'ani.wijaya@gmail.com',
                'phone'     => '082111222333',
                'address'   => 'Jl. Pahlawan No. 45, Bandung',
                'saldo'     => 75000.00,
            ],
            [
                'name'      => 'Citra Lestari',
                'email'     => 'citra.lestari@gmail.com',
                'phone'     => '083111222333',
                'address'   => 'Jl. Dago No. 80, Bandung',
                'saldo'     => 220000.00,
            ]
        ];

        foreach ($nasabahs as $n) {
            User::updateOrCreate(
                ['email' => $n['email']],
                [
                    'name'      => $n['name'],
                    'phone'     => $n['phone'],
                    'address'   => $n['address'],
                    'password'  => Hash::make('password'),
                    'role'      => 'nasabah',
                    'cabang_id' => $firstCabang->id,
                    'status'    => 'aktif',
                    'saldo'     => $n['saldo'],
                ]
            );
        }

        // 2. Buat Produk Marketplace untuk Setiap Cabang
        $produkTemplates = [
            [
                'nama_produk'  => 'Butiran Plastik PET Premium',
                'jenis_sampah' => 'plastik',
                'deskripsi'    => 'Butiran bijih plastik daur ulang jenis PET siap pakai untuk industri kreatif.',
                'harga'        => 12000.00,
            ],
            [
                'nama_produk'  => 'Kertas Koran Cacah Halus',
                'jenis_sampah' => 'kertas',
                'deskripsi'    => 'Koran bekas berkualitas yang dicacah halus untuk pembuatan bubur kertas atau kerajinan tangan.',
                'harga'        => 4500.00,
            ],
            [
                'nama_produk'  => 'Aluminium Scrap Bersih',
                'jenis_sampah' => 'logam',
                'deskripsi'    => 'Lempengan aluminium scrap bersih tanpa campuran logam berat lainnya.',
                'harga'        => 18000.00,
            ],
            [
                'nama_produk'  => 'Botol Kaca Cokelat Utuh',
                'jenis_sampah' => 'kaca',
                'deskripsi'    => 'Botol kaca utuh berwarna cokelat yang sudah dibersihkan dan siap digunakan kembali.',
                'harga'        => 2500.00,
            ]
        ];

        foreach ($cabangs as $cabang) {
            foreach ($produkTemplates as $p) {
                ProdukMarketplace::updateOrCreate(
                    [
                        'cabang_id'   => $cabang->id,
                        'nama_produk' => $p['nama_produk'] . ' - ' . $cabang->nama_cabang,
                    ],
                    [
                        'jenis_sampah'=> $p['jenis_sampah'],
                        'deskripsi'   => $p['deskripsi'],
                        'harga'       => $p['harga'],
                        'stok_tersedia'=> rand(20, 150),
                        'status'      => 'tersedia',
                        'gambar'      => null,
                    ]
                );
            }
        }

        // 3. Buat Transaksi Setoran Dummy untuk Budi Santoso
        $sampahs = Sampah::where('cabang_id', $firstCabang->id)->get();
        if ($sampahs->isNotEmpty()) {
            $setoranData = [
                [
                    'sampah'       => $sampahs->where('jenis_sampah', 'plastik')->first(),
                    'berat'        => 12.5,
                    'status'       => 'diverifikasi',
                    'date_offset'  => 3, // 3 hari yang lalu
                ],
                [
                    'sampah'       => $sampahs->where('jenis_sampah', 'kertas')->first(),
                    'berat'        => 8.0,
                    'status'       => 'diverifikasi',
                    'date_offset'  => 5, // 5 hari yang lalu
                ],
                [
                    'sampah'       => $sampahs->where('jenis_sampah', 'logam')->first(),
                    'berat'        => 4.0,
                    'status'       => 'pending',
                    'date_offset'  => 1, // kemarin
                ],
                [
                    'sampah'       => $sampahs->where('jenis_sampah', 'kaca')->first(),
                    'berat'        => 10.0,
                    'status'       => 'diverifikasi',
                    'date_offset'  => 12,
                ],
                [
                    'sampah'       => $sampahs->where('jenis_sampah', 'plastik')->first(),
                    'berat'        => 6.5,
                    'status'       => 'ditolak',
                    'date_offset'  => 15,
                ]
            ];

            foreach ($setoranData as $s) {
                if ($s['sampah']) {
                    TransaksiSetoran::create([
                        'user_id'         => $nasabahUtama->id,
                        'sampah_id'       => $s['sampah']->id,
                        'cabang_id'       => $firstCabang->id,
                        'berat'           => $s['berat'],
                        'total_nilai'     => $s['berat'] * $s['sampah']->harga_per_kg,
                        'status'          => $s['status'],
                        'tanggal_setoran' => Carbon::now()->subDays($s['date_offset'])->toDateString(),
                    ]);
                }
            }
        }

        // 4. Buat Pesanan Marketplace Dummy untuk Budi Santoso
        $produkMarketplace = ProdukMarketplace::where('cabang_id', $firstCabang->id)->get();
        if ($produkMarketplace->isNotEmpty()) {
            $pesananData = [
                [
                    'produk'      => $produkMarketplace->first(),
                    'jumlah_kg'   => 15,
                    'status'      => 'selesai',
                    'catatan'     => 'Kirim ke alamat rumah, gunakan kardus tebal.',
                ],
                [
                    'produk'      => $produkMarketplace->skip(1)->first(),
                    'jumlah_kg'   => 5,
                    'status'      => 'dikonfirmasi',
                    'catatan'     => 'Mohon segera diproses.',
                ],
                [
                    'produk'      => $produkMarketplace->skip(2)->first(),
                    'jumlah_kg'   => 10,
                    'status'      => 'menunggu_pembayaran',
                    'catatan'     => 'Belanja rutin mingguan.',
                ],
            ];

            foreach ($pesananData as $p) {
                if ($p['produk']) {
                    PesananMarketplace::create([
                        'cabang_id'             => $firstCabang->id,
                        'produk_marketplace_id' => $p['produk']->id,
                        'user_id'               => $nasabahUtama->id,
                        'jumlah_kg'             => $p['jumlah_kg'],
                        'total_harga'           => $p['jumlah_kg'] * $p['produk']->harga,
                        'status'                => $p['status'],
                        'bukti_pembayaran'      => $p['status'] != 'menunggu_pembayaran' ? 'bukti_dummy.png' : null,
                        'catatan'               => $p['catatan'],
                    ]);
                }
            }
        }
    }
}
