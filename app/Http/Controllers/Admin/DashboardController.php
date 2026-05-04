<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    public function transaksiSetoran()
    {
        return view('admin.transaksi-setoran.transaksi-setoran');
    }

    public function createSetoran()
    {
        return view('admin.transaksi-setoran.create');
    }

    public function stok()
    {
        return view('admin.stok.manajemen_stok');
    }

    public function jenisSampah()
    {
        return view('admin.jenis-sampah.jenis-sampah');
    }

    public function listing()
    {
        return view('admin.listing.listing');
    }

    public function transaksiPenjualan()
    {
        return view('admin.transaksi-penjualan.transaksi-penjualan');
    }

    public function laporan()
    {
        return view('admin.laporan.laporan_cabang');
    }
}
