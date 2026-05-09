<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminDashboardController extends Controller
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

    public function transaksiPenjualan()
    {
        return view('admin.transaksi-penjualan.transaksi-penjualan');
    }

    public function listing()
    {
        return view('admin.listing.listing');
    }

    public function laporan()
    {
        return view('admin.laporan.laporan_cabang');
    }
}
