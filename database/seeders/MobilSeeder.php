<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mobil;

class MobilSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mobils = [
            [
                'merk_tipe'              => 'TOYOTA CALYA (MATIC)',
                'plat_nomor'             => 'F 1425 FCD',
                'stnk_atas_nama'         => 'Gunawan Ismail',
                'no_rangka'              => 'MHKA6GK6JSJ082991',
                'harga_jabodetabek'      => 400000,
                'harga_luar_jabodetabek' => 500000,
                'status'                 => 'Tersedia',
                'foto_mobil'             => 'mobil/car1.webp',
            ],
            [
                'merk_tipe'              => 'HONDA BRIO SATYA (MATIC)',
                'plat_nomor'             => 'F 1808 FBK',
                'stnk_atas_nama'         => 'Pipih Sopiah',
                'no_rangka'              => 'MHRDD1850PJ418116',
                'harga_jabodetabek'      => 400000,
                'harga_luar_jabodetabek' => 500000,
                'status'                 => 'Tersedia',
                'foto_mobil'             => 'mobil/car2.webp',
            ],
            [
                'merk_tipe'              => 'DAIHATSU SIGRA (MANUAL)',
                'plat_nomor'             => 'B 2376 UZF',
                'stnk_atas_nama'         => 'Andreas Jimbaran Sakti',
                'no_rangka'              => 'MHKS6GJ6JMJ099902',
                'harga_jabodetabek'      => 350000,
                'harga_luar_jabodetabek' => 450000,
                'status'                 => 'Tersedia',
                'foto_mobil'             => 'mobil/car3.webp',
            ],
            [
                'merk_tipe'              => 'TOYOTA AVANZA (MANUAL)',
                'plat_nomor'             => 'F 1307 NE',
                'stnk_atas_nama'         => 'Rizal Fahlevi',
                'no_rangka'              => 'MHKM5EAJFJ018858',
                'harga_jabodetabek'      => 400000,
                'harga_luar_jabodetabek' => 500000,
                'status'                 => 'Tersedia',
                'foto_mobil'             => 'mobil/car4.webp',
            ],
            [
                'merk_tipe'              => 'HONDA BRIO SATYA (MATIC)',
                'plat_nomor'             => 'B 2622 TRD',
                'stnk_atas_nama'         => 'Fitri Daryati',
                'no_rangka'              => 'MHRDD1850MJ100022',
                'harga_jabodetabek'      => 400000,
                'harga_luar_jabodetabek' => 450000,
                'status'                 => 'Tersedia',
                'foto_mobil'             => 'mobil/car5.webp',
            ],
        ];

        foreach ($mobils as $mobil) {
            Mobil::updateOrCreate(
                ['plat_nomor' => $mobil['plat_nomor']],
                $mobil
            );
        }
    }
}