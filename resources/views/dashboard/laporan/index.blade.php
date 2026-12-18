@extends('dashboard.layouts.main')

@section('content')
    @php $mode = request('mode', 'bulanan'); @endphp

    <div class="space-y-5">
        <h1 class="text-xl font-bold text-slate-900">Laporan Keuangan (Pemasukan)</h1>

        {{-- Filter --}}
        <form method="GET" class="bg-white border border-slate-200 rounded-xl p-4 flex flex-wrap items-end gap-3">
            <div>
                <label class="block text-xs text-slate-500 mb-1">Periode</label>
                <select name="mode" id="mode" class="border-slate-300 rounded-lg text-sm" onchange="toggleMode()">
                    <option value="harian" @selected($mode === 'harian')>Harian</option>
                    <option value="bulanan" @selected($mode === 'bulanan')>Bulanan</option>
                </select>
            </div>

            <div id="f-harian">
                <label class="block text-xs text-slate-500 mb-1">Tanggal</label>
                <input type="date" name="tanggal" value="{{ request('tanggal', today()->toDateString()) }}"
                    class="border-slate-300 rounded-lg text-sm">
            </div>
            <div id="f-bulanan">
                <label class="block text-xs text-slate-500 mb-1">Bulan</label>
                <input type="month" name="bulan" value="{{ request('bulan', now()->format('Y-m')) }}"
                    class="border-slate-300 rounded-lg text-sm">
            </div>

            <div>
                <label class="block text-xs text-slate-500 mb-1">Mobil</label>
                <select name="mobil_id" class="border-slate-300 rounded-lg text-sm">
                    <option value="">Semua Mobil</option>
                    @foreach ($mobils as $m)
                        <option value="{{ $m->id }}" @selected(request('mobil_id') == $m->id)>
                            {{ $m->merk_tipe }} ({{ $m->plat_nomor }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs text-slate-500 mb-1">Layanan</label>
                <select name="sopir" class="border-slate-300 rounded-lg text-sm">
                    <option value="">Semua</option>
                    <option value="dengan" @selected(request('sopir') === 'dengan')>Dengan Sopir</option>
                    <option value="tanpa" @selected(request('sopir') === 'tanpa')>Tanpa Sopir</option>
                </select>
            </div>

            <button
                class="bg-blue-600 text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-blue-700">Tampilkan</button>
            <a href="{{ route('laporan.export', request()->query()) }}"
                class="bg-emerald-600 text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-emerald-700">
                Export Excel
            </a>
        </form>

        {{-- Ringkasan --}}
        <div class="grid sm:grid-cols-3 gap-4">
            <div class="bg-white border border-slate-200 rounded-xl p-4">
                <div class="text-xs text-slate-500">Total Pemasukan</div>
                <div class="text-lg font-bold text-slate-900">Rp {{ number_format($total, 0, ',', '.') }}</div>
            </div>
            <div class="bg-white border border-slate-200 rounded-xl p-4">
                <div class="text-xs text-slate-500">Dengan Sopir</div>
                <div class="text-lg font-bold text-blue-600">Rp {{ number_format($totalSopir, 0, ',', '.') }}</div>
            </div>
            <div class="bg-white border border-slate-200 rounded-xl p-4">
                <div class="text-xs text-slate-500">Tanpa Sopir</div>
                <div class="text-lg font-bold text-emerald-600">Rp {{ number_format($totalLepas, 0, ',', '.') }}</div>
            </div>
        </div>

        {{-- Per mobil --}}
        @if ($perMobil->count())
            <div class="bg-white border border-slate-200 rounded-xl p-4">
                <div class="text-sm font-semibold mb-2">Ringkasan per Mobil</div>
                <div class="divide-y text-sm">
                    @foreach ($perMobil as $nama => $d)
                        <div class="flex justify-between py-1.5">
                            <span>{{ $nama }} <span class="text-slate-400">({{ $d['jumlah_transaksi'] }}
                                    transaksi)</span></span>
                            <span class="font-medium">Rp {{ number_format($d['total'], 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Detail --}}
        <div class="bg-white border border-slate-200 rounded-xl overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs">
                    <tr>
                        <th class="text-left px-4 py-2">Tanggal</th>
                        <th class="text-left px-4 py-2">Penyewa</th>
                        <th class="text-left px-4 py-2">Mobil</th>
                        <th class="text-left px-4 py-2">Layanan</th>
                        <th class="text-left px-4 py-2">Tipe</th>
                        <th class="text-right px-4 py-2">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($rows as $p)
                        <tr>
                            <td class="px-4 py-2">{{ optional($p->dibayar_pada)->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-2">{{ $p->spk->penyewa->nama ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $p->spk->mobil->merk_tipe ?? '-' }}
                                <span class="text-slate-400 text-xs">{{ $p->spk->mobil->plat_nomor ?? '' }}</span>
                            </td>
                            <td class="px-4 py-2">{{ $p->spk->dengan_supir ? 'Dengan Sopir' : 'Tanpa Sopir' }}</td>
                            <td class="px-4 py-2">{{ $p->tipe }}</td>
                            <td class="px-4 py-2 text-right">Rp {{ number_format($p->jumlah, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-slate-400">Tidak ada pemasukan pada filter
                                ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function toggleMode() {
            const harian = document.getElementById('mode').value === 'harian';
            document.getElementById('f-harian').style.display = harian ? '' : 'none';
            document.getElementById('f-bulanan').style.display = harian ? 'none' : '';
        }
        toggleMode();
    </script>
@endsection
