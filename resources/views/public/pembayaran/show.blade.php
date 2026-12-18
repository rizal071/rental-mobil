<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pembayaran {{ $pay->spk->nomor_spk }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @php $bisaBayar = $pay->status === 'pending' && $pay->spk->status !== 'Dibatalkan'; @endphp
    @if ($bisaBayar)
        <script
            src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
            data-client-key="{{ config('midtrans.client_key') }}"></script>
    @endif
</head>

<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm max-w-md w-full p-6 space-y-4">
        <div>
            <h1 class="text-lg font-semibold text-slate-900">Pembayaran Sewa Mobil</h1>
            <p class="text-xs text-slate-500">{{ $pay->spk->nomor_spk }}</p>
        </div>

        <dl class="text-sm space-y-2">
            <div class="flex justify-between">
                <dt class="text-slate-500">Penyewa</dt>
                <dd class="font-medium">{{ $pay->spk->penyewa->nama }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-slate-500">Mobil</dt>
                <dd class="font-medium">{{ $pay->spk->mobil->merk_tipe }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-slate-500">Layanan</dt>
                <dd class="font-medium">{{ $pay->spk->dengan_supir ? 'Dengan Supir' : 'Lepas Kunci' }}</dd>
            </div>
            <div class="flex justify-between border-t pt-2">
                <dt class="text-slate-500">Jumlah</dt>
                <dd class="font-semibold text-lg">Rp {{ number_format($pay->jumlah, 0, ',', '.') }}</dd>
            </div>
        </dl>

        @if ($pay->status === 'paid')
            <div
                class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm text-center font-medium">
                Pembayaran berhasil. Terima kasih!
            </div>
            <a href="{{ $pay->spk->waLink() }}" target="_blank"
                class="block w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg text-center transition">
                💬 Konfirmasi via WhatsApp
            </a>
            <a href="{{ route('public.pesanan', $pay->spk->kode) }}"
                class="block text-center text-xs text-slate-500 hover:underline">Lihat status pesanan</a>
        @elseif ($pay->status === 'failed' || $pay->spk->status === 'Dibatalkan')
            <div class="p-3 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm text-center font-medium">
                Pembayaran gagal atau kedaluwarsa. Silakan buat pesanan baru atau hubungi admin.
            </div>
        @else
            <button id="pay-button"
                class="w-full py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-lg transition">
                Bayar Sekarang
            </button>
            <p class="text-[11px] text-slate-400 text-center">
                Selesaikan pembayaran sebelum
                {{ $pay->spk->expired_at?->translatedFormat('j M Y H:i') ?? 'batas waktu' }}.
            </p>
            <script>
                const URL_PESANAN = @json(route('public.pesanan', $pay->spk->kode));

                // Minta server mengecek status ke Midtrans (hasil ditentukan Midtrans, bukan browser)
                const sinkron = () => fetch(@json(route('bayar.sinkron', $pay->order_id)), {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': @json(csrf_token()),
                        'Accept': 'application/json'
                    },
                }).catch(() => {});

                const bayar = () => window.snap.pay(@json($pay->snap_token), {
                    onSuccess: async () => {
                        await sinkron();
                        location.href = URL_PESANAN;
                    },
                    onPending: async () => {
                        await sinkron();
                        location.href = URL_PESANAN;
                    },
                    onError: () => alert('Pembayaran gagal, silakan coba lagi.'),
                });

                document.getElementById('pay-button').addEventListener('click', bayar);
                window.addEventListener('load', bayar);
            </script>
        @endif
    </div>
</body>

</html>
