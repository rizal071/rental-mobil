@extends('public.layouts.main')

@section('title', 'Berita & Edukasi Rental - Rental Acropolis')

@section('content')
    <div class="bg-[#F8FAFC] min-h-screen pt-28 pb-20">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">

            <!-- HEADER SECTION -->
            <div class="text-center max-w-3xl mx-auto mb-10 space-y-3">
                <span class="text-xs font-bold text-blue-600 uppercase tracking-widest">Informasi & Edukasi</span>
                <h1 class="font-heading text-3xl sm:text-4xl md:text-5xl font-black text-slate-900 tracking-tight">
                    Berita & Tips Rental Mobil
                </h1>
                <p class="text-slate-500 text-xs sm:text-sm leading-relaxed">
                    Dapatkan panduan seputar tips berkendara, informasi perawatan armada, hingga aturan dan syarat sewa
                    mobil di Rental Acropolis.
                </p>
            </div>

            <!-- FEATURED ARTICLE (Panduan Utama dari Database) -->
            @if (isset($beritaUtama) && $beritaUtama)
                <div
                    class="mb-10 bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm hover:shadow-md transition group">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">

                        <!-- Gambar Lanskap Compact -->
                        <div
                            class="md:col-span-5 lg:col-span-4 relative h-48 sm:h-56 w-full rounded-xl overflow-hidden bg-slate-100 shrink-0">
                            @if ($beritaUtama->gambar)
                                <!-- PERUBAHAN DI SINI: Tanpa kata 'storage/' karena langsung di public -->
                                <img src="{{ asset($beritaUtama->gambar) }}" alt="{{ $beritaUtama->judul }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @else
                                <img src="https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=800&q=80"
                                    alt="{{ $beritaUtama->judul }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @endif
                            <span
                                class="absolute top-3 left-3 text-[10px] font-bold px-2.5 py-1 bg-blue-600 text-white rounded-md shadow-sm uppercase tracking-wider">
                                {{ $beritaUtama->kategori ?? 'Panduan Utama' }}
                            </span>
                        </div>

                        <!-- Teks Deskripsi Proporsional -->
                        <div class="md:col-span-7 lg:col-span-8 flex flex-col justify-between space-y-3">
                            <div class="space-y-2">
                                <div class="flex items-center gap-2 text-[11px] text-slate-400 font-medium">
                                    <span>{{ date('d F Y', strtotime($beritaUtama->created_at)) }}</span>
                                    <span>•</span>
                                    <span>{{ $beritaUtama->penulis ?? 'Admin Rental' }}</span>
                                </div>
                                <h2
                                    class="font-heading font-bold text-slate-900 text-lg sm:text-xl leading-snug group-hover:text-blue-600 transition">
                                    <a href="{{ route('berita.show', $beritaUtama->slug) }}">
                                        {{ $beritaUtama->judul }}
                                    </a>
                                </h2>
                                <p class="text-slate-500 text-xs sm:text-sm leading-relaxed line-clamp-2">
                                    {{ $beritaUtama->ringkasan }}
                                </p>
                            </div>

                            <div class="pt-2 flex items-center justify-between">
                                <a href="{{ route('berita.show', $beritaUtama->slug) }}"
                                    class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-600 hover:text-blue-700 transition">
                                    <span>Baca Artikel Lengkap</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </a>

                                <a href="https://wa.me/62881036245440?text=Halo%20Rental%20Acropolis,%20saya%20mau%20tanya%20mengenai%20{{ urlencode($beritaUtama->judul) }}"
                                    target="_blank" class="text-[11px] font-bold text-emerald-600 hover:underline">
                                    💬 Tanya via WA
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            @endif

            <!-- GRID ARTICLES (Daftar Artikel Lainnya dari Database) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($beritaLainnya ?? [] as $item)
                    <article
                        class="bg-white rounded-3xl border border-slate-200/80 p-5 hover:border-blue-300 hover:shadow-xl hover:shadow-slate-200/60 transition-all duration-300 flex flex-col justify-between group">
                        <div>
                            <div class="relative aspect-[16/10] bg-slate-100 rounded-2xl overflow-hidden mb-5">
                                @if ($item->gambar)
                                    <!-- PERUBAHAN DI SINI: Tanpa kata 'storage/' karena langsung di public -->
                                    <img src="{{ asset($item->gambar) }}" alt="{{ $item->judul }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                @else
                                    <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=800&q=80"
                                        alt="{{ $item->judul }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                @endif
                                <span
                                    class="absolute top-3 right-3 text-[10px] font-bold px-2.5 py-1 bg-slate-900/80 backdrop-blur-md text-white rounded-full">
                                    {{ $item->kategori }}
                                </span>
                            </div>
                            <div class="space-y-2">
                                <span
                                    class="text-[11px] text-slate-400 font-medium">{{ date('d M Y', strtotime($item->created_at)) }}</span>
                                <h3
                                    class="font-heading font-bold text-slate-900 text-lg group-hover:text-blue-600 transition leading-snug line-clamp-2">
                                    <a href="{{ route('berita.show', $item->slug) }}">
                                        {{ $item->judul }}
                                    </a>
                                </h3>
                                <p class="text-slate-500 text-xs leading-relaxed line-clamp-3">
                                    {{ $item->ringkasan }}
                                </p>
                            </div>
                        </div>
                        <div class="pt-4 mt-5 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-[11px] text-slate-400 font-medium">Oleh:
                                {{ $item->penulis ?? 'Admin' }}</span>
                            <a href="{{ route('berita.show', $item->slug) }}"
                                class="text-xs font-bold text-blue-600 hover:underline">
                                Selengkapnya &rarr;
                            </a>
                        </div>
                    </article>
                @empty
                    @if (!$beritaUtama)
                        <div
                            class="col-span-full text-center py-12 bg-white rounded-3xl border border-slate-200 p-8 space-y-2">
                            <span class="text-3xl">📰</span>
                            <h3 class="text-base font-bold text-slate-800">Belum Ada Artikel Dipublikasikan</h3>
                            <p class="text-xs text-slate-400">Artikel edukasi dan tips rental akan muncul di sini.</p>
                        </div>
                    @endif
                @endforelse
            </div>

            <!-- PAGINASI -->
            @if (isset($beritaLainnya) && method_exists($beritaLainnya, 'links'))
                <div class="mt-8">
                    {{ $beritaLainnya->links() }}
                </div>
            @endif

        </div>
    </div>
@endsection
