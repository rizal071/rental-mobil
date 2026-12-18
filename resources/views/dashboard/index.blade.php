@extends('dashboard.layouts.main')

@section('title', 'Dashboard Overview — Rental Acropolis')

@section('content')
    @php
        /* ---------- Data dasar (variabel lama tetap dipakai) ---------- */
        $total = (int) ($totalMobil ?? 0);
        $disewa = (int) ($sedangDisewa ?? 0);
        $garasi = (int) ($tersediaGarasi ?? 0);
        $maint = (int) ($maintenance ?? 0); // opsional
        $pct = max(0, min(100, (float) ($rasioKeterisian ?? 0)));
        $persen = fn($n) => $total > 0 ? round(($n / $total) * 100) : 0;

        $spkList = collect($spks ?? []);
        $totalSpkCount = (int) ($totalSpk ?? $spkList->count());

        $isAktif = fn($s) => in_array($s->status ?? '', ['Aktif', 'Sedang Disewa']);
        $isSelesai = fn($s) => ($s->status ?? '') === 'Selesai';

        /* ---------- Grafik SPK per tanggal ----------
           Opsional dari controller: $chartData = ['01 Nov' => 3, '02 Nov' => 5, ...]
           Jika tidak ada, dihitung dari SPK terbaru. */
        $chart = collect(
            $chartData ??
                $spkList
                    ->filter(fn($s) => !empty($s->tgl_mulai))
                    ->groupBy(fn($s) => date('Y-m-d', strtotime($s->tgl_mulai)))
                    ->map(fn($g) => $g->count())
                    ->sortKeys()
                    ->mapWithKeys(fn($v, $k) => [date('d M', strtotime($k)) => $v])
                    ->all(),
        );
        $labels = $chart->keys()->values()->all();
        $values = $chart->values()->all();
        $n = count($values);

        $W = 640;
        $H = 250;
        $pl = 34;
        $pr = 12;
        $pt = 14;
        $pb = 30;
        $step = max(1, (int) ceil(max($values ?: [1]) / 4));
        $yMax = $step * 4;
        $px = fn($i) => $n > 1 ? $pl + ($i * ($W - $pl - $pr)) / ($n - 1) : $pl;
        $py = fn($v) => $pt + ($H - $pt - $pb) * (1 - $v / $yMax);

        $line = '';
        for ($i = 0; $i < $n; $i++) {
            if ($i === 0) {
                $line .= 'M' . round($px(0), 1) . ' ' . round($py($values[0]), 1);
            } else {
                $cx = ($px($i - 1) + $px($i)) / 2;
                $line .=
                    ' C' .
                    round($cx, 1) .
                    ' ' .
                    round($py($values[$i - 1]), 1) .
                    ',' .
                    round($cx, 1) .
                    ' ' .
                    round($py($values[$i]), 1) .
                    ',' .
                    round($px($i), 1) .
                    ' ' .
                    round($py($values[$i]), 1);
            }
        }
        $baseY = $H - $pb;
        $area =
            $n > 1
                ? $line . ' L' . round($px($n - 1), 1) . ' ' . $baseY . ' L' . round($px(0), 1) . ' ' . $baseY . ' Z'
                : '';
        $labelEvery = max(1, (int) ceil(($n - 1) / 5));

        /* ---------- Donut helper ---------- */
        $R = 54;
        $C = 2 * M_PI * $R;
        $donut = function (array $segs) use ($C) {
            $sum = array_sum(array_column($segs, 0));
            $out = [];
            $cum = 0;
            foreach ($segs as [$v, $color]) {
                if ($sum <= 0 || $v <= 0) {
                    continue;
                }
                $len = ($v / $sum) * $C;
                $gap = count($segs) > 1 ? 2 : 0;
                $out[] = ['color' => $color, 'dash' => max(0, $len - $gap) . ' ' . $C, 'offset' => -$cum];
                $cum += $len;
            }
            return $out;
        };

        $occupancySegs = $donut([[$disewa, '#dc2626'], [$garasi, '#fca5a5'], [$maint, '#e2e8f0']]);

        $nAktif = $spkList->filter($isAktif)->count();
        $nSelesai = $spkList->filter($isSelesai)->count();
        $nLain = max(0, $spkList->count() - $nAktif - $nSelesai);
        $statusSegs = $donut([[$nAktif, '#10b981'], [$nSelesai, '#94a3b8'], [$nLain, '#f59e0b']]);

        /* ---------- Mobil paling sering disewa ----------
 Opsional dari controller: $topMobil = ['Avanza' => 12, ...] */
        $top = collect(
            $topMobil ??
                $spkList
                    ->groupBy(fn($s) => $s->mobil->merk_tipe ?? 'Tidak diketahui')
                    ->map(fn($g) => $g->count())
                    ->sortDesc()
                    ->take(4)
                    ->all(),
        )->take(4);
        $topMax = max($top->max() ?: 1, 1);

        /* ---------- UI ---------- */
        $card = 'bg-white rounded-2xl shadow-[0_1px_2px_rgba(15,23,42,0.04),0_8px_24px_-12px_rgba(15,23,42,0.10)]';

        $kpis = [
            [
                'label' => 'Total Armada',
                'value' => $total,
                'note' => 'unit terdaftar',
                'bg' => 'bg-red-600',
                'icon' => 'M5 17h14M3 13l2-6h14l2 6v4H3zM7 17v2M17 17v2',
            ],
            [
                'label' => 'Sedang Jalan',
                'value' => $disewa,
                'note' => $persen($disewa) . '% dari armada',
                'bg' => 'bg-amber-500',
                'icon' => 'M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z',
            ],
            [
                'label' => 'Tersedia di Garasi',
                'value' => $garasi,
                'note' => $persen($garasi) . '% dari armada',
                'bg' => 'bg-emerald-500',
                'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
            ],
            [
                'label' => 'Total SPK',
                'value' => $totalSpkCount,
                'note' => 'transaksi tercatat',
                'bg' => 'bg-blue-600',
                'icon' =>
                    'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
            ],
        ];
    @endphp

    <div class="space-y-5 sm:space-y-6 pb-12 md:pb-0">

        <!-- 1. KPI -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">
            @foreach ($kpis as $kpi)
                <div class="{{ $card }} p-5 flex items-center gap-4">
                    <div
                        class="w-12 h-12 rounded-xl {{ $kpi['bg'] }} text-white flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $kpi['icon'] }}" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <div class="text-[13px] text-slate-500 truncate">{{ $kpi['label'] }}</div>
                        <div class="text-2xl font-semibold tracking-tight text-slate-900 tabular-nums leading-tight">
                            {{ $kpi['value'] }}</div>
                        <div class="text-xs text-slate-400 mt-0.5 truncate">{{ $kpi['note'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- 2. GRAFIK + SPK TERBARU -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-5">

            <!-- Grafik -->
            <div class="lg:col-span-7 {{ $card }} p-5 sm:p-6">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Tren Penyewaan</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Jumlah SPK berdasarkan tanggal mulai sewa</p>
                    </div>
                </div>

                @if ($n > 1)
                    <div class="mt-4">
                        <svg viewBox="0 0 {{ $W }} {{ $H }}" class="w-full h-auto" role="img"
                            aria-label="Grafik tren penyewaan">
                            <defs>
                                <linearGradient id="areaFill" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#dc2626" stop-opacity="0.18" />
                                    <stop offset="100%" stop-color="#dc2626" stop-opacity="0" />
                                </linearGradient>
                            </defs>

                            {{-- Garis grid & label sumbu Y --}}
                            @for ($g = 0; $g <= 4; $g++)
                                @php $gy = $py($step * $g); @endphp
                                <line x1="{{ $pl }}" x2="{{ $W - $pr }}" y1="{{ $gy }}"
                                    y2="{{ $gy }}" stroke="#f1f5f9" stroke-width="1" />
                                <text x="{{ $pl - 8 }}" y="{{ $gy + 4 }}" text-anchor="end" font-size="11"
                                    fill="#94a3b8">{{ $step * $g }}</text>
                            @endfor

                            <path d="{{ $area }}" fill="url(#areaFill)" />
                            <path d="{{ $line }}" fill="none" stroke="#dc2626" stroke-width="2.25"
                                stroke-linecap="round" stroke-linejoin="round" />

                            {{-- Titik terakhir --}}
                            <circle cx="{{ $px($n - 1) }}" cy="{{ $py($values[$n - 1]) }}" r="4.5" fill="#fff"
                                stroke="#dc2626" stroke-width="2.25" />

                            {{-- Label sumbu X --}}
                            @foreach ($labels as $i => $lb)
                                @if ($i % $labelEvery === 0)
                                    <text x="{{ $px($i) }}" y="{{ $H - 8 }}" text-anchor="middle"
                                        font-size="11" fill="#94a3b8">{{ $lb }}</text>
                                @endif
                            @endforeach
                        </svg>
                    </div>
                @else
                    <div class="mt-4 h-56 flex flex-col items-center justify-center text-center">
                        <div class="text-sm font-medium text-slate-700">Belum cukup data untuk grafik</div>
                        <p class="text-[13px] text-slate-500 mt-1">Grafik muncul setelah ada SPK di lebih dari satu tanggal.
                        </p>
                    </div>
                @endif
            </div>

            <!-- SPK terbaru -->
            <div class="lg:col-span-5 {{ $card }} p-5 sm:p-6 flex flex-col">
                <div class="flex items-center justify-between gap-3">
                    <h3 class="text-sm font-semibold text-slate-900">SPK Terbaru</h3>
                    <a href="{{ route('spk.index') }}"
                        class="text-[13px] font-medium text-red-600 hover:text-red-700 rounded focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/60">Lihat
                        semua</a>
                </div>

                <ul class="mt-3 divide-y divide-slate-100 flex-1">
                    @forelse ($spkList->take(5) as $spk)
                        @php
                            $nama = $spk->penyewa->nama ?? 'Sewa Umum';
                            $status = $spk->status ?? 'Proses';
                            $pill = $isAktif($spk)
                                ? 'bg-emerald-50 text-emerald-700'
                                : ($isSelesai($spk)
                                    ? 'bg-slate-100 text-slate-600'
                                    : 'bg-amber-50 text-amber-700');
                        @endphp
                        <li class="flex items-center gap-3 py-3">
                            <span
                                class="w-10 h-10 rounded-full bg-slate-100 text-slate-600 text-sm font-medium flex items-center justify-center shrink-0">
                                {{ strtoupper(mb_substr($nama, 0, 1)) }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="text-[13px] font-medium text-slate-900 truncate">{{ $nama }}</div>
                                <div class="text-xs text-slate-500 truncate">
                                    {{ $spk->mobil->merk_tipe ?? '-' }} &middot; {{ $spk->mobil->plat_nomor ?? '-' }}
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <div class="text-xs text-slate-500 mb-1">
                                    {{ isset($spk->tgl_mulai) ? date('d M Y', strtotime($spk->tgl_mulai)) : '-' }}</div>
                                <span
                                    class="inline-block px-2 py-0.5 rounded-full text-[11px] font-medium {{ $pill }}">
                                    {{ $isAktif($spk) ? 'Sedang Disewa' : $status }}
                                </span>
                            </div>
                        </li>
                    @empty
                        <li class="py-12 text-center">
                            <div class="text-sm font-medium text-slate-700">Belum ada transaksi SPK</div>
                            <p class="text-[13px] text-slate-500 mt-1">Transaksi yang dibuat akan muncul di sini.</p>
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>

        <!-- 3. BARIS BAWAH: 3 KARTU -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-5">

            <!-- Keterisian armada -->
            <div class="{{ $card }} p-5 sm:p-6">
                <h3 class="text-sm font-semibold text-slate-900">Keterisian Armada</h3>
                <div class="mt-5 flex items-center gap-5">
                    <div class="relative w-32 h-32 shrink-0" role="img"
                        aria-label="Keterisian armada {{ $pct }} persen">
                        <svg viewBox="0 0 120 120" class="w-full h-full -rotate-90">
                            <circle cx="60" cy="60" r="{{ $R }}" fill="none" stroke="#f1f5f9"
                                stroke-width="12" />
                            @foreach ($occupancySegs as $seg)
                                <circle cx="60" cy="60" r="{{ $R }}" fill="none"
                                    stroke="{{ $seg['color'] }}" stroke-width="12" stroke-dasharray="{{ $seg['dash'] }}"
                                    stroke-dashoffset="{{ $seg['offset'] }}" />
                            @endforeach
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span
                                class="text-2xl font-semibold tracking-tight text-slate-900 tabular-nums">{{ rtrim(rtrim(number_format($pct, 1), '0'), '.') }}%</span>
                            <span class="text-xs text-slate-500">terpakai</span>
                        </div>
                    </div>
                    <ul class="space-y-3 text-[13px] min-w-0">
                        <li>
                            <div class="flex items-center gap-2 text-slate-900 font-medium"><span
                                    class="w-2 h-2 rounded-full bg-red-600"></span>Disewa</div>
                            <div class="text-xs text-slate-500 ml-4">{{ $disewa }} unit</div>
                        </li>
                        <li>
                            <div class="flex items-center gap-2 text-slate-900 font-medium"><span
                                    class="w-2 h-2 rounded-full bg-red-300"></span>Ready garasi</div>
                            <div class="text-xs text-slate-500 ml-4">{{ $garasi }} unit</div>
                        </li>
                        @if ($maint > 0)
                            <li>
                                <div class="flex items-center gap-2 text-slate-900 font-medium"><span
                                        class="w-2 h-2 rounded-full bg-slate-200"></span>Perawatan</div>
                                <div class="text-xs text-slate-500 ml-4">{{ $maint }} unit</div>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>

            <!-- Status SPK -->
            <div class="{{ $card }} p-5 sm:p-6">
                <h3 class="text-sm font-semibold text-slate-900">Status SPK</h3>
                <div class="mt-5 flex items-center gap-5">
                    <div class="relative w-32 h-32 shrink-0" role="img" aria-label="Distribusi status SPK">
                        <svg viewBox="0 0 120 120" class="w-full h-full -rotate-90">
                            <circle cx="60" cy="60" r="{{ $R }}" fill="none"
                                stroke="#f1f5f9" stroke-width="12" />
                            @foreach ($statusSegs as $seg)
                                <circle cx="60" cy="60" r="{{ $R }}" fill="none"
                                    stroke="{{ $seg['color'] }}" stroke-width="12"
                                    stroke-dasharray="{{ $seg['dash'] }}" stroke-dashoffset="{{ $seg['offset'] }}" />
                            @endforeach
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span
                                class="text-2xl font-semibold tracking-tight text-slate-900 tabular-nums">{{ $spkList->count() }}</span>
                            <span class="text-xs text-slate-500">SPK</span>
                        </div>
                    </div>
                    <ul class="space-y-3 text-[13px] min-w-0">
                        <li class="flex items-center justify-between gap-4">
                            <span class="flex items-center gap-2 text-slate-600"><span
                                    class="w-2 h-2 rounded-full bg-emerald-500"></span>Disewa</span>
                            <span class="font-medium text-slate-900 tabular-nums">{{ $nAktif }}</span>
                        </li>
                        <li class="flex items-center justify-between gap-4">
                            <span class="flex items-center gap-2 text-slate-600"><span
                                    class="w-2 h-2 rounded-full bg-slate-400"></span>Selesai</span>
                            <span class="font-medium text-slate-900 tabular-nums">{{ $nSelesai }}</span>
                        </li>
                        <li class="flex items-center justify-between gap-4">
                            <span class="flex items-center gap-2 text-slate-600"><span
                                    class="w-2 h-2 rounded-full bg-amber-500"></span>Proses</span>
                            <span class="font-medium text-slate-900 tabular-nums">{{ $nLain }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Mobil paling sering disewa -->
            <div class="{{ $card }} p-5 sm:p-6">
                <h3 class="text-sm font-semibold text-slate-900">Mobil Paling Sering Disewa</h3>
                <ul class="mt-5 space-y-4">
                    @forelse ($top as $nama => $jumlah)
                        <li class="flex items-center gap-3">
                            <span
                                class="w-6 h-6 rounded-md bg-slate-100 text-slate-600 text-xs font-medium flex items-center justify-center shrink-0">{{ $loop->iteration }}</span>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-3 text-[13px]">
                                    <span class="font-medium text-slate-900 truncate">{{ $nama }}</span>
                                    <span class="text-slate-500 tabular-nums">{{ $jumlah }}x</span>
                                </div>
                                <div class="mt-1.5 h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-red-600"
                                        style="width: {{ round(($jumlah / $topMax) * 100) }}%"></div>
                                </div>
                            </div>
                        </li>
                    @empty
                        <li class="py-8 text-center text-[13px] text-slate-500">Belum ada data penyewaan.</li>
                    @endforelse
                </ul>
            </div>
        </div>

    </div>
@endsection
