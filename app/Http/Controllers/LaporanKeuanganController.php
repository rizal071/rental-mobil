<?php

namespace App\Http\Controllers;

use App\Exports\LaporanKeuanganExport;
use App\Models\Mobil;
use App\Models\Pembayaran;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LaporanKeuanganController extends Controller
{
    // SESUAIKAN: isi dengan nilai status "lunas" yang benar-benar ada di DB
    private const STATUS_LUNAS = ['paid', 'lunas', 'settlement', 'success'];

    private function query(Request $r)
    {
        $mode = $r->input('mode', 'bulanan');

        $q = Pembayaran::with(['spk.mobil', 'spk.penyewa'])
            ->whereIn('status', self::STATUS_LUNAS)
            ->whereNotNull('dibayar_pada')
            ->whereHas('spk', function ($s) use ($r) {
                if ($r->filled('mobil_id')) {
                    $s->where('mobil_id', $r->mobil_id);
                }
                if ($r->sopir === 'dengan') {
                    $s->where('dengan_supir', true);
                } elseif ($r->sopir === 'tanpa') {
                    $s->where('dengan_supir', false);
                }
            });

        if ($mode === 'harian') {
            $q->whereDate('dibayar_pada', $r->input('tanggal', today()->toDateString()));
        } else {
            $bulan = Carbon::parse($r->input('bulan', now()->format('Y-m')) . '-01');
            $q->whereBetween('dibayar_pada', [
                $bulan->copy()->startOfMonth(),
                $bulan->copy()->endOfMonth(),
            ]);
        }

        return $q->orderBy('dibayar_pada');
    }

    public function index(Request $request)
    {
        $rows = $this->query($request)->get();

        $total      = $rows->sum('jumlah');
        $totalSopir = $rows->filter(fn ($p) => $p->spk->dengan_supir)->sum('jumlah');
        $totalLepas = $total - $totalSopir;

        $perMobil = $rows->groupBy(fn ($p) => $p->spk->mobil->merk_tipe ?? '-')
            ->map(fn ($g) => ['jumlah_transaksi' => $g->count(), 'total' => $g->sum('jumlah')]);

        $mobils = Mobil::orderBy('merk_tipe')->get();

        return view('dashboard.laporan.index', compact(
            'rows', 'total', 'totalSopir', 'totalLepas', 'perMobil', 'mobils'
        ));
    }

    public function export(Request $request)
    {
        $rows = $this->query($request)->get();

        $periode = $request->mode === 'harian'
            ? ($request->tanggal ?? today()->toDateString())
            : ($request->bulan ?? now()->format('Y-m'));

        return Excel::download(new LaporanKeuanganExport($rows), "laporan-keuangan-{$periode}.xlsx");
    }
}