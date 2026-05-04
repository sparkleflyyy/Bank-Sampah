<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('superadmin.dashboard');
    }

    public function analisis()
    {
        return view('superadmin.analisis.analisis');
    }

    public function cabang()
    {
        return view('superadmin.cabang.cabang');
    }

    public function akun()
    {
        return view('superadmin.akun.akun');
    }

    public function laporan()
    {
        return view('superadmin.laporan.laporan');
    }
}
