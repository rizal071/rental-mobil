<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Penyewa;
use App\Models\Berita;
use Illuminate\Http\Request;
use App\Models\Spk;
use App\Services\Ketersediaan;
use App\Services\MidtransService;
use App\Services\TarifSpk;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class LandingController extends Controller
{
    // 1. Halaman Beranda (Home)
    public function home()
    {
        $mobils = Mobil::where('status', 'Tersedia')->take(4)->get();
        $filter = false;
        return view('public.index', compact('mobils', 'filter'));
    }

    // 2. Halaman Katalog Armada Mobil
    public function mobil(Request $request)
    {
        $filter = $request->filled('tgl_mulai') && $request->filled('tgl_selesai');

        if ($filter) {
            $request->validate([
                'tgl_mulai'   => 'required|date|after:now',
                'tgl_selesai' => 'required|date|after:tgl_mulai',
            ], [
                'tgl_mulai.after'   => 'Tanggal mulai harus di masa depan.',
                'tgl_selesai.after' => 'Tanggal selesai harus setelah tanggal mulai.',
            ]);

            $mobils = Ketersediaan::mobilTersedia($request->tgl_mulai, $request->tgl_selesai);
        } else {
            $mobils = Mobil::latest()->paginate(9);
        }

        return view('public.mobil.index', compact('mobils', 'filter'));
    }

    // 3. Halaman Berita & Edukasi (Daftar Berita)
    public function berita()
    {
        $beritaUtama = Berita::where('kategori', 'Panduan Utama')->latest()->first();

        if (!$beritaUtama) {
            $beritaUtama = Berita::latest()->first();
        }

        $queryBerita = Berita::query();
        if ($beritaUtama) {
            $queryBerita->where('id', '!=', $beritaUtama->id);
        }
        $beritaLainnya = $queryBerita->latest()->paginate(6);

        return view('public.berita.index', compact('beritaUtama', 'beritaLainnya'));
    }

    // 4. Halaman Detail Baca Berita
    public function beritaShow($slug)
    {
        $berita = Berita::where('slug', $slug)->firstOrFail();
        $beritaTerkait = Berita::where('id', '!=', $berita->id)->latest()->take(3)->get();

        return view('public.berita.show', compact('berita', 'beritaTerkait'));
    }

    // 5. Halaman Kontak
    public function kontak()
    {
        return view('public.kontak.index');
    }

    // 6. Halaman Formulir Minat Rental (Link Publik)
    public function formMinat(Request $request)
    {
        // Wajib datang dari katalog: tanggal + mobil sudah dipilih
        $v = Validator::make($request->all(), [
            'mobil_id'    => 'required|exists:mobils,id',
            'tgl_mulai'   => 'required|date|after:now',
            'tgl_selesai' => 'required|date|after:tgl_mulai',
        ], [
            'mobil_id.required' => 'Pilih tanggal sewa dan mobil terlebih dahulu.',
            'tgl_mulai.after'   => 'Tanggal mulai harus di masa depan.',
            'tgl_selesai.after' => 'Tanggal selesai harus setelah tanggal mulai.',
        ]);

        if ($v->fails()) {
            return redirect()->route('katalog.mobil')->withErrors($v);
        }

        $mobil = Mobil::findOrFail($request->mobil_id);

        $err = $mobil->status === 'Perawatan'
            ? 'Mobil sedang dalam perawatan.'
            : Ketersediaan::bentrok($mobil->id, $request->tgl_mulai, $request->tgl_selesai);

        if ($err) {
            return redirect()->route('katalog.mobil', $request->only('tgl_mulai', 'tgl_selesai'))
                ->withErrors(['tgl_mulai' => $err . ' Silakan pilih mobil lain.']);
        }

        $totals = [];
        foreach (['Jabodetabek', 'Luar Jabodetabek'] as $w) {
            foreach ([0, 1] as $s) {
                $totals["$w|$s"] = TarifSpk::hitung($request->tgl_mulai, $request->tgl_selesai, $w, (bool) $s)['total'];
            }
        }

        return view('public.form-minat.index', compact('mobil', 'totals'));
    }

    // 7. Simpan Form Minat ke Database Penyewa & lanjut ke pembayaran
    public function simpanMinat(Request $request, MidtransService $midtrans)
    {
        $data = $request->validate([
            'nama'        => 'required|string|max:255',
            'nik'         => 'required|digits:16',
            'no_hp'       => 'required|string|max:20',
            'pekerjaan'   => 'nullable|string|max:100',
            'alamat'      => 'required|string',
            'foto_ktp'    => 'nullable|image|max:3072',
            'foto_sim'    => 'nullable|image|max:3072',
            'mobil_id'    => 'required|exists:mobils,id',
            'tgl_mulai'   => 'required|date|after:now',
            'tgl_selesai' => 'required|date|after:tgl_mulai',
            'wilayah'     => 'required|in:Jabodetabek,Luar Jabodetabek',
            'tujuan_kota' => 'required|string|max:100',
            'pembayaran'  => 'required|in:dp,lunas,nanti',
            'layanan'     => 'required|in:lepas_kunci,supir',
            'survey'      => 'nullable|boolean',
        ], [
            'nik.digits'        => 'NIK harus 16 digit.',
            'mobil_id.required' => 'Pilih salah satu mobil.',
            'tgl_mulai.after'   => 'Tanggal mulai harus di masa depan.',
        ]);

        // Penyewa lama dikenali lewat NIK, penyewa baru dibuat otomatis
        $penyewa = Penyewa::where('nik', $data['nik'])->first();

        if ($penyewa && $penyewa->status === 'Bermasalah') {
            return back()->withErrors(['nik' => 'Mohon hubungi admin lewat WhatsApp untuk melanjutkan pemesanan.'])->withInput();
        }

        // KTP wajib: penyewa baru, atau penyewa lama yang KTP-nya belum tersimpan
        if ((!$penyewa || blank($penyewa->foto_ktp)) && !$request->hasFile('foto_ktp')) {
            return back()->withErrors(['foto_ktp' => 'Foto E-KTP wajib diunggah sebelum melanjutkan pembayaran.'])->withInput();
        }

        $ktp = $this->simpanFoto($request, 'foto_ktp', 'ktp');
        $sim = $this->simpanFoto($request, 'foto_sim', 'sim');

        if ($penyewa) {
            // Data penyewa lama tidak ditimpa, hanya melengkapi berkas yang masih kosong
            $penyewa->update(array_filter([
                'foto_ktp' => $penyewa->foto_ktp ? null : $ktp,
                'foto_sim' => $penyewa->foto_sim ? null : $sim,
            ]));
        } else {
            $penyewa = Penyewa::create([
                'nama'      => $data['nama'],
                'nik'       => $data['nik'],
                'no_hp'     => $data['no_hp'],
                'pekerjaan' => $data['pekerjaan'] ?? null,
                'alamat'    => $data['alamat'],
                'foto_ktp'  => $ktp,
                'foto_sim'  => $sim,
                'status'    => 'Aman',
                'catatan'   => 'Pendaftaran mandiri via website. Bersedia survey ke lokasi: '
                    . ($request->boolean('survey') ? 'Ya' : 'Tidak'),
            ]);
        }

        // Batasi draft aktif per penyewa (anti-iseng)
        $draftAktif = Spk::aktif()
            ->whereIn('status', ['Draft', 'Menunggu Konfirmasi'])
            ->where('penyewa_id', $penyewa->id)
            ->count();

        if ($draftAktif >= config('rental.max_draft_per_penyewa')) {
            return back()->withErrors(['nik' => 'Anda masih punya pesanan yang belum dibayar. Selesaikan atau hubungi admin.'])->withInput();
        }

        $nanti = $data['pembayaran'] === 'nanti';
        $jam   = $nanti ? config('rental.hold_nanti_jam') : config('rental.hold_online_jam');
        $supir = $data['layanan'] === 'supir';
        $hit   = TarifSpk::hitung($data['tgl_mulai'], $data['tgl_selesai'], $data['wilayah'], $supir);
        $total = $hit['total'];

        // Kunci baris mobil supaya dua orang tidak bisa mengambil jadwal yang sama
        $spk = DB::transaction(function () use ($data, $penyewa, $nanti, $jam, $total, $supir, $hit) {
            Mobil::where('id', $data['mobil_id'])->lockForUpdate()->first();

            if ($err = Ketersediaan::bentrok($data['mobil_id'], $data['tgl_mulai'], $data['tgl_selesai'])) {
                throw ValidationException::withMessages(['mobil_id' => $err . ' Silakan cari tanggal lain.']);
            }

            return Spk::create([
                'nomor_spk'         => Spk::buatNomor(),
                'penyewa_id'        => $penyewa->id,
                'mobil_id'          => $data['mobil_id'],
                'tgl_mulai'         => $data['tgl_mulai'],
                'tgl_selesai'       => $data['tgl_selesai'],
                'tujuan_kota'       => $data['tujuan_kota'],
                'wilayah'           => $data['wilayah'],
                'dengan_supir'      => $supir,
                'biaya_supir'       => $hit['biaya_supir'],
                'total_biaya'       => $total,
                'status_pembayaran' => 'Belum Bayar',
                'status'            => $nanti ? 'Menunggu Konfirmasi' : 'Draft',
                'expired_at'        => now()->addHours($jam),
                'sumber'            => 'web',
            ]);
        });

        if ($nanti) {
            return redirect()->route('public.pesanan', $spk->kode);
        }

        try {
            $pay = $midtrans->buatLink(
                $spk,
                $data['pembayaran'] === 'dp' ? 'DP' : 'Penuh',
                (int) ceil(($spk->expired_at->timestamp - now()->timestamp) / 60)
            );
        } catch (\Throwable $e) {
            Log::error('Midtrans gagal untuk ' . $spk->nomor_spk . ': ' . $e->getMessage());

            return redirect()->route('public.pesanan', $spk->kode)
                ->with('error', 'Pembayaran online sedang bermasalah. Pesanan Anda tetap tersimpan, silakan konfirmasi lewat WhatsApp.');
        }

        return redirect()->route('bayar.show', $pay->order_id);
    }

    // 7b. Cek penyewa lama (isi otomatis form). NIK + No. HP harus cocok keduanya.
    public function cekPenyewa(Request $request)
    {
        $data = $request->validate([
            'nik'   => ['required', 'digits:16'],
            'no_hp' => ['required', 'string', 'max:20'],
        ]);

        $p = Penyewa::where('nik', $data['nik'])->first();

        if (!$p || $p->status === 'Bermasalah'
            || $this->normalHp($p->no_hp) !== $this->normalHp($data['no_hp'])) {
            return response()->json(['found' => false]);
        }

        return response()->json([
            'found'     => true,
            'nama'      => $p->nama,
            'pekerjaan' => $p->pekerjaan,
            'alamat'    => $p->alamat,
            'has_ktp'   => filled($p->foto_ktp),
            'has_sim'   => filled($p->foto_sim),
        ]);
    }

    // 0812..., 62812..., +62812... dianggap sama
    private function normalHp(?string $hp): string
    {
        return preg_replace('/^(62|0)/', '', preg_replace('/\D/', '', (string) $hp));
    }

    // 8. Halaman status pesanan (publik)
    public function pesanan($kode, MidtransService $midtrans)
    {
        $spk = Spk::with(['penyewa', 'mobil', 'pembayarans'])->where('kode', $kode)->firstOrFail();

        $adaUpdate = false;
        foreach ($spk->pembayarans->where('status', 'pending')->where('sumber', 'midtrans') as $pay) {
            if ($midtrans->sinkron($pay)->status !== 'pending') {
                $adaUpdate = true;
            }
        }

        if ($adaUpdate) {
            $spk = $spk->fresh(['penyewa', 'mobil', 'pembayarans']);
        }

        return view('public.pesanan.show', compact('spk'));
    }

    private function simpanFoto(Request $request, string $field, string $folder): ?string
    {
        if (!$request->hasFile($field)) {
            return null;
        }

        $file = $request->file($field);
        $name = time() . '_' . $folder . '_' . uniqid() . '.' . $file->extension();
        $file->move(public_path("uploads/penyewa/$folder"), $name);

        return "uploads/penyewa/$folder/$name";
    }

}