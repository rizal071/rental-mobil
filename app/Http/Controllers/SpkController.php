<?php

namespace App\Http\Controllers;

use App\Models\Spk;
use App\Models\Penyewa;
use App\Models\Mobil;
use App\Models\Servis;
use App\Services\TarifSpk;
use Illuminate\Http\Request;

class SpkController extends Controller
{
    public function index()
    {
        $spks = Spk::with(['penyewa', 'mobil'])->latest()->paginate(10);
        $allSpks = Spk::aktif()->with(['penyewa', 'mobil', 'pembayarans'])->get();
        $allServis = Servis::all();
        $penyewas = Penyewa::orderBy('nama', 'asc')->get();
        $mobils = Mobil::orderBy('merk_tipe', 'asc')->get();

        return view('dashboard.spk.index', compact('spks', 'allSpks', 'allServis', 'penyewas', 'mobils'));
    }

    public function store(Request $request)
    {
        $validated = $this->validasi($request);
        $supir = $request->boolean('dengan_supir');
        $hit   = TarifSpk::hitung($validated['tgl_mulai'], $validated['tgl_selesai'], $validated['wilayah'], $supir);
        $validated['total_biaya']  = $hit['total'];
        $validated['biaya_supir']  = $hit['biaya_supir'];
        $validated['dengan_supir'] = $supir;

        if ($error = $this->cekBentrok($validated)) {
            return back()->withErrors(['mobil_id' => $error])->withInput();
        }

        Spk::create($validated);

        $mobil = Mobil::find($validated['mobil_id']);
        if ($mobil) {
            $mobil->update(['status' => 'Disewa']);
        }

        return redirect()->route('spk.index')->with('success', 'Perjanjian SPK baru berhasil dibuat!');
    }

    public function update(Request $request, $id)
    {
        $spk = Spk::findOrFail($id);

        $validated = $this->validasi($request, $id);
        $supir = $request->boolean('dengan_supir');
        $hit   = TarifSpk::hitung($validated['tgl_mulai'], $validated['tgl_selesai'], $validated['wilayah'], $supir);
        $validated['total_biaya']  = $hit['total'];
        $validated['biaya_supir']  = $hit['biaya_supir'];
        $validated['dengan_supir'] = $supir;

        if ($error = $this->cekBentrok($validated, $spk->id)) {
            return back()->withErrors(['mobil_id' => $error])->withInput();
        }

        // Jika unit mobil diganti
        if ($spk->mobil_id != $validated['mobil_id']) {
            if ($spk->mobil) {
                $spk->mobil->update(['status' => 'Tersedia']);
            }

            $mobilBaru = Mobil::find($validated['mobil_id']);
            if ($mobilBaru) {
                $mobilBaru->update(['status' => 'Disewa']);
            }
        }

        $spk->update($validated);
        $spk->syncStatusPembayaran();
        return redirect()->route('spk.index')->with('success', 'Data SPK berhasil diperbarui!');
    }

    public function cetak($id)
    {
        $spk = Spk::with(['penyewa', 'mobil'])->findOrFail($id);

        return view('dashboard.spk.cetak', compact('spk'));
    }

    public function destroy($id)
    {
        $spk = Spk::findOrFail($id);

        if ($spk->mobil) {
            $spk->mobil->update(['status' => 'Tersedia']);
        }

        $spk->delete();

        return redirect()->route('spk.index')->with('success', 'Data SPK berhasil dihapus!');
    }

    // ---------- Helper ----------

    private function validasi(Request $request, $ignoreId = null): array
    {
        $uniqueNomor = 'unique:spks,nomor_spk' . ($ignoreId ? ',' . $ignoreId . ',id' : '');

        return $request->validate([
            'nomor_spk'         => ['required', 'string', $uniqueNomor],
            'penyewa_id'        => 'required|exists:penyewas,id',
            'mobil_id'          => 'required|exists:mobils,id',
            'tgl_mulai'         => 'required|date',
            'tgl_selesai'       => 'required|date|after:tgl_mulai',
            'tujuan_kota'       => 'required|string|max:100',
            'wilayah'           => 'required|in:Jabodetabek,Luar Jabodetabek',
            'status_pembayaran' => 'required|in:DP 50%,Lunas,Belum Bayar',
        ], [
            'tgl_selesai.after' => 'Tanggal selesai harus setelah tanggal mulai.',
            'nomor_spk.unique'  => 'Nomor SPK sudah dipakai.',
        ]);
    }

    private function hitungTotal(array $data): int
    {
        return TarifSpk::hitung($data['tgl_mulai'], $data['tgl_selesai'], $data['wilayah'])['total'];
    }

    /**
     * Cek bentrok dengan servis atau SPK lain.
     * Return pesan error, atau null jika aman.
     */
    private function cekBentrok(array $data, $ignoreSpkId = null): ?string
    {
        return \App\Services\Ketersediaan::bentrok(
            $data['mobil_id'], $data['tgl_mulai'], $data['tgl_selesai'], $ignoreSpkId
        );
    }

    public function konfirmasi($id)
    {
        $spk = Spk::findOrFail($id);
        $spk->update(['status' => 'Terkonfirmasi', 'expired_at' => null]);

        return redirect()->route('spk.index')->with('success', 'SPK dikonfirmasi.');
    }
    
}