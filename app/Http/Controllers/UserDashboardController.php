<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('user.dashboard');
    }

    public function setoran()
    {
        return view('user.setoran.setoran');
    }

    public function pembelian()
    {
        return view('user.pembelian.pembelian');
    }

    public function marketplace()
    {
        return view('user.marketplace.marketplace');
    }

    public function marketplaceDetail($id)
    {
        return view('user.marketplace.detail');
    }

    public function profil()
    {
        return view('user.profil.profil');
    }
}
