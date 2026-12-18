@extends('public.layouts.main')

@section('title', 'Informasi & Kontak - Rental Acropolis')

@section('content')
    <div class="bg-[#F8FAFC] min-h-screen pt-28 pb-20">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">

            <!-- HEADER SECTION -->
            <div class="text-center max-w-3xl mx-auto mb-14 space-y-3">
                <span class="text-xs font-bold text-blue-600 uppercase tracking-widest">Hubungi Kami</span>
                <h1 class="font-heading text-3xl sm:text-4xl md:text-5xl font-black text-slate-900 tracking-tight">
                    Informasi & Layanan Rental
                </h1>
                <p class="text-slate-500 text-xs sm:text-sm leading-relaxed">
                    Punya pertanyaan seputar ketersediaan armada, konsultasi tarif, atau pembuatan SPK? Tim kami siap
                    membantu Anda.
                </p>
            </div>

            <!-- GRID KONTAK & JAM OPERASIONAL -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-12">

                <!-- KIRI: INFORMASI UTAMA & JAM OPERASIONAL -->
                <div class="lg:col-span-5 space-y-6">

                    <!-- Kartu Alamat & Kontak -->
                    <div
                        class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xl shadow-slate-900/5 space-y-6">
                        <h3 class="font-heading font-bold text-slate-900 text-xl border-b border-slate-100 pb-4">
                            Kantor Operasional
                        </h3>

                        <div class="space-y-4 text-xs sm:text-sm">
                            <!-- Alamat -->
                            <div class="flex items-start gap-3.5">
                                <div
                                    class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <span class="block font-bold text-slate-900">Alamat Lokasi:</span>
                                    <p class="text-slate-500 mt-0.5 leading-relaxed">
                                        Acropolis Karadenan Blok KY-01, Cibinong, Bogor, Jawa Barat.
                                    </p>
                                </div>
                            </div>

                            <!-- Telepon Kantor -->
                            <div class="flex items-center gap-3.5">
                                <div
                                    class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 5a2 2 0 012-2h32a2 2 0 012 2v2a2 2 0 01-2 2H5a2 2 0 01-2-2V5z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 10h18M3 14h18M3 18h18" />
                                    </svg>
                                </div>
                                <div>
                                    <span class="block font-bold text-slate-900">Telepon Kantor:</span>
                                    <a href="tel:02129077736" class="text-blue-600 font-semibold hover:underline">
                                        021 - 29077736
                                    </a>
                                </div>
                            </div>

                            <!-- WhatsApp Hotline -->
                            <div class="flex items-center gap-3.5">
                                <div
                                    class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M12.012 2c-5.506 0-9.989 4.478-9.99 9.984 0 1.762.459 3.48 1.332 5.001l-1.416 5.17 5.293-1.388c1.464.798 3.117 1.218 4.778 1.219h.004c5.506 0 9.989-4.478 9.99-9.985 0-2.668-1.038-5.177-2.925-7.063a9.924 9.924 0 00-7.062-2.938zm5.834 14.18c-.247.694-1.433 1.325-1.986 1.408-.513.077-1.183.112-1.905-.121-.444-.143-1.012-.328-1.748-.647-3.1-1.346-5.124-4.48-5.279-4.688-.155-.208-1.264-1.684-1.264-3.212 0-1.528.798-2.28 1.082-2.583.284-.303.622-.379.829-.379.207 0 .414.002.595.011.192.009.45-.072.703.535.253.608.868 2.118.944 2.271.076.153.126.331.025.535-.101.203-.152.331-.303.508-.152.177-.32.395-.456.53-.152.152-.311.317-.134.622.177.305.787 1.298 1.688 2.099 1.159 1.031 2.138 1.35 2.443 1.503.305.152.483.127.66-.076.177-.203.759-.884.962-1.188.203-.304.405-.253.683-.152.278.101 1.768.833 2.072.985.304.152.506.228.582.355.076.127.076.733-.171 1.427z" />
                                    </svg>
                                </div>
                                <div>
                                    <span class="block font-bold text-slate-900">WhatsApp Fast Response:</span>
                                    <a href="https://wa.me/62881036245440" target="_blank"
                                        class="text-emerald-600 font-bold hover:underline">
                                        0881-0362-45440
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kartu Jam Operasional -->
                    <div class="bg-slate-900 text-white rounded-3xl p-6 sm:p-8 shadow-xl space-y-4">
                        <h3
                            class="font-heading font-bold text-lg text-white border-b border-slate-800 pb-3 flex items-center gap-2">
                            <span>🕒</span> Jam Operasional Garasi
                        </h3>
                        <ul class="space-y-3 text-xs sm:text-sm text-slate-300">
                            <li class="flex justify-between items-center">
                                <span>Rabu - Senin:</span>
                                <span class="font-bold text-emerald-400">08:00 - 20:00 WIB</span>
                            </li>
                            <li class="flex justify-between items-center">
                                <span>Selasa:</span>
                                <span class="font-bold text-amber-400">08:00 - 17:00 WIB</span>
                            </li>
                        </ul>
                        <div class="pt-2 border-t border-slate-800 text-[11px] text-slate-400">
                            *Layanan panggilan darurat / Bantuan kendala jalan raya tersedia 24 Jam via WhatsApp.
                        </div>
                    </div>

                </div>

                <!-- KANAN: GOOGLE MAPS & TOMBOL PESAN PETA -->
                <div
                    class="lg:col-span-7 bg-white rounded-3xl border border-slate-200/80 p-4 sm:p-6 shadow-xl shadow-slate-900/5 flex flex-col justify-between">

                    <div class="space-y-3 mb-4">
                        <h3 class="font-heading font-bold text-slate-900 text-lg">Peta Lokasi Acropolis Karadenan</h3>
                        <p class="text-xs text-slate-500">
                            Gunakan petunjuk arah berikut untuk menuju kantor/garasi kami saat serah terima unit kendaraan.
                        </p>
                    </div>

                    <!-- Google Maps Embed Frame -->
                    <div
                        class="w-full h-[320px] sm:h-[380px] bg-slate-100 rounded-2xl overflow-hidden border border-slate-200 relative mb-4">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.0994784797276!2d106.80016357934569!3d-6.509090999999995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6a03afb1472ec7%3A0xb918102afe0f97b2!2sRENTAL%20MOBIL%20ACROPOLIS%20KARADENAN%20CIBINONG%20BOGOR!5e0!3m2!1sen!2sid!4v1790674758453!5m2!1sen!2sid"
                            width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="strict-origin-when-cross-origin"></iframe>
                    </div>

                    <!-- Action Button Buka di Google Maps -->
                    <a href="https://maps.google.com/?q=Acropolis+Karadenan+Blok+KY-01+Cibinong+Bogor" target="_blank"
                        class="block text-center w-full py-3 bg-slate-900 hover:bg-blue-600 text-white font-bold text-xs rounded-xl transition shadow">
                        Buka Petunjuk Arah di Google Maps &rarr;
                    </a>

                </div>

            </div>

        </div>
    </div>
@endsection
