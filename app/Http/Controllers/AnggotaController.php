<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; 
use Illuminate\Support\Facades\Log;
use Throwable;

class AnggotaController extends Controller
{
    /**
     * Menampilkan daftar semua user dengan role 'anggota'.
     */
    public function index()
    {
        $anggota = User::where('role', 'anggota')->get();
        return view('User.list-anggota', compact('anggota'));
    }

    /**
     * Menampilkan form tambah anggota.
     */
    public function create()
    {
        return view('User.tambah-anggota');
    }

    /**
     * Menyimpan data anggota baru.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'id_user'   => 'required|digits:16|unique:users,id_user',
            'username'  => 'required|string|max:50|unique:users,username',
            'password'  => 'required|string|min:8|confirmed',
            'nama'      => 'required|string|max:100',
            'alamat'    => 'required|string',
            'no_hp'     => 'required|numeric',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $path = null;
        if($request->hasFile('foto')){
            $path = $request->file('foto')->store('foto_profil', 'public');
        }

        try {
            User::create([
                'id_user'        => $validatedData['id_user'],
                'username'       => $validatedData['username'],
                'password'       => $validatedData['password'],
                'role'           => 'anggota',
                'nama'           => $validatedData['nama'],
                'alamat'         => $validatedData['alamat'],
                'no_hp'          => $validatedData['no_hp'],
                'tanggal_gabung' => now(),
                'foto'           => $path
            ]);

            return redirect()->route('daftar-anggota')->with('success', 'Anggota baru berhasil ditambahkan!');

        } catch (Throwable $e) {
            Log::error('Gagal membuat anggota baru: ' . $e->getMessage());
            return redirect()->back()
                         ->withInput()
                         ->with('error', 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.');
        }
    }

    /**
     * NEW: Menampilkan detail anggota.
     */
    public function show(string $id)
    {
        $item = User::with('riwayatSimpanan')->findOrFail($id);

        return view('User.detail-anggota', compact('item'));
    }

    public function search($id_user)
    {
        $anggota = User::where('id_user', $id_user)->first();
        if ($anggota) {
            return response()->json($anggota);
        }
        return response()->json(['message' => 'Data tidak ditemukan'], 404);
    }
}