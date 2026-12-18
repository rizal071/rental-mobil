@extends('public.layouts.main')

@section('title', $berita->judul . ' - Rental Acropolis')

@section('content')
    <div class="bg-[#F8FAFC] min-h-screen pt-28 pb-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- TOMBOL KEMBALI -->
            <div>
                <a href="{{ route('berita') }}"
                    class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-blue-600 transition">
                    <span>← Kembali ke Daftar Berita</span>
                </a>
            </div>

            <!-- KONTEN ARTIKEL BERITA -->
            <article class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-10 shadow-sm space-y-6">

                <!-- BADGE & KATEGORI -->
                <div class="space-y-3">
                    <span
                        class="px-3 py-1 bg-blue-50 text-blue-600 border border-blue-200 text-xs font-bold rounded-full uppercase tracking-wider inline-block">
                        {{ $berita->kategori }}
                    </span>
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 leading-tight">
                        {{ $berita->judul }}
                    </h1>

                    <div class="flex items-center gap-3 text-xs text-slate-400 font-medium border-b border-slate-100 pb-4">
                        <span>Penulis: <strong class="text-slate-700">{{ $berita->penulis ?? 'Admin' }}</strong></span>
                        <span>•</span>
                        <span>Dipublikasikan: {{ date('d F Y', strtotime($berita->created_at)) }}</span>
                    </div>
                </div>

                <!-- GAMBAR SAMPUL (SUDAH DIPERBAIKI TANPA 'storage/') -->
                @if ($berita->gambar)
                    <div class="w-full max-h-[420px] rounded-2xl overflow-hidden bg-slate-100 border border-slate-200/60">
                        <img src="{{ asset($berita->gambar) }}" alt="{{ $berita->judul }}"
                            class="w-full h-full object-cover">
                    </div>
                @endif

                <!-- RINGKASAN EXCERPT -->
                <div
                    class="p-4 bg-slate-50 border-l-4 border-blue-600 rounded-r-xl text-slate-600 text-xs sm:text-sm font-medium italic">
                    {{ $berita->ringkasan }}
                </div>

                <!-- ISI LENGKAP SUMMERNOTE (RENDER HTML DENGAN) -->
                <div class="prose prose-slate max-w-none text-slate-800 text-xs sm:text-sm leading-relaxed space-y-4">
                    @php
                        echo $berita->konten;
                    @endphp
                </div>

                <!-- CALL TO ACTION / TANYA WA -->
                <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div>
                        <h4 class="font-bold text-xs sm:text-sm text-slate-900">Punya Pertanyaan Seputar Rental?</h4>
                        <p class="text-xs text-slate-500">Hubungi customer service kami via WhatsApp.</p>
                    </div>
                    <a href="https://wa.me/62881036245440?text=Halo%20Admin,%20saya%20membaca%20artikel%20ini%20dan%20ingin%20bertanya"
                        target="_blank"
                        class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-md transition shrink-0 flex items-center gap-1.5">
                        <span>💬 Konsultasi via WhatsApp</span>
                    </a>
                </div>

            </article>

            <!-- ARTIKEL TERKAIT -->
            @if (isset($beritaTerkait) && count($beritaTerkait) > 0)
                <div class="space-y-4 pt-6">
                    <h3 class="text-lg font-bold text-slate-900">Artikel Terkait Lainnya</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @foreach ($beritaTerkait as $b)
                            <a href="{{ route('berita.show', $b->slug ?? $b->id) }}"
                                class="p-4 bg-white rounded-2xl border border-slate-200/80 hover:border-blue-300 transition space-y-2 block">
                                <span
                                    class="text-[10px] text-slate-400 block">{{ date('d M Y', strtotime($b->created_at)) }}</span>
                                <h4 class="font-bold text-xs text-slate-900 line-clamp-2 hover:text-blue-600 transition">
                                    {{ $b->judul }}</h4>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>
@endsection
