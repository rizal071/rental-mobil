<!-- ========================================== -->
<!-- 1. DESKTOP & TOP NAVBAR (RESPONSIF)        -->
<!-- ========================================== -->
<nav id="main-navbar"
    class="fixed top-0 left-0 right-0 z-50 py-4 px-4 sm:px-6 lg:px-8 bg-transparent transition-all duration-300">

    <div class="max-w-7xl mx-auto w-full flex justify-between items-center">

        <!-- Logo Teks Stacked (Rental Acropolis) -->
        <a href="{{ route('home') }}" class="flex flex-col shrink-0 group">
            <span
                class="text-[10px] sm:text-[11px] font-black uppercase tracking-widest text-slate-500 group-hover:text-blue-600 transition-colors leading-none">
                Rental
            </span>
            <span
                class="text-sm sm:text-base font-black tracking-tight text-slate-900 group-hover:text-blue-600 transition-colors leading-tight -mt-0.5">
                Acropolis
            </span>
        </a>

        <!-- Menu Navigasi Tengah (Hanya tampil di Desktop / lg ke atas) -->
        <div class="hidden lg:flex items-center gap-8 font-semibold text-xs text-slate-700">
            <a href="{{ route('home') }}"
                class="{{ request()->routeIs('home') ? 'text-blue-600 font-bold border-b-2 border-blue-600 pb-1' : 'hover:text-blue-600 transition' }}">
                Home
            </a>
            <a href="{{ route('katalog.mobil') }}"
                class="{{ request()->routeIs('katalog.mobil') ? 'text-blue-600 font-bold border-b-2 border-blue-600 pb-1' : 'hover:text-blue-600 transition' }}">
                Armada Mobil
            </a>
            <a href="{{ route('berita') }}"
                class="{{ request()->routeIs('berita*') ? 'text-blue-600 font-bold border-b-2 border-blue-600 pb-1' : 'hover:text-blue-600 transition' }}">
                Berita
            </a>
            <a href="{{ route('kontak') }}"
                class="{{ request()->routeIs('kontak') ? 'text-blue-600 font-bold border-b-2 border-blue-600 pb-1' : 'hover:text-blue-600 transition' }}">
                Kontak
            </a>
        </div>

        <!-- Sisi Kanan: Tombol Desktop & Hamburger Trigger HP -->
        <div class="flex items-center gap-3 sm:gap-5">
            <!-- Tombol Desktop -->
            <div class="hidden lg:flex items-center gap-4">
                @auth
                    <a href="{{ route('dashboard') }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-5 py-2.5 rounded-xl transition shadow-lg shadow-blue-500/20">
                        Dashboard Admin
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-bold text-slate-800 hover:text-blue-600 transition">
                        Sign In
                    </a>
                    <a href="{{ route('katalog.mobil') }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-5 py-2.5 rounded-xl transition shadow-md shadow-blue-500/20">
                        List Your Car
                    </a>
                @endauth
            </div>

            <!-- Tombol Hamburger Menu (Hanya Tampil di HP / lg:hidden) -->
            <button id="hamburger-btn"
                class="lg:hidden p-2 rounded-xl bg-transparent text-slate-800 hover:bg-slate-100 transition focus:outline-none">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

    </div>
</nav>


