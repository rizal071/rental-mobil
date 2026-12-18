<header
    class="bg-white/80 backdrop-blur-md border-b border-slate-200/60 px-4 sm:px-6 py-4 flex justify-between items-center gap-4 shrink-0 relative z-40">

    <!-- Greeting Text -->
    <div>
        <h1 class="font-extrabold text-slate-900 text-sm sm:text-base md:text-lg">
            Selamat Datang, {{ auth()->user()->name ?? 'Admin' }} 👋
        </h1>
        <p class="text-[11px] sm:text-xs text-slate-400 font-medium hidden sm:block">Berikut adalah rangkuman operasional
            rental hari ini.</p>
    </div>

    <!-- Search Bar, Admin Profile & Tombol Logout -->
    <div class="flex items-center gap-3">

        <!-- Search Input Soft Pill & Dropdown Hasil -->
        <div class="relative hidden lg:block w-72">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </span>
            <input type="text" id="header-search-input" placeholder="Cari penyewa, mobil, SPK..." autocomplete="off"
                class="w-full bg-slate-100/80 text-xs font-medium border-0 rounded-full pl-9 pr-4 py-2 text-slate-700 focus:ring-2 focus:ring-blue-500 focus:bg-white transition">

            <!-- DROPDOWN HASIL PENCARIAN -->
            <div id="search-results-dropdown"
                class="hidden absolute left-0 right-0 top-full mt-2 bg-white rounded-2xl border border-slate-200/80 shadow-2xl overflow-hidden z-50">
                <div id="search-results-list" class="max-h-80 overflow-y-auto divide-y divide-slate-100 text-xs">
                    <!-- Data AJAX dirender di sini -->
                </div>
            </div>
        </div>

        <!-- Avatar Admin -->
        <div class="flex items-center gap-2 sm:gap-3 pl-2 sm:border-l sm:border-slate-200">
            <div
                class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-slate-900 text-white font-black text-xs flex items-center justify-center shadow-md shrink-0">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>
            <div class="hidden sm:block text-left">
                <span
                    class="block text-xs font-bold text-slate-900 leading-none">{{ auth()->user()->name ?? 'Admin Acropolis' }}</span>
                <span class="text-[10px] text-slate-400 font-medium">Administrator</span>
            </div>
        </div>

        <!-- Tombol Logout -->
        <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button type="submit" title="Logout"
                class="flex items-center gap-1 px-3 py-2 rounded-xl text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span class="hidden md:inline">Logout</span>
            </button>
        </form>

    </div>

</header>

<!-- SCRIPT LIVE SEARCH AJAX -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const searchInput = document.getElementById('header-search-input');
        const searchDropdown = document.getElementById('search-results-dropdown');
        const searchList = document.getElementById('search-results-list');
        let searchTimeout = null;

        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const query = this.value.trim();

                if (query.length < 2) {
                    searchDropdown.classList.add('hidden');
                    return;
                }

                searchTimeout = setTimeout(() => {
                    fetch(`/admin/global-search?q=${encodeURIComponent(query)}`)
                        .then(res => res.json())
                        .then(data => {
                            searchList.innerHTML = '';

                            if (data.length === 0) {
                                searchList.innerHTML =
                                    `<div class="p-4 text-center text-slate-400">Data tidak ditemukan.</div>`;
                            } else {
                                data.forEach(item => {
                                    let typeBadgeColor = 'bg-blue-50 text-blue-600';
                                    if (item.type === 'Mobil') typeBadgeColor =
                                        'bg-emerald-50 text-emerald-600';
                                    if (item.type === 'SPK') typeBadgeColor =
                                        'bg-amber-50 text-amber-600';

                                    const html = `
                                        <a href="${item.url}" class="p-3 hover:bg-slate-50 flex items-center justify-between transition group block">
                                            <div>
                                                <div class="font-bold text-slate-900 group-hover:text-blue-600">${item.title}</div>
                                                <div class="text-[10px] text-slate-400">${item.sub}</div>
                                            </div>
                                            <span class="text-[9px] font-extrabold uppercase px-2 py-0.5 rounded-full ${typeBadgeColor}">${item.type}</span>
                                        </a>
                                    `;
                                    searchList.insertAdjacentHTML('beforeend',
                                        html);
                                });
                            }

                            searchDropdown.classList.remove('hidden');
                        })
                        .catch(err => {
                            console.error('Search error:', err);
                        });
                }, 300);
            });

            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !searchDropdown.contains(e.target)) {
                    searchDropdown.classList.add('hidden');
                }
            });
        }
    });
</script>
