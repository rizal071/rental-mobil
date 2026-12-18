@extends('public.layouts.main')

@section('title', 'Rental Acropolis — Sewa Mobil Murah & Terpercaya')

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        .hero-swiper-container {
            position: absolute !important;
            inset: 0 !important;
            width: 100% !important;
            height: 100% !important;
        }

        .hero-swiper-container .swiper-slide {
            width: 100% !important;
            height: 100% !important;
        }

        .hero-swiper-container .swiper-slide img {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            transform: scale(1);
            transition: transform 6s ease;
        }

        .hero-swiper-container .swiper-slide-active img {
            transform: scale(1.08);
        }
    </style>
@endpush

@section('content')
    <div class="overflow-x-hidden bg-[#F8FAFC]">

        <!-- 1. HERO SECTION (Teks Rata Kiri & Background Full Width Slider) -->
        <section class="relative min-h-[85vh] w-full flex items-center pt-28 pb-28 bg-slate-950 text-white overflow-hidden">

            <!-- Background Slider Container -->
            <!-- Background Slider Container -->
            <div class="swiper hero-swiper-container z-0">
                <div class="swiper-wrapper">

                    <!-- Slide 1: Toyota Calya Merah (.png) -->
                    <div class="swiper-slide overflow-hidden">
                        <img src="{{ asset('images/hero/Calya.webp') }}" alt="Toyota Calya Merah" class="opacity-60">
                    </div>

                    <!-- Slide 2: Honda Brio Abu-abu (.png) -->
                    <div class="swiper-slide overflow-hidden">
                        <img src="{{ asset('images/hero/Brio.webp') }}" alt="Honda Brio Abu-abu" class="opacity-60">
                    </div>

                    <!-- Slide 3: Mobil Keluarga / Armada Utama (.png) -->
                    <div class="swiper-slide overflow-hidden">
                        <img src="{{ asset('images/hero/Sigra.webp') }}" alt="Rental Mobil Acropolis" class="opacity-60">
                    </div>

                </div>

                <!-- Overlay Gradien Gelap -->
                <div
                    class="absolute inset-0 bg-gradient-to-r from-slate-950/90 via-slate-900/60 to-transparent z-10 pointer-events-none">
                </div>
            </div>

            <!-- Hero Content Teks -->
            <div class="relative z-20 max-w-7xl mx-auto px-6 lg:px-12 w-full text-left my-auto">
                <div class="max-w-2xl space-y-6">

                    <h1
                        class="font-heading text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-tight text-white drop-shadow-lg">
                        Sewa Mobil <br>
                        <span class="text-blue-400">Rental Acropolis</span>
                    </h1>

                    <p class="text-slate-200 text-xs sm:text-sm md:text-base leading-relaxed font-normal drop-shadow">
                        Nikmati perjalanan yang nyaman dan aman bersama keluarga. Kami menyediakan berbagai pilihan mobil
                        keluarga yang bersih, terawat, dan siap menemani perjalanan Anda ke berbagai tujuan.
                    </p>

                    <div class="pt-2 flex items-center gap-3 sm:gap-4">
                        <a href="{{ route('katalog.mobil') }}"
                            class="px-6 py-3.5 bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs sm:text-sm rounded-xl shadow-lg shadow-blue-600/40 transition-all">
                            Lihat Semua Armada
                        </a>
                        <a href="{{ route('public.form-minat') }}"
                            class="px-6 py-3.5 bg-white/15 hover:bg-white/25 text-white font-bold text-xs sm:text-sm rounded-xl border border-white/20 backdrop-blur-md transition-all">
                            Form Sewa Mobil
                        </a>
                    </div>

                </div>
            </div>
        </section>

        <!-- 2. FILTER BOX (Melayang Di Tengah Perbatasan) -->
        <div class="relative z-30 max-w-6xl mx-auto px-6 -mt-12 md:-mt-14">
            <div
                class="bg-white rounded-2xl md:rounded-3xl border border-slate-200/80 p-5 md:p-6 shadow-xl shadow-slate-900/10">

                @if ($errors->any())
                    <div class="mb-4 p-3 bg-rose-50 border border-rose-200 rounded-xl text-rose-700 text-xs font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('katalog.mobil') }}" method="GET"
                    class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1.5">Tanggal & Jam Mulai</label>
                        <input type="datetime-local" id="tgl_mulai" name="tgl_mulai" value="{{ request('tgl_mulai') }}"
                            required
                            class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-800 focus:outline-none focus:border-blue-600 focus:bg-white transition">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1.5">Tanggal & Jam Selesai</label>
                        <input type="datetime-local" id="tgl_selesai" name="tgl_selesai"
                            value="{{ request('tgl_selesai') }}" required
                            class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-800 focus:outline-none focus:border-blue-600 focus:bg-white transition">
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="submit"
                            class="flex-1 py-3 bg-slate-900 hover:bg-blue-600 text-white font-semibold text-xs rounded-xl shadow transition-colors">
                            Cari Mobil Tersedia
                        </button>
                        @if (!empty($filter))
                            <a href="{{ route('katalog.mobil') }}"
                                class="py-3 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <script>
            (function() {
                const mulai = document.getElementById('tgl_mulai');
                const selesai = document.getElementById('tgl_selesai');
                const pad = n => String(n).padStart(2, '0');
                const fmt = d =>
                    `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;

                mulai.min = fmt(new Date());
                selesai.min = mulai.value || mulai.min;

                mulai.addEventListener('change', () => {
                    selesai.min = mulai.value;
                    if (selesai.value && selesai.value <= mulai.value) selesai.value = '';
                });
            })();
        </script>


        <!-- 3. KATALOG MOBIL -->
        <section class="pt-16 pb-24 bg-[#F8FAFC]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 space-y-8">

                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                    <div>
                        <span
                            class="px-2.5 py-1 bg-slate-900 text-white text-[10px] font-bold rounded-md tracking-wider uppercase inline-block">
                            {{ $filter ? 'Hasil Pencarian' : 'Armada Kami' }}
                        </span>
                        <h2 class="font-heading text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight mt-2">
                            {{ $filter ? 'Mobil Tersedia' : 'Katalog Mobil' }}
                        </h2>
                        <p class="text-xs text-slate-500 mt-1">
                            @if ($filter)
                                Tersedia untuk
                                <b
                                    class="text-slate-700">{{ \Carbon\Carbon::parse(request('tgl_mulai'))->translatedFormat('j M Y H:i') }}</b>
                                →
                                <b
                                    class="text-slate-700">{{ \Carbon\Carbon::parse(request('tgl_selesai'))->translatedFormat('j M Y H:i') }}</b>
                            @else
                                Pilih tanggal sewa di atas untuk melihat mobil yang tersedia dan memesan.
                            @endif
                        </p>
                    </div>
                </div>

                <!-- DAFTAR KATALOG -->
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
                                            Plat: <span
                                                class="text-slate-700 font-semibold">{{ $mobil->plat_nomor }}</span>
                                        </p>
                                    </div>

                                    <!-- Harga (desktop) -->
                                    <div
                                        class="space-y-1 bg-slate-50 p-2 rounded-xl border border-slate-100 hidden md:block">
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
                                                Sewa Sekarang
                                            </a>
                                        @else
                                            <a href="#tgl_mulai" onclick="document.getElementById('tgl_mulai').focus()"
                                                class="inline-flex items-center justify-center px-3 py-1.5 bg-slate-200 text-slate-500 font-bold text-[10px] rounded-lg">
                                                Pilih tanggal dulu
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Tombol (desktop) -->
                            <div class="hidden md:block pt-4 mt-4 border-t border-slate-100">
                                @if ($filter)
                                    <a href="{{ $urlSewa }}"
                                        class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-bold text-xs rounded-xl shadow-sm transition flex items-center justify-center">
                                        Sewa Sekarang
                                    </a>
                                @else
                                    <a href="#tgl_mulai" onclick="document.getElementById('tgl_mulai').focus()"
                                        class="w-full py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-500 font-bold text-xs rounded-xl transition flex items-center justify-center">
                                        Pilih tanggal dulu
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-12 text-center bg-white rounded-3xl border border-slate-200 p-6">
                            @if ($filter)
                                <p class="text-xs font-bold text-slate-700">Tidak Ada Mobil Tersedia</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">Semua unit sudah terpakai di tanggal tersebut.
                                    Coba ubah tanggal atau jam sewa.</p>
                                <a href="{{ route('katalog.mobil') }}"
                                    class="inline-block mt-3 px-4 py-2 bg-slate-900 text-white text-xs font-semibold rounded-xl">
                                    Reset Pencarian
                                </a>
                            @else
                                <p class="text-xs font-bold text-slate-700">Belum Ada Unit Armada</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">Saat ini belum ada armada mobil yang
                                    dipublikasikan.</p>
                            @endif
                        </div>
                    @endforelse
                </div>

                @if (!$filter && method_exists($mobils, 'links'))
                    <div>{{ $mobils->links() }}</div>
                @endif

            </div>
        </section>

        <!-- 4. BANNER PROMO & KEUNGGULAN -->
        <section class="pb-20 bg-[#F8FAFC]">
            <div class="max-w-7xl mx-auto px-6 lg:px-12">

                <div
                    class="relative rounded-3xl overflow-hidden shadow-2xl text-white bg-slate-950 border border-slate-800">

                    <!-- Background Image & Dark Overlay -->
                    <div class="absolute inset-0 z-0">
                        <img src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=1600&q=80"
                            alt="Adventure Banner" class="w-full h-full object-cover object-center opacity-30">
                        <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/90 to-slate-950/70">
                        </div>
                    </div>

                    <!-- Content Container -->
                    <div class="relative z-10 p-8 sm:p-10 md:p-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

                        <!-- Kiri: Penawaran Promo & CTA -->
                        <div class="lg:col-span-5 space-y-4 text-left">
                            <h2
                                class="font-heading text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-white leading-tight">
                                Perjalanan Aman & <br class="hidden sm:inline"> Nyaman Bergaransi
                            </h2>

                            <p class="text-slate-300 text-xs sm:text-sm font-normal max-w-md leading-relaxed">
                                Seluruh armada diinspeksi secara rutin sebelum disewakan demi keamanan Anda dan keluarga.
                            </p>

                            <div class="pt-2">
                                <a href="{{ route('public.form-minat') }}"
                                    class="inline-block bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs uppercase tracking-wider px-6 py-3.5 rounded-xl shadow-lg shadow-blue-600/30 transition-all duration-200">
                                    ISI FORM SEWA MOBIL
                                </a>
                            </div>
                        </div>

                        <!-- Kanan: 4 Fitur Utama -->
                        <div
                            class="lg:col-span-7 grid grid-cols-2 sm:grid-cols-4 gap-6 pt-6 lg:pt-0 border-t lg:border-t-0 border-slate-800">

                            <!-- Fitur 1 -->
                            <div class="space-y-2">
                                <div
                                    class="w-10 h-10 rounded-xl bg-blue-500/10 border border-blue-500/20 text-blue-400 flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <h4 class="font-bold text-white text-xs sm:text-sm">Tanpa Biaya Tersembunyi</h4>
                                <p class="text-[11px] text-slate-400 leading-relaxed">
                                    Harga transparan tanpa biaya siluman saat pengembalian.
                                </p>
                            </div>

                            <!-- Fitur 2 -->
                            <div class="space-y-2">
                                <div
                                    class="w-10 h-10 rounded-xl bg-blue-500/10 border border-blue-500/20 text-blue-400 flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                </div>
                                <h4 class="font-bold text-white text-xs sm:text-sm">Unit Terawat</h4>
                                <p class="text-[11px] text-slate-400 leading-relaxed">
                                    Servis rutin, mesin halus, dan kabin selalu wangi.
                                </p>
                            </div>

                            <!-- Fitur 3 -->
                            <div class="space-y-2">
                                <div
                                    class="w-10 h-10 rounded-xl bg-blue-500/10 border border-blue-500/20 text-blue-400 flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                </div>
                                <h4 class="font-bold text-white text-xs sm:text-sm">Surat SPK Resmi</h4>
                                <p class="text-[11px] text-slate-400 leading-relaxed">
                                    Penyewaan dilindungi Surat Perjanjian Kerja resmi.
                                </p>
                            </div>

                            <!-- Fitur 4 -->
                            <div class="space-y-2">
                                <div
                                    class="w-10 h-10 rounded-xl bg-blue-500/10 border border-blue-500/20 text-blue-400 flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <h4 class="font-bold text-white text-xs sm:text-sm">Proses Cepat</h4>
                                <p class="text-[11px] text-slate-400 leading-relaxed">
                                    Pengajuan sewa praktis langsung via WhatsApp.
                                </p>
                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </section>

        <!-- 5. SECTION TESTIMONI (3D Coverflow Slider) -->
        <section class="py-20 bg-slate-100/70 border-t border-slate-200/60 overflow-hidden">
            <div class="max-w-7xl mx-auto px-6 lg:px-12">

                <!-- Heading Section -->
                <div class="text-center max-w-2xl mx-auto mb-10">
                    <span class="text-xs font-bold text-blue-600 uppercase tracking-widest">Ulasan Pelanggan</span>
                    <h2 class="font-heading text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
                        Apa Kata Mereka Tentang Kami
                    </h2>
                    <p class="text-slate-500 text-xs sm:text-sm mt-2">
                        Pengalaman nyata pelanggan yang telah menyewa armada di Rental Acropolis
                    </p>
                </div>

                <!-- Slider Wrapper & Navigasi -->
                <div class="relative max-w-5xl mx-auto px-4 sm:px-12">

                    <!-- Tombol Panah Kiri -->
                    <button
                        class="testi-prev absolute left-0 top-1/2 -translate-y-1/2 z-30 w-10 h-10 rounded-full bg-white shadow-lg border border-slate-200 flex items-center justify-center text-slate-700 hover:text-blue-600 hover:scale-110 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>

                    <!-- Swiper Container Testimoni -->
                    <div class="swiper testimoni-swiper py-8">
                        <div class="swiper-wrapper">

                            <!-- Card Testimoni 1 -->
                            <div
                                class="swiper-slide w-[300px] sm:w-[360px] bg-white p-7 rounded-3xl border border-slate-200/80 shadow-xl transition-all">
                                <div class="flex items-center gap-1 text-amber-400 text-sm mb-4">
                                    ★★★★★
                                </div>
                                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed mb-6 italic">
                                    "Pelayanan sangat memuaskan! Mobil Avanza yang saya sewa sangat bersih, wangi, dan
                                    mesinnya halus banget. Pembuatan SPK-nya juga cepat tanpa ribet."
                                </p>
                                <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                                    <div
                                        class="w-10 h-10 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center text-sm">
                                        BS
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-slate-900 text-xs sm:text-sm">Budi Santoso</h4>
                                        <p class="text-[11px] text-slate-400">Penyewa Avanza Veloz • Jakarta</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Testimoni 2 -->
                            <div
                                class="swiper-slide w-[300px] sm:w-[360px] bg-white p-7 rounded-3xl border border-slate-200/80 shadow-xl transition-all">
                                <div class="flex items-center gap-1 text-amber-400 text-sm mb-4">
                                    ★★★★★
                                </div>
                                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed mb-6 italic">
                                    "Sangat membantu untuk keperluan dinas kantor selama 3 hari di luar kota. Harga sewa
                                    sangat transparan, tidak ada biaya siluman saat pengembalian."
                                </p>
                                <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                                    <div
                                        class="w-10 h-10 rounded-full bg-emerald-600 text-white font-bold flex items-center justify-center text-sm">
                                        SR
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-slate-900 text-xs sm:text-sm">Siti Rahmawati</h4>
                                        <p class="text-[11px] text-slate-400">Penyewa Innova Reborn • Bandung</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Testimoni 3 -->
                            <div
                                class="swiper-slide w-[300px] sm:w-[360px] bg-white p-7 rounded-3xl border border-slate-200/80 shadow-xl transition-all">
                                <div class="flex items-center gap-1 text-amber-400 text-sm mb-4">
                                    ★★★★★
                                </div>
                                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed mb-6 italic">
                                    "Rental mobil paling recommended! Admin fast respon di WhatsApp, unit Xpander-nya
                                    betul-betul terawat. Next time bakal langganan lagi di sini."
                                </p>
                                <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                                    <div
                                        class="w-10 h-10 rounded-full bg-indigo-600 text-white font-bold flex items-center justify-center text-sm">
                                        AF
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-slate-900 text-xs sm:text-sm">Ahmad Fauzi</h4>
                                        <p class="text-[11px] text-slate-400">Penyewa Xpander • Surabaya</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Tombol Panah Kanan -->
                    <button
                        class="testi-next absolute right-0 top-1/2 -translate-y-1/2 z-30 w-10 h-10 rounded-full bg-white shadow-lg border border-slate-200 flex items-center justify-center text-slate-700 hover:text-blue-600 hover:scale-110 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>

                </div>

            </div>
        </section>

    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Swiper Hero Background
            new Swiper('.hero-swiper-container', {
                loop: true,
                effect: 'fade',
                fadeEffect: {
                    crossFade: true
                },
                autoplay: {
                    delay: 4000,
                    disableOnInteraction: false,
                },
                speed: 1200,
            });

            // Swiper Testimoni
            new Swiper('.testimoni-swiper', {
                loop: true,
                centeredSlides: true,
                slidesPerView: 'auto',
                spaceBetween: 20,
                navigation: {
                    nextEl: '.testi-next',
                    prevEl: '.testi-prev',
                },
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                },
            });
        });
    </script>
@endpush