<!-- ========================================== -->
<!-- 2. MOBILE SIDEBAR / DRAWER MENU (PROFESIONAL) -->
<!-- ========================================== -->
<div id="mobile-drawer" class="fixed inset-0 z-50 bg-slate-950/60 backdrop-blur-sm hidden lg:hidden transition-opacity">
    <div class="absolute right-0 top-0 bottom-0 w-72 bg-white shadow-2xl p-6 flex flex-col justify-between transform translate-x-full transition-transform duration-300"
        id="drawer-panel">

        <!-- Header Drawer -->
        <div>
            <div class="flex items-center justify-between pb-6 border-b border-slate-100">
                <div class="flex flex-col">
                    <span
                        class="text-[10px] font-black uppercase tracking-widest text-slate-400 leading-none">Rental</span>
                    <span class="text-sm font-black tracking-tight text-slate-900">Acropolis</span>
                </div>
                <button id="close-drawer-btn"
                    class="w-8 h-8 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center font-bold hover:bg-slate-200 transition">
                    ✕
                </button>
            </div>

            <!-- Menu List dengan SVG Ikon Senada -->
            <div class="py-6 space-y-2 font-semibold text-xs text-slate-700">
                <!-- Home -->
                <a href="{{ route('home') }}"
                    class="flex items-center gap-3 p-3 rounded-xl transition {{ request()->routeIs('home') ? 'bg-blue-50 text-blue-600 font-bold' : 'hover:bg-slate-50' }}">
                    <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span>Beranda Utama</span>
                </a>

                <!-- Katalog Mobil -->
                <a href="{{ route('katalog.mobil') }}"
                    class="flex items-center gap-3 p-3 rounded-xl transition {{ request()->routeIs('katalog.mobil') ? 'bg-blue-50 text-blue-600 font-bold' : 'hover:bg-slate-50' }}">
                    <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 16l2.879-2.879a3 3 0 014.242 0L18 16m-5-8h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span>Katalog Armada Mobil</span>
                </a>

                <!-- Berita -->
                <a href="{{ route('berita') }}"
                    class="flex items-center gap-3 p-3 rounded-xl transition {{ request()->routeIs('berita*') ? 'bg-blue-50 text-blue-600 font-bold' : 'hover:bg-slate-50' }}">
                    <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                    <span>Berita & Tips Edukasi</span>
                </a>

                <!-- Kontak -->
                <a href="{{ route('kontak') }}"
                    class="flex items-center gap-3 p-3 rounded-xl transition {{ request()->routeIs('kontak') ? 'bg-blue-50 text-blue-600 font-bold' : 'hover:bg-slate-50' }}">
                    <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    <span>Kontak & Lokasi</span>
                </a>
            </div>
        </div>

        <!-- Footer Drawer Auth -->
        <div class="pt-4 border-t border-slate-100 space-y-2">
            @auth
                <a href="{{ route('dashboard') }}"
                    class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl text-center block shadow-md transition">
                    Dashboard Admin
                </a>
            @else
                <a href="{{ route('login') }}"
                    class="w-full py-3 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl text-center block transition">
                    Sign In Admin
                </a>
            @endauth
        </div>

    </div>
</div>


