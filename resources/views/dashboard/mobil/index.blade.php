@extends('dashboard.layouts.main')

@section('title', 'Kelola Armada Mobil — Admin Rental Acropolis')

@section('content')
    <div class="space-y-6">

        <!-- Header & Action -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-extrabold text-2xl text-slate-900">Armada Mobil</h1>
                <p class="text-xs text-slate-500">Kelola daftar kendaraan, tarif sewa Jabodetabek & luar kota, serta status
                    ketersediaan armada.</p>
            </div>

            <button onclick="document.getElementById('form-mobil-modal').classList.remove('hidden')"
                class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-2xl shadow-lg shadow-blue-600/20 transition flex items-center justify-center gap-2 shrink-0">
                <span>+ Tambah Mobil Baru</span>
            </button>
        </div>

        @if (session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-emerald-700 text-xs font-bold">
                {{ session('success') }}
            </div>
        @endif

        <!-- BARIS FILTER & PENCARIAN -->
        <div class="bg-white rounded-3xl border border-slate-200/60 p-5 shadow-sm">
            <form method="GET" action="{{ route('mobil.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Cari Armada</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Merk, Tipe, atau Plat..."
                        class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800 focus:outline-none focus:border-blue-600">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Status Mobil</label>
                    <select name="status"
                        class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800 focus:outline-none focus:border-blue-600">
                        <option value="">-- Semua Status --</option>
                        <option value="Tersedia" {{ request('status') == 'Tersedia' ? 'selected' : '' }}>🔵 Tersedia
                            (Garasi)</option>
                        <option value="Disewa" {{ request('status') == 'Disewa' ? 'selected' : '' }}>🟢 Sedang Disewa
                        </option>
                        <option value="Perawatan" {{ request('status') == 'Perawatan' ? 'selected' : '' }}>🔴 Perawatan /
                            Service</option>
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit"
                        class="flex-1 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition">
                        Filter
                    </button>
                    <a href="{{ route('mobil.index') }}"
                        class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition text-center">
                        Reset
                    </a>
                </div>

            </form>
        </div>

        <!-- MODAL FORM TAMBAH MOBIL -->
        <div id="form-mobil-modal"
            class="hidden fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4">
            <div
                class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-8 space-y-6 max-h-[85vh] overflow-y-auto shadow-2xl border border-slate-200 mb-12 sm:mb-0">
                <div class="flex justify-between items-center border-b border-slate-100 pb-4">
                    <h3 class="font-extrabold text-lg text-slate-900">Tambah Kendaraan Armada Baru</h3>
                    <button onclick="document.getElementById('form-mobil-modal').classList.add('hidden')"
                        class="text-slate-400 hover:text-slate-600 font-bold">✕</button>
                </div>

                <form action="{{ route('mobil.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Merk & Tipe Mobil</label>
                        <input type="text" name="merk_tipe" placeholder="Contoh: Toyota Avanza Veloz" required
                            class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Nomor Polisi (Plat)</label>
                            <input type="text" name="plat_nomor" placeholder="Contoh: F 1234 ABC" required
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">STNK Atas Nama</label>
                            <input type="text" name="stnk_atas_nama" placeholder="Contoh: Gunawan Ismail" required
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Harga Sewa Jabodetabek / Hari
                                (Rp)</label>
                            <input type="number" name="harga_jabodetabek" placeholder="Contoh: 350000" required
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Harga Sewa Luar Jabodetabek / Hari
                                (Rp)</label>
                            <input type="number" name="harga_luar_jabodetabek" placeholder="Contoh: 400000" required
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Nomor Rangka</label>
                            <input type="text" name="no_rangka" placeholder="Contoh: MHFA12345678"
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Status Ketersediaan</label>
                            <select name="status" required
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                                <option value="Tersedia">Tersedia (Garasi)</option>
                                <option value="Disewa">Sedang Disewa</option>
                                <option value="Perawatan">Perawatan / Service</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Foto Unit Mobil</label>
                        <input type="file" name="foto_mobil" accept="image/*"
                            class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800 focus:outline-none focus:border-blue-600">
                    </div>

                    <div class="pt-4 pb-12 sm:pb-0 flex justify-end gap-3 border-t border-slate-100">
                        <button type="button" onclick="document.getElementById('form-mobil-modal').classList.add('hidden')"
                            class="px-5 py-2.5 bg-slate-100 text-slate-600 font-bold text-xs rounded-xl hover:bg-slate-200 transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-5 py-2.5 bg-blue-600 text-white font-bold text-xs rounded-xl shadow-lg shadow-blue-600/20 hover:bg-blue-700 transition">
                            Simpan Mobil
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL FORM EDIT MOBIL -->
        <div id="edit-mobil-modal"
            class="hidden fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4">
            <div
                class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-8 space-y-6 max-h-[85vh] overflow-y-auto shadow-2xl border border-slate-200 mb-12 sm:mb-0">
                <div class="flex justify-between items-center border-b border-slate-100 pb-4">
                    <h3 class="font-extrabold text-lg text-slate-900">Edit Data Kendaraan</h3>
                    <button onclick="document.getElementById('edit-mobil-modal').classList.add('hidden')"
                        class="text-slate-400 hover:text-slate-600 font-bold">✕</button>
                </div>

                <form id="edit-mobil-form" action="" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Merk & Tipe Mobil</label>
                        <input type="text" name="merk_tipe" id="edit_merk_tipe" required
                            class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Nomor Polisi (Plat)</label>
                            <input type="text" name="plat_nomor" id="edit_plat_nomor" required
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">STNK Atas Nama</label>
                            <input type="text" name="stnk_atas_nama" id="edit_stnk_atas_nama" required
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Harga Sewa Jabodetabek / Hari
                                (Rp)</label>
                            <input type="number" name="harga_jabodetabek" id="edit_harga_jabodetabek" required
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Harga Sewa Luar Jabodetabek / Hari
                                (Rp)</label>
                            <input type="number" name="harga_luar_jabodetabek" id="edit_harga_luar_jabodetabek" required
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Nomor Rangka</label>
                            <input type="text" name="no_rangka" id="edit_no_rangka"
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Status Ketersediaan</label>
                            <select name="status" id="edit_status" required
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                                <option value="Tersedia">Tersedia (Garasi)</option>
                                <option value="Disewa">Sedang Disewa</option>
                                <option value="Perawatan">Perawatan / Service</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Ganti Foto Mobil (Opsional)</label>
                        <input type="file" name="foto_mobil" accept="image/*"
                            class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800 focus:outline-none focus:border-blue-600">
                    </div>

                    <div class="pt-4 pb-12 sm:pb-0 flex justify-end gap-3 border-t border-slate-100">
                        <button type="button"
                            onclick="document.getElementById('edit-mobil-modal').classList.add('hidden')"
                            class="px-5 py-2.5 bg-slate-100 text-slate-600 font-bold text-xs rounded-xl hover:bg-slate-200 transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-5 py-2.5 bg-blue-600 text-white font-bold text-xs rounded-xl shadow-lg shadow-blue-600/20 hover:bg-blue-700 transition">
                            Perbarui Data Mobil
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- TABEL & CARD KATALOG ARMADA MOBIL (RESPONSIF WEB & HP) -->
        <div class="bg-white rounded-3xl border border-slate-200/60 p-4 sm:p-6 shadow-sm">

            <!-- 1. TAMPILAN WEB / DESKTOP (TIDAK BERUBAH) -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                            <th class="py-3 px-4">Unit Mobil</th>
                            <th class="py-3 px-4">Plat & STNK</th>
                            <th class="py-3 px-4">Harga Jabodetabek</th>
                            <th class="py-3 px-4">Harga Luar Jabodetabek</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                        @forelse($mobils ?? [] as $mobil)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-12 h-10 rounded-xl bg-slate-100 overflow-hidden shrink-0 border border-slate-200">
                                            @if ($mobil->foto_mobil)
                                                <!-- Tanpa /storage/ -->
                                                <img src="{{ asset($mobil->foto_mobil) }}" alt="{{ $mobil->merk_tipe }}"
                                                    class="w-full h-full object-cover">
                                            @else
                                                <div
                                                    class="w-full h-full flex items-center justify-center text-slate-400 font-bold text-[10px]">
                                                    NO IMG</div>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-900">{{ $mobil->merk_tipe }}</div>
                                            <span class="text-[10px] text-slate-400">No Rangka:
                                                {{ $mobil->no_rangka ?? '-' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-slate-800">{{ $mobil->plat_nomor }}</div>
                                    <span class="text-[10px] text-slate-400">a.n
                                        {{ $mobil->stnk_atas_nama ?? 'Gunawan Ismail' }}</span>
                                </td>
                                <td class="py-3.5 px-4 font-bold text-slate-900">
                                    Rp {{ number_format($mobil->harga_jabodetabek, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 font-bold text-blue-600">
                                    Rp {{ number_format($mobil->harga_luar_jabodetabek, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4">
                                    @if ($mobil->status == 'Tersedia')
                                        <span
                                            class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-sky-50 text-blue-600">Tersedia</span>
                                    @elseif($mobil->status == 'Disewa')
                                        <span
                                            class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600">Sedang
                                            Disewa</span>
                                    @else
                                        <span
                                            class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-600">Perawatan</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <button onclick="openEditMobilModal({{ json_encode($mobil) }})"
                                            class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold rounded-lg transition">
                                            Edit
                                        </button>

                                        <form action="{{ route('mobil.destroy', $mobil->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus unit mobil {{ $mobil->merk_tipe }} ({{ $mobil->plat_nomor }})?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 text-[11px] font-bold rounded-lg transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-slate-400 font-medium">Belum ada unit
                                    armada mobil terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- 2. TAMPILAN KHUSUS HP (GAYA CARD / DAFTAR APLIKASI MODERN) -->
            <div class="block md:hidden space-y-3">
                @forelse($mobils ?? [] as $mobil)
                    <div class="p-4 bg-slate-50/70 border border-slate-200/80 rounded-2xl space-y-3">

                        <!-- Top Card: Foto & Nama -->
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-14 h-12 rounded-xl bg-white overflow-hidden shrink-0 border border-slate-200 shadow-sm">
                                    @if ($mobil->foto_mobil)
                                        <!-- Tanpa /storage/ -->
                                        <img src="{{ asset($mobil->foto_mobil) }}" alt="{{ $mobil->merk_tipe }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <div
                                            class="w-full h-full flex items-center justify-center text-slate-400 font-bold text-[9px]">
                                            NO IMG</div>
                                    @endif
                                </div>
                                <div>
                                    <h4 class="font-extrabold text-slate-900 text-xs">{{ $mobil->merk_tipe }}</h4>
                                    <span
                                        class="text-[11px] font-bold text-blue-600 block">{{ $mobil->plat_nomor }}</span>
                                </div>
                            </div>

                            <!-- Status Badge -->
                            <div>
                                @if ($mobil->status == 'Tersedia')
                                    <span
                                        class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-sky-50 text-blue-600 inline-block">Tersedia</span>
                                @elseif($mobil->status == 'Disewa')
                                    <span
                                        class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-emerald-50 text-emerald-600 inline-block">Disewa</span>
                                @else
                                    <span
                                        class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-rose-50 text-rose-600 inline-block">Perawatan</span>
                                @endif
                            </div>
                        </div>

                        <!-- Detail Informasi Harga & STNK -->
                        <div class="bg-white p-3 rounded-xl border border-slate-200/60 grid grid-cols-2 gap-2 text-[11px]">
                            <div>
                                <span class="text-slate-400 block text-[9px] uppercase font-bold">Jabodetabek</span>
                                <strong class="text-slate-900 font-extrabold">Rp
                                    {{ number_format($mobil->harga_jabodetabek, 0, ',', '.') }}</strong>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[9px] uppercase font-bold">Luar Jabodetabek</span>
                                <strong class="text-blue-600 font-extrabold">Rp
                                    {{ number_format($mobil->harga_luar_jabodetabek, 0, ',', '.') }}</strong>
                            </div>
                            <div class="col-span-2 pt-1 border-t border-slate-100 text-[10px] text-slate-500">
                                STNK: <strong
                                    class="text-slate-700">{{ $mobil->stnk_atas_nama ?? 'Gunawan Ismail' }}</strong>
                            </div>
                        </div>

                        <!-- Tombol Aksi HP -->
                        <div class="flex items-center gap-2 pt-1">
                            <button onclick="openEditMobilModal({{ json_encode($mobil) }})"
                                class="flex-1 py-2 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-bold rounded-xl transition shadow-sm text-center">
                                ✏️ Edit Data
                            </button>

                            <form action="{{ route('mobil.destroy', $mobil->id) }}" method="POST" class="flex-1"
                                onsubmit="return confirm('Yakin ingin menghapus unit mobil {{ $mobil->merk_tipe }} ({{ $mobil->plat_nomor }})?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-full py-2 bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold rounded-xl transition text-center">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </div>

                    </div>
                @empty
                    <div class="py-8 text-center text-slate-400 font-medium text-xs">
                        Belum ada unit armada mobil terdaftar.
                    </div>
                @endforelse
            </div>

            @if (isset($mobils) && method_exists($mobils, 'links'))
                <div class="mt-4">
                    {{ $mobils->links() }}
                </div>
            @endif
        </div>

    </div>

    <script>
        function openEditMobilModal(mobil) {
            document.getElementById('edit-mobil-form').action = '/mobil/' + mobil.id;
            document.getElementById('edit_merk_tipe').value = mobil.merk_tipe || '';
            document.getElementById('edit_plat_nomor').value = mobil.plat_nomor || '';
            document.getElementById('edit_stnk_atas_nama').value = mobil.stnk_atas_nama || 'Gunawan Ismail';
            document.getElementById('edit_no_rangka').value = mobil.no_rangka || '';
            document.getElementById('edit_harga_jabodetabek').value = mobil.harga_jabodetabek || 0;
            document.getElementById('edit_harga_luar_jabodetabek').value = mobil.harga_luar_jabodetabek || 0;
            document.getElementById('edit_status').value = mobil.status || 'Tersedia';

            document.getElementById('edit-mobil-modal').classList.remove('hidden');
        }
    </script>
@endsection
