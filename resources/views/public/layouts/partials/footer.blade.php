<footer class="bg-slate-900 text-slate-300 pt-12 pb-8">
    <div class="max-w-7xl mx-auto px-6 md:px-12 grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">

        <!-- Branding & Deskripsi Singkat -->
        <div class="space-y-4">
            <a href="{{ route('home') }}" class="flex items-center shrink-0">
                <img src="{{ asset('images/logo.png') }}" alt="Rental Acropolis Logo" class="h-10 w-auto object-contain">
            </a>
            <p class="text-xs text-slate-400 leading-relaxed">
                Layanan penyewaan mobil terpercaya dengan armada berkualitas, respons cepat, dan proses pembuatan SPK
                yang transparan & mudah.
            </p>
        </div>

        <!-- Navigasi Cepat -->
        <div>
            <h4 class="text-white text-sm font-bold mb-4 uppercase tracking-wider">Navigasi</h4>
            <ul class="space-y-2 text-xs">
                <li><a href="{{ route('home') }}" class="hover:text-blue-400 transition">Beranda</a></li>
                <li><a href="{{ route('katalog.mobil') }}" class="hover:text-blue-400 transition">Armada Mobil</a></li>
                <li><a href="{{ route('berita') }}" class="hover:text-blue-400 transition">Berita & Informasi</a></li>
                <li><a href="{{ route('kontak') }}" class="hover:text-blue-400 transition">Hubungi Kami</a></li>
            </ul>
        </div>

        <!-- Jam Operasional -->
        <div>
            <h4 class="text-white text-sm font-bold mb-4 uppercase tracking-wider">Jam Operasional</h4>
            <ul class="space-y-2 text-xs text-slate-400">
                <li class="flex justify-between"><span>Rabu - Senin:</span> <span class="text-white font-medium">08:00 -
                        20:00</span></li>
                <li class="flex justify-between"><span>Selasa:</span> <span class="text-white font-medium">08:00 -
                        17:00</span></li>
                <li class="pt-2">
                    <a href="https://wa.me/62895326382957?text=Halo%20Rental%20Acropolis,%20saya%20butuh%20bantuan%20darurat"
                        target="_blank"
                        class="text-blue-400 hover:text-blue-300 font-medium inline-flex items-center gap-1.5 transition">
                        <svg class="w-3.5 h-3.5 text-emerald-400 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12.012 2c-5.506 0-9.989 4.478-9.99 9.984 0 1.762.459 3.48 1.332 5.001l-1.416 5.17 5.293-1.388c1.464.798 3.117 1.218 4.778 1.219h.004c5.506 0 9.989-4.478 9.99-9.985 0-2.668-1.038-5.177-2.925-7.063a9.924 9.924 0 00-7.062-2.938zm5.834 14.18c-.247.694-1.433 1.325-1.986 1.408-.513.077-1.183.112-1.905-.121-.444-.143-1.012-.328-1.748-.647-3.1-1.346-5.124-4.48-5.279-4.688-.155-.208-1.264-1.684-1.264-3.212 0-1.528.798-2.28 1.082-2.583.284-.303.622-.379.829-.379.207 0 .414.002.595.011.192.009.45-.072.703.535.253.608.868 2.118.944 2.271.076.153.126.331.025.535-.101.203-.152.331-.303.508-.152.177-.32.395-.456.53-.152.152-.311.317-.134.622.177.305.787 1.298 1.688 2.099 1.159 1.031 2.138 1.35 2.443 1.503.305.152.483.127.66-.076.177-.203.759-.884.962-1.188.203-.304.405-.253.683-.152.278.101 1.768.833 2.072.985.304.152.506.228.582.355.076.127.076.733-.171 1.427z" />
                        </svg>
                        <span>*Layanan darurat 24 Jam via WA</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Kontak / Alamat -->
        <div>
            <h4 class="text-white text-sm font-bold mb-4 uppercase tracking-wider">Kontak Kami</h4>
            <ul class="space-y-3 text-xs text-slate-400">
                <li class="flex items-start gap-2">
                    <svg class="w-4 h-4 text-blue-500 shrink-0 mt-0.5" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>Acropolis Karadenan Blok KY-01 Cibinong Bogor</span>
                </li>
                <li class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-blue-500 shrink-0" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 5a2 2 0 012-2h32a2 2 0 012 2v2a2 2 0 01-2 2H5a2 2 0 01-2-2V5z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 10h18M3 14h18M3 18h18" />
                    </svg>
                    <span>021 - 29077736</span>
                </li>
                <li class="flex items-center gap-2">
                    <a href="https://wa.me/62881036245440" target="_blank"
                        class="hover:text-blue-400 transition flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12.012 2c-5.506 0-9.989 4.478-9.99 9.984 0 1.762.459 3.48 1.332 5.001l-1.416 5.17 5.293-1.388c1.464.798 3.117 1.218 4.778 1.219h.004c5.506 0 9.989-4.478 9.99-9.985 0-2.668-1.038-5.177-2.925-7.063a9.924 9.924 0 00-7.062-2.938zm5.834 14.18c-.247.694-1.433 1.325-1.986 1.408-.513.077-1.183.112-1.905-.121-.444-.143-1.012-.328-1.748-.647-3.1-1.346-5.124-4.48-5.279-4.688-.155-.208-1.264-1.684-1.264-3.212 0-1.528.798-2.28 1.082-2.583.284-.303.622-.379.829-.379.207 0 .414.002.595.011.192.009.45-.072.703.535.253.608.868 2.118.944 2.271.076.153.126.331.025.535-.101.203-.152.331-.303.508-.152.177-.32.395-.456.53-.152.152-.311.317-.134.622.177.305.787 1.298 1.688 2.099 1.159 1.031 2.138 1.35 2.443 1.503.305.152.483.127.66-.076.177-.203.759-.884.962-1.188.203-.304.405-.253.683-.152.278.101 1.768.833 2.072.985.304.152.506.228.582.355.076.127.076.733-.171 1.427z" />
                        </svg>
                        <span>0881-0362-45440</span>
                    </a>
                </li>
            </ul>
        </div>

    </div>

    <!-- Copyright -->
    <div class="border-t border-slate-800 pt-6 mt-6 text-center text-xs text-slate-500">
        <p>&copy; {{ date('Y') }} Rental Acropolis. All Rights Reserved.</p>
    </div>
</footer>
