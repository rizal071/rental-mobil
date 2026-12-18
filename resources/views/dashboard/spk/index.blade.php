@extends('dashboard.layouts.main')

@section('title', 'Reservasi — Admin Rental Acropolis')

@section('content')
    @php
        use Carbon\Carbon;

        Carbon::setLocale('id');

        $inp =
            'w-full text-xs bg-white border border-slate-200 rounded-lg px-3 py-2 text-slate-800 focus:outline-none focus:border-slate-400 focus:ring-1 focus:ring-slate-300';
        $lbl = 'block text-xs font-medium text-slate-600 mb-1';

        $colW = 72; // lebar 1 hari (px)
        $currentMonth = request('bulan', date('Y-m'));
        $monthStart = Carbon::parse($currentMonth . '-01')->startOfDay();
        $daysInMonth = $monthStart->daysInMonth;
        $monthEnd = $monthStart->copy()->addDays($daysInMonth);
        $prevMonth = $monthStart->copy()->subMonth()->format('Y-m');
        $nextMonth = $monthStart->copy()->addMonth()->format('Y-m');

        $dates = [];
        for ($d = 0; $d < $daysInMonth; $d++) {
            $dates[] = $monthStart->copy()->addDays($d);
        }

        $spks = collect($allSpks ?? []);
        $servisAll = collect($allServis ?? []);
        $now = Carbon::now();
        $today = Carbon::today();

        $statActive = $spks->filter(fn($s) => Carbon::parse(data_get($s, 'tgl_selesai'))->gte($now))->count();
        $statPending = $spks->filter(fn($s) => data_get($s, 'status_pembayaran') === 'Belum Bayar')->count();
        $statCheckin = $spks->filter(fn($s) => Carbon::parse(data_get($s, 'tgl_mulai'))->isSameDay($today))->count();
        $statCheckout = $spks->filter(fn($s) => Carbon::parse(data_get($s, 'tgl_selesai'))->isSameDay($today))->count();

        $namaBulan = [
            1 => 'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember',
        ];
        $bulanLabel = $namaBulan[$monthStart->month];
        $judulBulan = $bulanLabel . ' ' . $monthStart->year;

        $mobilMap = collect($mobils ?? [])->keyBy('id');
        $exportRows = $spks
            ->filter(function ($s) use ($monthStart, $monthEnd) {
                return Carbon::parse(data_get($s, 'tgl_selesai'))->gte($monthStart) &&
                    Carbon::parse(data_get($s, 'tgl_mulai'))->lt($monthEnd);
            })
            ->sortBy(fn($s) => data_get($s, 'tgl_mulai'))
            ->map(function ($s) use ($mobilMap) {
                $m = $mobilMap->get(data_get($s, 'mobil_id'));
                return [
                    data_get($s, 'nomor_spk'),
                    data_get($s, 'penyewa.nama'),
                    $m ? $m->merk_tipe : data_get($s, 'mobil.merk_tipe'),
                    $m ? $m->plat_nomor : data_get($s, 'mobil.plat_nomor'),
                    data_get($s, 'tujuan_kota'),
                    Carbon::parse(data_get($s, 'tgl_mulai'))->format('d/m/Y H:i'),
                    Carbon::parse(data_get($s, 'tgl_selesai'))->format('d/m/Y H:i'),
                    (float) data_get($s, 'total_biaya', 0),
                    data_get($s, 'status_pembayaran'),
                ];
            })
            ->values();

        $todayInMonth = $today->gte($monthStart) && $today->lt($monthEnd);
        $todayLeft = $todayInMonth ? ($today->day - 1) * $colW : 0;
    @endphp

    <style>
        .fc-bar-draft {
            opacity: .8;
            border-style: dashed;
            border-width: 2px;
            border-color: #fff;
        }

        .fc-scroll::-webkit-scrollbar {
            height: 10px;
        }

        .fc-scroll::-webkit-scrollbar-thumb {
            background: #94a3b8;
            border-radius: 9999px;
        }

        .fc-scroll::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        .fc-track {
            cursor: crosshair;
            user-select: none;
        }

        .fc-bar-blue {
            background: #3b6fe0;
            border-color: #3b6fe0;
        }

        .fc-bar-green {
            background: #1f9d6b;
            border-color: #1f9d6b;
        }

        .fc-bar-orange {
            background: #e08a1e;
            border-color: #e08a1e;
        }

        .fc-bar-servis {
            background: repeating-linear-gradient(45deg, #64748b, #64748b 8px, #94a3b8 8px, #94a3b8 16px);
            border-color: #64748b;
        }
    </style>

    <div class="space-y-5">

        @if (session('success'))
            <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-lg text-emerald-800 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-3 bg-red-50 border border-red-200 rounded-lg text-red-800 text-sm font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- HEADER -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="18" rx="2" />
                    <path d="M16 2v4M8 2v4M3 10h18" />
                </svg>
                <h1 class="text-xl font-semibold text-slate-900">Reservasi</h1>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <button type="button" onclick="exportSpk()"
                    class="inline-flex items-center gap-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-medium px-3 py-1.5 rounded-lg transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v11m0 0l-4-4m4 4l4-4M4 19h16" />
                    </svg>
                    Ekspor SPK
                </button>
                <button type="button" onclick="openServisModal()"
                    class="inline-flex items-center gap-1.5 bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-medium px-3.5 py-2 rounded-lg transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M14.7 6.3a4 4 0 00-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 005.4-5.4l-2.4 2.4-2.1-.6-.6-2.1 2.1-2.7z" />
                    </svg>
                    Tambah Servis
                </button>
                <button type="button" onclick="openCreateModal()"
                    class="inline-flex items-center gap-1.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-medium px-3.5 py-2 rounded-lg transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    Tambah Reservasi Baru
                </button>
            </div>
        </div>

        <!-- KARTU STATISTIK -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ([['Aktif', $statActive, 'M3 4h18v18H3zM16 2v4M8 2v4M3 10h18'], ['Belum Bayar', $statPending, 'M12 6v6l4 2M12 22a10 10 0 100-20 10 10 0 000 20z'], ['Check-in Hari Ini', $statCheckin, 'M3 4h18v18H3zM16 2v4M8 2v4M3 10h18'], ['Check-out Hari Ini', $statCheckout, 'M3 4h18v18H3zM16 2v4M8 2v4M3 10h18']] as [$label, $value, $icon])
                <div class="bg-white border border-slate-200 rounded-lg px-4 py-3">
                    <div class="flex items-center gap-2 text-xs text-slate-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path d="{{ $icon }}" />
                        </svg>
                        {{ $label }}
                    </div>
                    <div class="text-lg font-semibold text-slate-900 mt-0.5">{{ $value }}</div>
                </div>
            @endforeach
        </div>

        <!-- NAVIGASI BULAN -->
        <div class="flex items-center gap-3">
            <a href="?bulan={{ $prevMonth }}"
                class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M15 18l-6-6 6-6" />
                </svg>
            </a>
            <a id="btn-today" href="?bulan={{ date('Y-m') }}"
                class="h-8 px-3 flex items-center rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-xs font-medium text-slate-800">
                Hari Ini
            </a>
            <a href="?bulan={{ $nextMonth }}"
                class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M9 18l6-6-6-6" />
                </svg>
            </a>
            <h2 class="text-base font-semibold text-slate-900 ml-1">{{ $judulBulan }}</h2>
        </div>

        <!-- KALENDER ARMADA -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="flex items-center justify-between px-5 py-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <path d="M16 2v4M8 2v4M3 10h18" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900 leading-tight">Kalender Armada</h3>
                        <p class="text-xs text-slate-500">{{ $judulBulan }} • Seret di kalender untuk membuat reservasi
                        </p>
                    </div>
                </div>
                <button type="button" onclick="openCreateModal()"
                    class="inline-flex items-center gap-2 border border-slate-200 bg-white hover:bg-slate-50 text-slate-800 text-xs font-medium px-3 py-1.5 rounded-lg transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    Tambah Reservasi
                </button>
            </div>

            <div id="fc-scroll" data-today="{{ $todayInMonth ? $today->day - 1 : -1 }}"
                class="fc-scroll overflow-x-auto border-t border-slate-100">
                <div style="min-width: {{ 220 + $daysInMonth * $colW }}px;">

                    <!-- Header tanggal -->
                    <div class="flex bg-slate-50/80 border-b border-slate-200/70" style="height: 52px;">
                        <div
                            class="sticky left-0 z-30 bg-slate-50 w-[220px] shrink-0 flex items-center gap-2 px-5 text-xs font-semibold text-slate-700">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path d="M5 17h14M3 13l2-6h14l2 6v4H3zM7 17v2M17 17v2" />
                            </svg>
                            Kendaraan
                        </div>
                        <div class="flex">
                            @foreach ($dates as $date)
                                <div class="flex flex-col items-center justify-center shrink-0 {{ $date->isToday() ? 'bg-blue-50' : '' }}"
                                    style="width: {{ $colW }}px;">
                                    <span
                                        class="text-xs font-semibold {{ $date->isToday() ? 'text-blue-600' : 'text-slate-800' }}">{{ $date->translatedFormat('j M') }}</span>
                                    <span
                                        class="text-[11px] mt-0.5 {{ $date->isToday() ? 'text-blue-500' : 'text-slate-500' }}">{{ $date->translatedFormat('D') }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Baris kendaraan -->
                    @forelse ($mobils ?? [] as $mobil)
                        @php
                            $mobilSpks = $spks->filter(fn($s) => data_get($s, 'mobil_id') == $mobil->id);
                            $mobilServis = $servisAll->filter(fn($sv) => data_get($sv, 'mobil_id') == $mobil->id);
                        @endphp
                        <div class="flex border-b border-slate-100 {{ $loop->even ? 'bg-slate-50/50' : 'bg-white' }}"
                            style="height: 76px;">
                            <div
                                class="sticky left-0 z-20 w-[220px] shrink-0 px-5 flex flex-col justify-center {{ $loop->even ? 'bg-slate-50' : 'bg-white' }}">
                                <div class="font-semibold text-slate-900 text-[13px] leading-tight">
                                    {{ $mobil->merk_tipe }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">{{ $mobil->plat_nomor }}</div>
                            </div>

                            <!-- Track -->
                            <div class="fc-track relative shrink-0" data-mobil="{{ $mobil->id }}"
                                style="width: {{ $daysInMonth * $colW }}px;
                                       background-image: linear-gradient(to right, #eef1f5 1px, transparent 1px);
                                       background-size: {{ $colW }}px 100%;">

                                @if ($todayInMonth)
                                    <div class="absolute top-0 bottom-0 bg-blue-50/50 pointer-events-none"
                                        style="left: {{ $todayLeft }}px; width: {{ $colW }}px;"></div>
                                @endif

                                <div class="fc-sel absolute top-2 bottom-2 rounded-lg bg-slate-900/5 border border-dashed border-slate-400 pointer-events-none"
                                    style="display:none;"></div>

                                {{-- Bar reservasi --}}
                                @foreach ($mobilSpks as $spk)
                                    @php
                                        $s = Carbon::parse(data_get($spk, 'tgl_mulai'));
                                        $e = Carbon::parse(data_get($spk, 'tgl_selesai'));
                                    @endphp
                                    @continue($e->lt($monthStart) || $s->gte($monthEnd))
                                    @php
                                        $startDays = max(0, ($s->timestamp - $monthStart->timestamp) / 86400);
                                        $endDays = min($daysInMonth, ($e->timestamp - $monthStart->timestamp) / 86400);
                                        $left = $startDays * $colW;
                                        $width = max(($endDays - $startDays) * $colW, 64);

                                        $pay = data_get($spk, 'status_pembayaran');
                                        $barClass = match ($pay) {
                                            'Lunas' => 'fc-bar-green',
                                            'Belum Bayar' => 'fc-bar-orange',
                                            default => 'fc-bar-blue',
                                        };
                                        $nama = data_get($spk, 'penyewa.nama', 'Penyewa');
                                        $nomor = data_get($spk, 'nomor_spk', '');
                                    @endphp

                                    <div onclick='openActionModal(@json($spk))'
                                        class="fc-bar {{ data_get($spk, 'status') !== 'Terkonfirmasi' ? 'fc-bar-draft' : '' }} {{ $barClass }} absolute flex items-center justify-between text-white rounded-md border cursor-pointer hover:brightness-110 transition"
                                        style="top: 18px; height: 40px; left: {{ $left }}px; width: {{ $width }}px; padding: 0 10px;"
                                        title="Klik untuk kelola SPK: {{ $nomor }}">
                                        <div class="min-w-0">
                                            <div class="text-xs font-semibold leading-tight truncate">{{ $nama }}
                                            </div>
                                            <div class="text-[10px] text-white/90 truncate">
                                                {{ $nomor }}

                                                @if (data_get($spk, 'dengan_supir'))
                                                    · Supir
                                                @endif

                                                @if (data_get($spk, 'status') !== 'Terkonfirmasi')
                                                    · {{ data_get($spk, 'status') }}
                                                @endif
                                            </div>
                                        </div>
                                        <svg class="w-3.5 h-3.5 shrink-0 ml-2" fill="currentColor" viewBox="0 0 24 24">
                                            <circle cx="12" cy="5" r="1.8" />
                                            <circle cx="12" cy="12" r="1.8" />
                                            <circle cx="12" cy="19" r="1.8" />
                                        </svg>
                                    </div>
                                @endforeach

                                {{-- Bar servis --}}
                                @foreach ($mobilServis as $sv)
                                    @php
                                        $ss = Carbon::parse(data_get($sv, 'tgl_mulai'));
                                        $se = Carbon::parse(data_get($sv, 'tgl_selesai'));
                                    @endphp
                                    @continue($se->lt($monthStart) || $ss->gte($monthEnd))
                                    @php
                                        $sStart = max(0, ($ss->timestamp - $monthStart->timestamp) / 86400);
                                        $sEnd = min($daysInMonth, ($se->timestamp - $monthStart->timestamp) / 86400);
                                    @endphp
                                    <div onclick="hapusServis({{ $sv->id }})"
                                        class="fc-bar fc-bar-servis absolute flex items-center text-white rounded-md border cursor-pointer hover:brightness-110 transition"
                                        style="top: 18px; height: 40px; left: {{ $sStart * $colW }}px; width: {{ max(($sEnd - $sStart) * $colW, 64) }}px; padding: 0 10px;"
                                        title="Servis: {{ $ss->translatedFormat('j M H:i') }} - {{ $se->translatedFormat('j M H:i') }} (klik untuk hapus)">
                                        <div class="min-w-0">
                                            <div class="text-xs font-semibold leading-tight truncate">Servis</div>
                                            <div class="text-[10px] text-white/90 truncate">{{ $sv->keterangan }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <div class="py-12 text-center text-slate-400 text-sm">Tidak ada data armada mobil yang tersedia.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Legend -->
            <div
                class="flex flex-wrap items-center gap-2 px-4 py-2.5 bg-slate-50/70 border-t border-slate-200 text-xs text-slate-600">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.8"
                    viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="18" rx="2" />
                    <path d="M16 2v4M8 2v4M3 10h18" />
                </svg>
                <span class="mr-auto">Keterangan Status Pembayaran & Survey</span>
                @foreach ([['Lunas', 'bg-emerald-600'], ['DP 50%', 'bg-blue-600'], ['Belum Bayar', 'bg-orange-500'], ['Servis', 'bg-slate-500'], ['Draft / Menunggu', 'bg-slate-400']] as [$t, $c])
                    <span class="inline-flex items-center gap-1.5 ml-3 text-xs text-slate-600">
                        <span class="w-2 h-2 rounded-full {{ $c }}"></span>{{ $t }}
                    </span>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Modal --}}
    @include('dashboard.spk.partials._modal-aksi')
    @include('dashboard.spk.partials._modal-buat')
    @include('dashboard.spk.partials._modal-edit')
    @include('dashboard.spk.partials._modal-servis')
    @include('dashboard.spk.partials._modal-confirm')

    {{-- Form tersembunyi untuk hapus servis --}}
    <form id="form_hapus_servis" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    @push('scripts')
        <script>
            window.RESERVASI = {
                col: {{ $colW }},
                days: {{ $daysInMonth }},
                monthStart: '{{ $monthStart->format('Y-m-d') }}',
                bulan: '{{ $bulanLabel }}',
                tahun: '{{ $monthStart->year }}',
                exportRows: @json($exportRows),
                tarif: @json(config('tarif')),
            };
        </script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.4.0/exceljs.min.js"></script>
        <script src="{{ asset('js/reservasi.js') }}?v={{ filemtime(public_path('js/reservasi.js')) }}"></script>
    @endpush
@endsection
