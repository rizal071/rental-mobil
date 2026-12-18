<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesanan {{ $spk->nomor_spk }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">
    @php
        $dibayar = $spk->totalDibayar();
        $sisa = max(0, (int) $spk->total_biaya - $dibayar);
        $batal = $spk->status === 'Dibatalkan' || ($spk->expired_at && $spk->expired_at->isPast() && $dibayar === 0);
        $pending = $spk->pembayarans->where('status', 'pending')->where('sumber', 'midtrans');
    @endphp

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm max-w-md w-full p-6 space-y-4">
        <div>
            <h1 class="text-lg font-semibold text-slate-900">Status Pesanan</h1>
            <p class="text-xs text-slate-500">{{ $spk->nomor_spk }}</p>
        </div>

        @if (session('error'))
            <div class="p-3 rounded-lg bg-red-50 border border-red-200 text-red-800 text-xs">{{ session('error') }}</div>
        @endif

        @if ($batal)
            <div class="p-3 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm text-center font-medium">
                Pesanan ini dibatalkan karena melewati batas waktu pembayaran.
            </div>
        @elseif ($spk->status === 'Terkonfirmasi')
            <div
                class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm text-center font-medium">
                Pesanan terkonfirmasi.
                @if ($sisa > 0)
                    <br><span class="text-xs font-normal">Sisa pembayaran Rp
                        {{ number_format($sisa, 0, ',', '.') }}</span>
                @endif
            </div>
        @else
            <div
                class="p-3 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 text-sm text-center font-medium">
                Menunggu pembayaran / konfirmasi admin.
                @if ($spk->expired_at)
                    <br><span class="text-xs font-normal">Ditahan sampai
                        {{ $spk->expired_at->translatedFormat('j M Y H:i') }}</span>
                @endif
            </div>
        @endif

        <dl class="text-sm space-y-2">
            <div class="flex justify-between">
                <dt class="text-slate-500">Penyewa</dt>
                <dd class="font-medium">{{ $spk->penyewa->nama }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-slate-500">Mobil</dt>
                <dd class="font-medium">{{ $spk->mobil->merk_tipe }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-slate-500">Mulai</dt>
                <dd class="font-medium">{{ $spk->tgl_mulai->format('d/m/Y H:i') }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-slate-500">Selesai</dt>
                <dd class="font-medium">{{ $spk->tgl_selesai->format('d/m/Y H:i') }}</dd>
            </div>
            <div class="flex justify-between border-t pt-2">
                <dt class="text-slate-500">Total</dt>
                <dd class="font-semibold">Rp {{ number_format($spk->total_biaya, 0, ',', '.') }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-slate-500">Dibayar</dt>
                <dd class="font-medium">Rp {{ number_format($dibayar, 0, ',', '.') }}
                    ({{ $spk->status_pembayaran }})</dd>
            </div>
            @if ($dibayar > 0 && $sisa > 0)
                <div class="flex justify-between">
                    <dt class="text-slate-500">Sisa</dt>
                    <dd class="font-semibold text-slate-900">Rp {{ number_format($sisa, 0, ',', '.') }}</dd>
                </div>
            @endif
        </dl>

        @unless ($batal)
            {{-- Link pembayaran yang masih berlaku --}}
            @foreach ($pending as $p)
                <a href="{{ route('bayar.show', $p->order_id) }}"
                    class="block w-full py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-lg text-center transition">
                    Lanjutkan pembayaran {{ $p->tipe }} (Rp {{ number_format($p->jumlah, 0, ',', '.') }})
                </a>
            @endforeach

            {{-- Sudah DP, belum lunas, dan tidak ada link aktif: penyewa bisa bayar sisanya sendiri --}}
            @if ($dibayar > 0 && $sisa > 0 && $pending->isEmpty())
                <form method="POST" action="{{ route('pesanan.pelunasan', $spk->kode) }}">
                    @csrf
                    <button type="submit"
                        class="w-full py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-lg transition">
                        Bayar sisa pelunasan online (Rp {{ number_format($sisa, 0, ',', '.') }})
                    </button>
                </form>
            @endif

            <a href="{{ $spk->waLink() }}" target="_blank"
                class="block w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg text-center transition">
                💬 Konfirmasi via WhatsApp
            </a>
        @endunless

        <a href="{{ route('home') }}"
            class="block w-full py-2.5 bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-sm font-medium rounded-lg text-center transition">
            ← Kembali ke Beranda
        </a>

        <p class="text-[11px] text-slate-400 text-center">Simpan halaman ini untuk melihat status pesanan Anda.</p>
    </div>
</body>

</html>
