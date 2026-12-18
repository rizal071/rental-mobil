@php
    // Semua route lama tetap dipakai, hanya dikelompokkan agar lebih rapi.
    $menuGroups = [
        'Overview' => [
            [
                'label' => 'Dashboard',
                'href' => route('dashboard'),
                'active' => request()->routeIs('dashboard'),
                'icon' =>
                    'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z',
            ],
        ],
        'Reservasi' => [
            [
                'label' => 'Reservasi Mobil',
                'href' => route('spk.index'),
                'active' => request()->routeIs('spk.*'),
                'icon' =>
                    'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
            ],
        ],
        'Data Master' => [
            [
                'label' => 'Mobil',
                'href' => route('mobil.index'),
                'active' => request()->routeIs('mobil.*'),
                'icon' => 'M5 17h14M3 13l2-6h14l2 6v4H3zM7 17v2M17 17v2',
            ],
            [
                'label' => 'Penyewa',
                'href' => route('penyewa.index'),
                'active' => request()->routeIs('penyewa.*'),
                'icon' =>
                    'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z',
            ],
        ],
        'Konten' => [
            [
                'label' => 'Kelola Berita',
                'href' => route('admin.berita.index'),
                'active' => request()->routeIs('admin.berita.*'),
                'icon' =>
                    'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z',
            ],
        ],

        'Laporan' => [
            [
                'label' => 'Laporan Keuangan',
                'href' => route('laporan.index'),
                'active' => request()->routeIs('laporan.*'),
                'icon' =>
                    'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
            ],
        ],
    ];
@endphp

<aside class="hidden md:flex w-60 bg-white border-r border-slate-200/70 flex-col shrink-0 h-screen sticky top-0">

    <!-- Brand -->
    <div class="flex items-center gap-3 px-5 h-16 border-b border-slate-100 shrink-0">
        <div
            class="w-8 h-8 rounded-lg bg-blue-600 text-white flex items-center justify-center shadow-md shadow-blue-600/25">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14M3 13l2-6h14l2 6v4H3zM7 17v2M17 17v2" />
            </svg>
        </div>
        <div class="leading-tight">
            <div class="font-bold text-slate-900 text-[15px] tracking-tight">Acropolis<span
                    class="text-blue-600">.Admin</span></div>
            <div class="text-[10px] text-slate-400 font-medium">Rental Management</div>
        </div>
    </div>

    <!-- Navigasi (bisa di-scroll kalau menu bertambah) -->
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-5">
        @foreach ($menuGroups as $groupName => $items)
            <div>
                <div class="px-3 mb-1.5 text-[11px] font-medium text-slate-400">{{ $groupName }}</div>
                <div class="space-y-1">
                    @foreach ($items as $item)
                        <a href="{{ $item['href'] }}"
                            class="group flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-all duration-150
                                {{ $item['active']
                                    ? 'bg-blue-600 text-white shadow-md shadow-blue-600/25'
                                    : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            <svg class="w-4 h-4 shrink-0 {{ $item['active'] ? 'text-white' : 'text-slate-400 group-hover:text-slate-700' }}"
                                fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                            </svg>
                            <span class="truncate">{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </nav>

    <!-- Kartu website publik -->
    <div class="p-3 border-t border-slate-100 shrink-0">
        <div
            class="relative overflow-hidden rounded-xl bg-gradient-to-br from-blue-500 to-blue-700 p-3.5 text-white shadow-lg shadow-blue-600/20">
            <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full bg-white/10"></div>
            <div class="absolute -right-2 -bottom-8 w-20 h-20 rounded-full bg-white/10"></div>
            <div class="relative space-y-1.5">
                <h4 class="font-semibold text-[13px]">Rental Acropolis</h4>
                <p class="text-[10.5px] text-red-100 leading-snug">Cibinong, Bogor • Sistem SPK & Database Penyewa</p>
                <a href="{{ route('home') }}" target="_blank"
                    class="inline-flex items-center gap-1.5 mt-1 bg-white text-blue-600 text-[11px] font-semibold px-2.5 py-1 rounded-md hover:bg-red-50 transition">
                    Buka Website Publik
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</aside>
