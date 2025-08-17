<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SHUController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $anggota = [
        [
            'id' => 1,
            'nama' => 'Bintang Akmal Kurniawan',
            'alamat' => 'Jl. Anggota',
            'no_hp' => '081234567890',
            'status' => 'Penjual',
            'tahun' => '2023',
            'total_simpanan' => '1000000',
            'total_belanja' => '500000',
            'SHU_jasa_modal' => '50000',
            'SHU_jasa_usaha' => '50000',
            'total_SHU_diterima' => '100000',
        ],
        [
            'id' => 2,
            'nama' => 'Jin Korin',
            'alamat' => 'Jl. Anggota',
            'no_hp' => '081234567891',
            'status' => 'Pembeli',
            'tahun' => '2023',
            'total_simpanan' => '1000000',
            'total_belanja' => '500000',
            'SHU_jasa_modal' => '50000',
            'SHU_jasa_usaha' => '50000',
            'total_SHU_diterima' => '100000',
        ],
    ];

    return View('SHU.list-shu', compact('anggota'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