<!-- ========================================== -->
<!-- 3. BOTTOM NAVIGATION BAR (5 MENU DENGAN WA) -->
<!-- ========================================== -->
<div
    class="fixed bottom-0 left-0 right-0 z-40 bg-white/95 backdrop-blur-md border-t border-slate-200/80 px-2 py-2 flex justify-around items-center lg:hidden shadow-lg">

    <!-- 1. Nav Home -->
    <a href="{{ route('home') }}"
        class="flex flex-col items-center gap-1 group py-1 px-2 {{ request()->routeIs('home') ? 'text-blue-600 font-bold' : 'text-slate-400 hover:text-slate-600 font-medium' }}">
        <svg class="w-5 h-5 stroke-current transition-transform group-hover:scale-110" fill="none"
            viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
        </svg>
        <span class="text-[9px] tracking-tight">Home</span>
    </a>

    <!-- 2. Nav Katalog Armada -->
    <a href="{{ route('katalog.mobil') }}"
        class="flex flex-col items-center gap-1 group py-1 px-2 {{ request()->routeIs('katalog.mobil') ? 'text-blue-600 font-bold' : 'text-slate-400 hover:text-slate-600 font-medium' }}">
        <svg class="w-5 h-5 stroke-current transition-transform group-hover:scale-110" fill="none"
            viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M8 16l2.879-2.879a3 3 0 014.242 0L18 16m-5-8h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
        <span class="text-[9px] tracking-tight">Armada</span>
    </a>

    <!-- 3. Nav Berita -->
    <a href="{{ route('berita') }}"
        class="flex flex-col items-center gap-1 group py-1 px-2 {{ request()->routeIs('berita*') ? 'text-blue-600 font-bold' : 'text-slate-400 hover:text-slate-600 font-medium' }}">
        <svg class="w-5 h-5 stroke-current transition-transform group-hover:scale-110" fill="none"
            viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
        </svg>
        <span class="text-[9px] tracking-tight">Berita</span>
    </a>

    <!-- 4. Nav Kontak -->
    <a href="{{ route('kontak') }}"
        class="flex flex-col items-center gap-1 group py-1 px-2 {{ request()->routeIs('kontak') ? 'text-blue-600 font-bold' : 'text-slate-400 hover:text-slate-600 font-medium' }}">
        <svg class="w-5 h-5 stroke-current transition-transform group-hover:scale-110" fill="none"
            viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
        </svg>
        <span class="text-[9px] tracking-tight">Kontak</span>
    </a>

    <!-- 5. Nav WhatsApp (Langsung Chat ke Admin) -->
    <a href="https://wa.me/62881036245440?text=Halo%20Rental%20Acropolis,%20saya%20mau%20tanya%20mengenai%20sewa%20mobil."
        target="_blank"
        class="flex flex-col items-center gap-1 group py-1 px-2 text-emerald-600 hover:text-emerald-700 font-medium">
        <svg class="w-5 h-5 fill-current transition-transform group-hover:scale-110" viewBox="0 0 24 24">
            <path
                d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
        </svg>
        <span class="text-[9px] tracking-tight font-bold">WhatsApp</span>
    </a>

</div>


<!-- ========================================== -->
<!-- 4. SCRIPT INTERAKTIF (SCROLL & HAMBURGER)  -->
<!-- ========================================== -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const navbar = document.getElementById('main-navbar');
        const hamburgerBtn = document.getElementById('hamburger-btn');
        const closeDrawerBtn = document.getElementById('close-drawer-btn');
        const mobileDrawer = document.getElementById('mobile-drawer');
        const drawerPanel = document.getElementById('drawer-panel');

        // Fungsi Deteksi Scroll Navbar Atas & Tombol Hamburger
        function handleScroll() {
            if (window.scrollY > 20) {
                navbar.classList.remove('bg-transparent');
                navbar.classList.add('bg-white/80', 'backdrop-blur-md', 'border-b', 'border-slate-200/60',
                    'shadow-sm', 'py-3');
                navbar.classList.remove('py-4');

                if (hamburgerBtn) {
                    hamburgerBtn.classList.remove('bg-transparent');
                    hamburgerBtn.classList.add('bg-slate-100');
                }
            } else {
                navbar.classList.add('bg-transparent', 'py-4');
                navbar.classList.remove('bg-white/80', 'backdrop-blur-md', 'border-b', 'border-slate-200/60',
                    'shadow-sm', 'py-3');

                if (hamburgerBtn) {
                    hamburgerBtn.classList.add('bg-transparent');
                    hamburgerBtn.classList.remove('bg-slate-100');
                }
            }
        }

        handleScroll();
        window.addEventListener('scroll', handleScroll);

        // Fungsi Buka Tutup Drawer Hamburger
        function openDrawer() {
            mobileDrawer.classList.remove('hidden');
            setTimeout(() => {
                drawerPanel.classList.remove('translate-x-full');
            }, 10);
        }

        function closeDrawer() {
            drawerPanel.classList.add('translate-x-full');
            setTimeout(() => {
                mobileDrawer.classList.add('hidden');
            }, 300);
        }

        if (hamburgerBtn) hamburgerBtn.addEventListener('click', openDrawer);
        if (closeDrawerBtn) closeDrawerBtn.addEventListener('click', closeDrawer);
        if (mobileDrawer) {
            mobileDrawer.addEventListener('click', function(e) {
                if (e.target === mobileDrawer) closeDrawer();
            });
        }
    });
</script>
