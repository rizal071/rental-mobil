<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Spk;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PembayaranController extends Controller
{
    /** Admin: buat link pembayaran Midtrans */
    public function buat(Request $request, $spkId, MidtransService $midtrans)
    {
        $request->validate(['tipe' => 'required|in:DP,Pelunasan,Penuh']);

        $spk = Spk::with(['penyewa', 'mobil'])->findOrFail($spkId);

        if ($spk->status === 'Dibatalkan') {
            return back()->withErrors(['spk' => 'SPK ini sudah dibatalkan.']);
        }

        try {
            $midtrans->buatLink($spk, $request->tipe);
        } catch (\Throwable $e) {
            return back()->withErrors(['spk' => $e->getMessage()]);
        }

        return redirect()->route('spk.index')
            ->with('success', 'Link pembayaran dibuat. Klik SPK di kalender untuk menyalinnya.');
    }

    /** Admin: catat pembayaran manual (tunai / transfer) */
    public function catat(Request $request, $spkId)
    {
        $data = $request->validate([
            'jumlah'  => 'required|integer|min:1',
            'metode'  => 'required|in:Tunai,Transfer Bank,Lainnya',
            'catatan' => 'nullable|string|max:150',
        ]);

        $spk  = Spk::findOrFail($spkId);

        if ($spk->status === 'Dibatalkan') {
            return back()->withErrors(['spk' => 'SPK ini sudah dibatalkan.']);
        }

        $sisa = (int) $spk->total_biaya - (int) $spk->totalDibayar();

        if ($sisa <= 0) {
            return back()->withErrors(['spk' => 'SPK ini sudah lunas.']);
        }

        if ($data['jumlah'] > $sisa) {
            return back()->withErrors([
                'spk' => 'Jumlah melebihi sisa tagihan (Rp ' . number_format($sisa, 0, ',', '.') . ').',
            ]);
        }

        Pembayaran::create([
            'spk_id'       => $spk->id,
            'order_id'     => 'MNL' . $spk->id . '-' . Str::upper(Str::random(8)),
            'jumlah'       => $data['jumlah'],
            'tipe'         => $data['jumlah'] >= $sisa ? 'Pelunasan' : 'DP',
            'sumber'       => 'manual',
            'status'       => 'paid',
            'metode'       => $data['metode'],
            'catatan'      => $data['catatan'] ?? null,
            'dibayar_pada' => now(),
        ]);

        $spk->syncStatusPembayaran();

        return redirect()->route('spk.index')->with('success', 'Pembayaran manual berhasil dicatat.');
    }

    /** Publik: halaman bayar untuk penyewa */
    public function show($orderId, MidtransService $midtrans)
    {
        $pay = Pembayaran::with(['spk.penyewa', 'spk.mobil'])
            ->where('order_id', $orderId)
            ->firstOrFail();

        // Kalau link dibuka lagi setelah membayar, status langsung diperbarui
        if ($pay->status === 'pending') {
            $pay = $midtrans->sinkron($pay)->fresh(['spk.penyewa', 'spk.mobil']);
        }

        return view('public.pembayaran.show', compact('pay'));
    }

    /** Publik: dipanggil browser setelah popup Snap selesai. Hasil ditentukan Midtrans, bukan browser. */
    public function sinkron($orderId, MidtransService $midtrans)
    {
        $pay = Pembayaran::where('order_id', $orderId)->firstOrFail();
        $pay = $midtrans->sinkron($pay);

        return response()->json(['status' => $pay->status]);
    }

    /** Publik: penyewa membayar sisa (pelunasan) setelah DP masuk */
    public function pelunasan($kode, MidtransService $midtrans)
    {
        $spk = Spk::with(['penyewa', 'mobil'])->where('kode', $kode)->firstOrFail();

        if ($spk->status === 'Dibatalkan') {
            return redirect()->route('public.pesanan', $kode)->with('error', 'Pesanan ini sudah dibatalkan.');
        }

        // Pembayaran pertama (DP / lunas) tetap lewat form pemesanan atau konfirmasi admin
        if ($spk->totalDibayar() <= 0) {
            return redirect()->route('public.pesanan', $kode)
                ->with('error', 'Silakan konfirmasi lewat WhatsApp untuk pembayaran pertama.');
        }

        // Pakai ulang link yang masih berlaku supaya tidak menumpuk
        $pendings = $spk->pembayarans()->where('sumber', 'midtrans')->where('status', 'pending')->get();
        foreach ($pendings as $pay) {
            $pay = $midtrans->sinkron($pay);
            if ($pay->status === 'pending') {
                return redirect()->route('bayar.show', $pay->order_id);
            }
        }

        $spk->refresh();
        if ((int) $spk->total_biaya - (int) $spk->totalDibayar() <= 0) {
            return redirect()->route('public.pesanan', $kode)->with('error', 'Pesanan ini sudah lunas.');
        }

        try {
            $pay = $midtrans->buatLink($spk, 'Pelunasan');
        } catch (\Throwable $e) {
            Log::error('Midtrans pelunasan gagal untuk ' . $spk->nomor_spk . ': ' . $e->getMessage());

            return redirect()->route('public.pesanan', $kode)
                ->with('error', 'Pembayaran online sedang bermasalah. Silakan konfirmasi lewat WhatsApp.');
        }

        return redirect()->route('bayar.show', $pay->order_id);
    }

    /** Webhook dari Midtrans */
    public function notifikasi(Request $request, MidtransService $midtrans)
    {
        // Verifikasi tanda tangan supaya notifikasi tidak bisa dipalsukan
        if (!$midtrans->signatureValid($request->all())) {
            return response()->json(['message' => 'Signature tidak valid'], 403);
        }

        $pay = Pembayaran::where('order_id', $request->input('order_id'))->first();
        if (!$pay) {
            return response()->json(['message' => 'Order tidak ditemukan'], 404);
        }

        // Status dicek ulang langsung ke Midtrans (lebih aman dari memercayai isi notifikasi)
        $pay = $midtrans->sinkron($pay);

        if ($pay->status === 'paid' && $pay->spk->status === 'Dibatalkan') {
            Log::warning("Pembayaran {$pay->order_id} masuk untuk SPK yang sudah dibatalkan. Cek manual / refund.");
        }

        return response()->json(['message' => 'OK']);
    }
}