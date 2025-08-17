<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardAnggotaController extends Controller
{
    public function index(){
        return view('layoutanggota.produkAnggota.produk-anggota');
    }
}


