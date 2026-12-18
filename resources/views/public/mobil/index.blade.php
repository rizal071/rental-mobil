@extends('public.layouts.main')

@section('title', 'Katalog Armada Mobil — Acropolis Rental')

@section('content')
    <div class="bg-slate-50/60 min-h-screen pt-24 sm:pt-28 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- HEADER SEKSI -->
            <div class="max-w-2xl space-y-2">
                <span
                    class="px-2.5 py-1 bg-slate-900 text-white text-[10px] font-bold rounded-md tracking-wider uppercase inline-block">
                    Acropolis Fleet
                </span>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                    Pilihan Armada Kendaraan
                </h1>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Setiap unit dijaga dalam kondisi prima, bersih, dan siap menunjang mobilitas Anda.
                </p>
            </div>

            <!-- CARI BERDASARKAN TANGGAL -->
            <form method="GET" action="{{ route('katalog.mobil') }}"
                class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 shadow-sm">
                @if ($errors->any())
                    <p class="mb-3 text-xs font-medium text-rose-600">{{ $errors->first() }}</p>
                @endif
                <div class="grid grid-cols-1 sm:grid-cols-[1fr_1fr_auto] gap-3 items-end">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 uppercase mb-1.5">Mulai Sewa</label>
                        <input type="datetime-local" name="tgl_mulai" value="{{ request('tgl_mulai') }}" required
                            class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 uppercase mb-1.5">Selesai / Pulang</label>
                        <input type="datetime-local" name="tgl_selesai" value="{{ request('tgl_selesai') }}" required
                            class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit"
                            class="px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl transition">
                            Cari Armada
                        </button>
                        @if ($filter)
                            <a href="{{ route('katalog.mobil') }}"
                                class="px-4 py-3 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs rounded-xl transition">Reset</a>
                        @endif
                    </div>
                </div>
                @if ($filter)
                    <p class="mt-3 text-[11px] text-slate-500">
                        Menampilkan {{ $mobils->count() }} mobil yang tersedia pada tanggal tersebut.
                    </p>
                @endif
            </form>

            <!-- KATALOG GRID MOBIL -->
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                @forelse($mobils as $mobil)
                    @php
                        $urlSewa = $filter
                            ? route('public.form-minat', [
                                'mobil_id' => $mobil->id,
                                'tgl_mulai' => request('tgl_mulai'),
                                'tgl_selesai' => request('tgl_selesai'),
                            ])
                            : null;
                    @endphp

                    <!-- CARD UTAMA -->
                    <div
                        class="bg-white rounded-2xl md:rounded-3xl border border-slate-200/80 p-4 shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between group">

                        <div class="flex flex-row md:flex-col items-center md:items-stretch gap-4 md:gap-3">

                            <!-- FOTO MOBIL -->
                            <div
                                class="relative w-28 h-28 sm:w-32 sm:h-32 md:w-full md:h-40 bg-slate-100 rounded-xl md:rounded-2xl overflow-hidden shrink-0">
                                @if ($mobil->foto_mobil)
                                    <img src="{{ asset($mobil->foto_mobil) }}" alt="{{ $mobil->merk_tipe }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div
                                        class="w-full h-full flex flex-col items-center justify-center text-slate-400 bg-slate-50">
                                        <svg class="w-6 h-6 stroke-current mb-1 opacity-40" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M8 16l2.879-2.879a3 3 0 014.242 0L18 16m-5-8h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span class="text-[9px] font-medium text-slate-400">No Photo</span>
                                    </div>
                                @endif

                                @if ($filter)
                                    <span
                                        class="absolute top-2 left-2 px-2 py-0.5 bg-emerald-600 text-white text-[9px] font-bold rounded-md">
                                        Tersedia
                                    </span>
                                @endif
                            </div>

                            <!-- INFO KENDARAAN & HARGA -->
                            <div class="flex-1 min-w-0 space-y-1.5 md:space-y-3">
                                <div>
                                    <h3
                                        class="text-xs sm:text-sm font-extrabold text-slate-900 group-hover:text-blue-600 transition-colors line-clamp-1">
                                        {{ $mobil->merk_tipe }}
                                    </h3>
                                    <p class="text-[10px] sm:text-[11px] text-slate-400 font-medium">
                                        Plat: <span class="text-slate-700 font-semibold">{{ $mobil->plat_nomor }}</span>
                                    </p>
                                </div>

                                <!-- Harga (desktop) -->
                                <div class="space-y-1 bg-slate-50 p-2 rounded-xl border border-slate-100 hidden md:block">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="text-[10px] font-semibold text-slate-500">Jabodetabek</span>
                                        <span class="font-extrabold text-slate-900">
                                            Rp {{ number_format($mobil->harga_jabodetabek, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <div
                                        class="flex items-center justify-between text-xs pt-1 border-t border-slate-200/50">
                                        <span class="text-[10px] font-semibold text-blue-600">Luar Kota</span>
                                        <span class="font-extrabold text-blue-600">
                                            Rp {{ number_format($mobil->harga_luar_jabodetabek, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Harga singkat (HP) -->
                                <div class="md:hidden block text-xs font-extrabold text-slate-900">
                                    Rp {{ number_format($mobil->harga_jabodetabek, 0, ',', '.') }}<span
                                        class="text-[9px] font-normal text-slate-400">/hr</span>
                                </div>

                                <!-- Tombol (HP) -->
                                <div class="md:hidden pt-1">
                                    @if ($filter)
                                        <a href="{{ $urlSewa }}"
                                            class="inline-flex items-center justify-center px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[10px] rounded-lg shadow-sm">
                                            Pilih & Pesan
                                        </a>
                                    @else
                                        <span
                                            class="inline-flex items-center justify-center px-3 py-1.5 bg-slate-200 text-slate-500 font-bold text-[10px] rounded-lg">
                                            Pilih tanggal dulu
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Tombol (desktop) -->
                        <div class="hidden md:block pt-4 mt-4 border-t border-slate-100">
                            @if ($filter)
                                <a href="{{ $urlSewa }}"
                                    class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-bold text-xs rounded-xl shadow-sm transition flex items-center justify-center">
                                    Pilih & Pesan
                                </a>
                            @else
                                <div
                                    class="w-full py-2.5 bg-slate-100 text-slate-400 font-bold text-xs rounded-xl text-center">
                                    Isi tanggal sewa di atas dulu
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center bg-white rounded-2xl border border-slate-200 p-6">
                        <p class="text-xs font-bold text-slate-700">
                            {{ $filter ? 'Tidak Ada Mobil Tersedia' : 'Belum Ada Unit Armada' }}</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">
                            {{ $filter ? 'Coba ubah tanggal sewa Anda.' : 'Saat ini belum ada armada mobil yang dipublikasikan.' }}
                        </p>
                    </div>
                @endforelse
            </div>

            <!-- PAGINASI (hanya saat tanpa filter tanggal) -->
            @if (method_exists($mobils, 'links'))
                <div class="pt-2">
                    {{ $mobils->links() }}
                </div>
            @endif

        </div>
    </div>
@endsection
