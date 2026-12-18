<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Spk extends Model
{
    protected $table = 'spks';

    protected $fillable = [
        'nomor_spk', 'penyewa_id', 'mobil_id', 'tgl_mulai', 'tgl_selesai',
        'tujuan_kota', 'wilayah', 'total_biaya', 'status_pembayaran',
        'status', 'expired_at', 'kode', 'sumber','dengan_supir', 'biaya_supir',
    ];

      protected $casts = [
        'expired_at'  => 'datetime',
        'tgl_mulai'   => 'datetime',
        'tgl_selesai' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function ($spk) {
            if (empty($spk->kode)) {
                $spk->kode = Str::lower(Str::random(10));
            }
        });
    }

    public function penyewa()     { return $this->belongsTo(Penyewa::class); }
    public function mobil()       { return $this->belongsTo(Mobil::class); }
    public function pembayarans() { return $this->hasMany(Pembayaran::class); }

    /** SPK yang masih menahan mobil: bukan dibatalkan dan belum kedaluwarsa */
    public function scopeAktif($q)
    {
        return $q->where('status', '!=', 'Dibatalkan')
            ->where(fn($w) => $w->whereNull('expired_at')->orWhere('expired_at', '>', now()));
    }

    public static function buatNomor(): string
    {
        do {
            $nomor = 'SPK/ACR/' . now()->year . '/' . str_pad((string) random_int(1, 99999), 5, '0', STR_PAD_LEFT);
        } while (static::where('nomor_spk', $nomor)->exists());

        return $nomor;
    }

    public function totalDibayar(): int
    {
        return (int) $this->pembayarans()->where('status', 'paid')->sum('jumlah');
    }

    public function syncStatusPembayaran(): void
    {
        $dibayar = $this->totalDibayar();

        $data = [
            'status_pembayaran' => $dibayar >= (int) $this->total_biaya ? 'Lunas'
                                  : ($dibayar > 0 ? 'DP 50%' : 'Belum Bayar'),
        ];

        // Begitu ada uang masuk, draft otomatis terkonfirmasi
        if ($dibayar > 0 && in_array($this->status, ['Draft', 'Menunggu Konfirmasi'])) {
            $data['status'] = 'Terkonfirmasi';
            $data['expired_at'] = null;
        }

        $this->update($data);
    }

    /** Link WhatsApp konfirmasi ke admin, pesan sudah terisi */
    public function waLink(): string
    {
        $pesan = "Halo Admin Rental Acropolis,\n\nSaya sudah melakukan pemesanan:\n"
            . "• No. SPK: {$this->nomor_spk}\n"
            . "• Nama: {$this->penyewa->nama}\n"
            . "• Mobil: {$this->mobil->merk_tipe}\n"
            . "• Layanan: " . ($this->dengan_supir ? 'Dengan Supir' : 'Lepas Kunci') . "\n"
            . "• Tanggal: {$this->tgl_mulai->format('d/m/Y H:i')} s.d {$this->tgl_selesai->format('d/m/Y H:i')}\n"
            . "• Total: Rp " . number_format($this->total_biaya, 0, ',', '.') . "\n"
            . "• Status pembayaran: {$this->status_pembayaran}\n\n"
            . "Mohon konfirmasinya. Terima kasih!";

        return 'https://wa.me/' . config('rental.wa_admin') . '?text=' . urlencode($pesan);
    }

    protected function serializeDate(\DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }
}