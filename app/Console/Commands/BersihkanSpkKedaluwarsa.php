<?php

namespace App\Console\Commands;

use App\Models\Spk;
use Illuminate\Console\Command;

class BersihkanSpkKedaluwarsa extends Command
{
    protected $signature = 'spk:bersihkan';
    protected $description = 'Batalkan SPK draft yang melewati batas waktu dan belum dibayar';

    public function handle(): int
    {
        $jumlah = 0;

        Spk::whereIn('status', ['Draft', 'Menunggu Konfirmasi'])
            ->whereNotNull('expired_at')
            ->where('expired_at', '<', now())
            ->get()
            ->each(function (Spk $spk) use (&$jumlah) {
                if ($spk->totalDibayar() > 0) {
                    $spk->syncStatusPembayaran(); // ada uang masuk: konfirmasi, jangan batalkan
                    return;
                }

                $spk->update(['status' => 'Dibatalkan']);
                $spk->pembayarans()->where('status', 'pending')->update(['status' => 'failed']);
                $jumlah++;
            });

        $this->info("{$jumlah} SPK dibatalkan.");

        return self::SUCCESS;
    }
}