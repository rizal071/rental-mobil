<?php

namespace App\Services;

use App\Models\Mobil;
use App\Models\Servis;
use App\Models\Spk;

class Ketersediaan
{
    public static function bentrok($mobilId, $mulai, $selesai, $ignoreSpkId = null): ?string
    {
        $servis = Servis::where('mobil_id', $mobilId)
            ->where('tgl_mulai', '<', $selesai)
            ->where('tgl_selesai', '>', $mulai)
            ->exists();

        if ($servis) {
            return 'Mobil sedang servis pada tanggal tersebut.';
        }

        $spk = Spk::aktif()
            ->where('mobil_id', $mobilId)
            ->when($ignoreSpkId, fn($q) => $q->where('id', '!=', $ignoreSpkId))
            ->where('tgl_mulai', '<', $selesai)
            ->where('tgl_selesai', '>', $mulai)
            ->exists();

        return $spk ? 'Mobil sudah dibooking pada tanggal tersebut.' : null;
    }

    public static function mobilTersedia($mulai, $selesai)
    {
        $servisIds = Servis::where('tgl_mulai', '<', $selesai)
            ->where('tgl_selesai', '>', $mulai)->pluck('mobil_id');

        $spkIds = Spk::aktif()
            ->where('tgl_mulai', '<', $selesai)
            ->where('tgl_selesai', '>', $mulai)->pluck('mobil_id');

        return Mobil::where('status', '!=', 'Perawatan')
            ->whereNotIn('id', $servisIds->merge($spkIds)->unique())
            ->orderBy('merk_tipe')
            ->get();
    }
}