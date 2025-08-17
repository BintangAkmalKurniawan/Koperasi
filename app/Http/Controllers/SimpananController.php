<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Simpanan;
use App\Models\RiwayatSimpanan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SimpananController extends Controller
{
    private const SIMPANAN_POKOK_TARGET = 100000;
    private const SIMPANAN_WAJIB_PER_BULAN = 30000;

    public function index()
    {
        // Ambil semua data ringkasan simpanan beserta data user-nya (eager loading)
        $simpananData = Simpanan::with('user')->whereHas('user', function ($query) {
            $query->where('role', 'anggota');
        })->get();

        $dataTabel = $simpananData->map(function ($item) {
            // Cek Status Simpanan Pokok
            $item->status_pokok = ($item->total_pokok >= self::SIMPANAN_POKOK_TARGET) ? 'Lunas' : 'Belum Lunas';

            // Cek Status Simpanan Wajib untuk bulan ini
            $bulanIni = Carbon::now()->startOfMonth();
            $wajibTerbayarSampai = $item->wajib_terbayar_sampai ? Carbon::parse($item->wajib_terbayar_sampai)->startOfMonth() : null;

            if (!$wajibTerbayarSampai || $wajibTerbayarSampai->lt($bulanIni)) {
                $item->status_wajib = 'Belum Bayar';
            } else {
                $item->status_wajib = 'Lunas';
            }

            // Status Keseluruhan
            $item->status_umum = ($item->status_pokok === 'Lunas' && $item->status_wajib === 'Lunas') ? 'Lunas' : 'Belum Lunas';
            
            return $item;
        });

        return view('simpanan.index', [
            'simpananData' => $dataTabel,
            'targetPokok' => self::SIMPANAN_POKOK_TARGET,
            'wajibPerBulan' => self::SIMPANAN_WAJIB_PER_BULAN
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_user' => 'required|string|exists:users,id_user',
            'jenis_simpanan' => 'required|in:pokok,wajib,sukarela',
            'jumlah' => 'required|numeric|min:1',
        ]);

        DB::beginTransaction();
        try {
            $simpanan = Simpanan::where('id_user', $request->id_user)->firstOrFail();
            $no_transaksi = 'TRN-' . time() . '-' . substr($request->id_user, -4);
            
            RiwayatSimpanan::create([
                'no_transaksi' => $no_transaksi,
                'id_user' => $request->id_user,
                'jenis_simpanan' => $request->jenis_simpanan,
                'jumlah' => $request->jumlah,
                'tanggal_transaksi' => Carbon::now(),
                'keterangan' => 'Pembayaran ' . ucfirst($request->jenis_simpanan),
            ]);

            if ($request->jenis_simpanan == 'pokok') {
                $simpanan->total_pokok += $request->jumlah;
            } elseif ($request->jenis_simpanan == 'wajib') {
                $simpanan->total_wajib += $request->jumlah;
                $tanggalTerbayar = $simpanan->wajib_terbayar_sampai ? Carbon::parse($simpanan->wajib_terbayar_sampai) : Carbon::now()->subMonth();
                $simpanan->wajib_terbayar_sampai = $tanggalTerbayar->addMonth()->endOfMonth()->toDateString();

            } elseif ($request->jenis_simpanan == 'sukarela') {
                $simpanan->total_sukarela += $request->jumlah;
            }

            $simpanan->save();

            DB::commit();
            return back()->with('success', 'Pembayaran berhasil disimpan.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error saat menyimpan pembayaran: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menyimpan pembayaran.');
        }
    }
}