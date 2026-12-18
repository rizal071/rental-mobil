<?php

namespace App\Services;

use Carbon\Carbon;

class TarifSpk
{
    public static function hitung($mulai, $selesai, string $wilayah, bool $supir = false): array
    {
        $detik = max(0, Carbon::parse($selesai)->timestamp - Carbon::parse($mulai)->timestamp);

        $hari = intdiv($detik, 86400);
        $sisaJam = ($detik - ($hari * 86400)) / 3600;
        $setHari = 0;

        if ($sisaJam > 0) {
            if ($sisaJam <= config('tarif.batas_set_hari_jam')) {
                $setHari = 1;
            } else {
                $hari++;
            }
        }

        if ($hari === 0 && $setHari === 0) {
            $setHari = 1;
        }

        $tarifHari  = config("tarif.harian.$wilayah", config('tarif.harian.Jabodetabek'));
        $biayaMobil = ($hari * $tarifHari) + ($setHari * config('tarif.set_hari'));
        $biayaSupir = $supir ? ($hari + $setHari) * config('tarif.supir_per_hari') : 0;

        return [
            'hari'        => $hari,
            'set_hari'    => $setHari,
            'tarif'       => $tarifHari,
            'biaya_supir' => $biayaSupir,
            'total'       => $biayaMobil + $biayaSupir,
        ];
    }
}