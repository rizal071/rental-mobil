<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Penyewa;
use App\Models\Spk;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Hitung Jumlah Mobil Berdasarkan Status
        $totalMobil = Mobil::count();
        $sedangDisewa = Mobil::where('status', 'Disewa')->count();
        $tersediaGarasi = Mobil::where('status', 'Tersedia')->count();

        // 2. Hitung Persentase / Rasio Keterisian Armada
        $rasioKeterisian = $totalMobil > 0 ? round(($sedangDisewa / $totalMobil) * 100, 1) : 0;

        // 3. Ambil 5 Transaksi SPK Terbaru dari Database (Beserta Relasi Penyewa & Mobil)
        $spks = Spk::with(['penyewa', 'mobil'])->latest()->take(5)->get();

        return view('dashboard.index', compact(
            'totalMobil',
            'sedangDisewa',
            'tersediaGarasi',
            'rasioKeterisian',
            'spks'
        ));
    }

    public function globalSearch(Request $request)
    {
        $keyword = $request->query('q');

        if (!$keyword) {
            return response()->json([]);
        }

        // 1. Cari Penyewa
        $penyewas = Penyewa::where('nama', 'like', "%{$keyword}%")
            ->orWhere('nik', 'like', "%{$keyword}%")
            ->orWhere('no_hp', 'like', "%{$keyword}%")
            ->take(3)
            ->get()
            ->map(function ($p) {
                return [
                    'type' => 'Penyewa',
                    'title' => $p->nama,
                    'sub' => 'NIK: ' . $p->nik . ' | HP: ' . $p->no_hp,
                    'url' => route('penyewa.index') . '?search=' . urlencode($p->nama)
                ];
            });

        // 2. Cari Armada Mobil
        $mobils = Mobil::where('merk_tipe', 'like', "%{$keyword}%")
            ->orWhere('plat_nomor', 'like', "%{$keyword}%")
            ->take(3)
            ->get()
            ->map(function ($m) {
                return [
                    'type' => 'Mobil',
                    'title' => $m->merk_tipe,
                    'sub' => 'Plat: ' . $m->plat_nomor . ' | Status: ' . $m->status,
                    'url' => route('mobil.index') . '?search=' . urlencode($m->plat_nomor)
                ];
            });

       
        $spks = Spk::where('nomor_spk', 'like', "%{$keyword}%")
            ->take(3)
            ->get()
            ->map(function ($s) {
                return [
                    'type' => 'SPK',
                    'title' => $s->nomor_spk,
                    'sub' => 'Total: Rp ' . number_format($s->total_biaya, 0, ',', '.'),
                    'url' => route('spk.index')
                ];
            });

        
        $results = array_merge($penyewas->toArray(), $mobils->toArray(), $spks->toArray());

        return response()->json($results);
    }
}