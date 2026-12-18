<?php

namespace App\Services;

use App\Models\Pembayaran;
use App\Models\Spk;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    /** $tipe: DP | Pelunasan | Penuh. $expiryMenit: batas bayar (opsional) */
    public function buatLink(Spk $spk, string $tipe, ?int $expiryMenit = null): Pembayaran
    {
        $spk->loadMissing(['penyewa', 'mobil']);

        $sisa = (int) $spk->total_biaya - (int) $spk->totalDibayar();
        if ($sisa <= 0) {
            throw new \RuntimeException('SPK ini sudah lunas.');
        }

        $jumlah  = $tipe === 'DP' ? min((int) ceil($spk->total_biaya * 0.5), $sisa) : $sisa;
        $orderId = 'SPK' . $spk->id . '-' . Str::upper(Str::random(8));

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => $jumlah,
            ],
            'customer_details' => [
                'first_name' => $spk->penyewa->nama,
                'phone'      => $spk->penyewa->no_hp,
            ],
            'item_details' => [[
                'id'       => 'SPK' . $spk->id,
                'price'    => $jumlah,
                'quantity' => 1,
                'name'     => Str::limit('Sewa ' . $spk->mobil->merk_tipe . ' (' . $tipe . ')', 50, ''),
            ]],
        ];

        if ($expiryMenit) {
            $params['expiry'] = ['unit' => 'minute', 'duration' => max(10, $expiryMenit)];
        }

        try {
            $token = Snap::getSnapToken($params);
        } catch (\Exception $e) {
            throw new \RuntimeException('Gagal menghubungi Midtrans: ' . $e->getMessage(), 0, $e);
        }

        return Pembayaran::create([
            'spk_id'     => $spk->id,
            'order_id'   => $orderId,
            'jumlah'     => $jumlah,
            'tipe'       => $tipe,
            'sumber'     => 'midtrans',
            'snap_token' => $token,
        ]);
    }

    /**
     * Tanya status terbaru ke Midtrans, lalu perbarui database.
     * Aman dipanggil berulang (idempotent) dan tidak percaya data dari browser.
     */
    public function sinkron(Pembayaran $pay): Pembayaran
    {
        // Pembayaran manual (tunai/transfer admin) tidak ada di Midtrans
        if ($pay->sumber !== 'midtrans' || $pay->status === 'paid') {
            return $pay;
        }

        try {
            $res = (object) Transaction::status($pay->order_id);
        } catch (\Throwable $e) {
            // 404 = pelanggan belum memilih metode bayar di popup, wajar
            Log::info('Cek status Midtrans ' . $pay->order_id . ': ' . $e->getMessage());
            return $pay;
        }

        $status = $res->transaction_status ?? null;
        $fraud  = $res->fraud_status ?? 'accept';

        $lunas = $status === 'settlement' || ($status === 'capture' && $fraud === 'accept');

        // Pastikan nominal cocok sebelum menandai lunas
        if ($lunas && (int) round((float) ($res->gross_amount ?? 0)) !== (int) $pay->jumlah) {
            Log::warning('Nominal Midtrans tidak cocok untuk ' . $pay->order_id);
            return $pay;
        }

        if ($lunas) {
            $pay->update([
                'status'       => 'paid',
                'metode'       => $res->payment_type ?? $pay->metode,
                'dibayar_pada' => now(),
            ]);
            $pay->spk->syncStatusPembayaran();
        } elseif (in_array($status, ['expire', 'cancel', 'deny', 'failure'], true) && $pay->status === 'pending') {
            $pay->update(['status' => 'failed']);
        }

        return $pay;
    }

    /** Verifikasi signature_key dari notifikasi Midtrans */
    public function signatureValid(array $payload): bool
    {
        $hash = hash(
            'sha512',
            ($payload['order_id'] ?? '') .
            ($payload['status_code'] ?? '') .
            ($payload['gross_amount'] ?? '') .
            config('midtrans.server_key')
        );

        return hash_equals($hash, (string) ($payload['signature_key'] ?? ''));
    }
}