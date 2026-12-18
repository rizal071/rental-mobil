@extends('dashboard.layouts.main')

@section('title', 'Database Penyewa — Admin Rental Acropolis')

@section('content')
    <div class="space-y-6">

        <!-- Header & Action -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-extrabold text-xl sm:text-2xl text-slate-900">Database Penyewa</h1>
                <p class="text-xs text-slate-500">Kelola identitas pelanggan, salinan E-KTP & SIM, filter pencarian, serta
                    status verifikasi / blacklist.</p>
            </div>

            <button onclick="document.getElementById('form-penyewa-modal').classList.remove('hidden')"
                class="w-full sm:w-auto px-5 py-3 sm:py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-2xl shadow-lg shadow-blue-600/20 transition flex items-center justify-center gap-2 shrink-0">
                <span>+ Tambah Penyewa Baru</span>
            </button>
        </div>

        <!-- NOTIFIKASI SUCCESS -->
        @if (session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-emerald-700 text-xs font-bold">
                {{ session('success') }}
            </div>
        @endif

        <!-- BARIS FILTER & PENCARIAN PENYEWA -->
        <div class="bg-white rounded-3xl border border-slate-200/60 p-5 shadow-sm">
            <form method="GET" action="{{ route('penyewa.index') }}"
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Cari Penyewa</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Nama, NIK, atau No. HP..."
                        class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 sm:p-2.5 text-slate-800 focus:outline-none focus:border-blue-600">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Status Pelanggan</label>
                    <select name="status"
                        class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 sm:p-2.5 text-slate-800 focus:outline-none focus:border-blue-600">
                        <option value="">-- Semua Status --</option>
                        <option value="Aman" {{ request('status') == 'Aman' ? 'selected' : '' }}>🟢 Whitelist (Aman)
                        </option>
                        <option value="Bermasalah" {{ request('status') == 'Bermasalah' ? 'selected' : '' }}>🚨 Blacklist
                            (Bermasalah)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Kelengkapan Dokumen</label>
                    <select name="dokumen"
                        class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 sm:p-2.5 text-slate-800 focus:outline-none focus:border-blue-600">
                        <option value="">-- Semua Dokumen --</option>
                        <option value="ktp" {{ request('dokumen') == 'ktp' ? 'selected' : '' }}>🪪 Memiliki Foto KTP
                        </option>
                        <option value="sim" {{ request('dokumen') == 'sim' ? 'selected' : '' }}>💳 Memiliki Foto SIM A
                        </option>
                        <option value="lengkap" {{ request('dokumen') == 'lengkap' ? 'selected' : '' }}>✅ Lengkap KTP & SIM
                            A</option>
                    </select>
                </div>

                <div class="flex items-end gap-2 pt-2 sm:pt-0">
                    <button type="submit"
                        class="flex-1 py-3 sm:py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition">
                        Filter
                    </button>
                    <a href="{{ route('penyewa.index') }}"
                        class="px-4 py-3 sm:py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition text-center">
                        Reset
                    </a>
                </div>

            </form>
        </div>

        <!-- MODAL FORM TAMBAH PENYEWA -->
        <div id="form-penyewa-modal"
            class="hidden fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4">
            <div
                class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 space-y-6 max-h-[85vh] overflow-y-auto shadow-2xl border border-slate-200 mb-12 sm:mb-0">
                <div class="flex justify-between items-center border-b border-slate-100 pb-4">
                    <h3 class="font-extrabold text-lg text-slate-900">Form Tambah Penyewa Baru</h3>
                    <button onclick="document.getElementById('form-penyewa-modal').classList.add('hidden')"
                        class="text-slate-400 hover:text-slate-600 font-bold p-2">✕</button>
                </div>

                <form action="{{ route('penyewa.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Nama Lengkap (Sesuai KTP)</label>
                            <input type="text" name="nama" placeholder="Contoh: Budi Santoso" required
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Pekerjaan</label>
                            <input type="text" name="pekerjaan" placeholder="Contoh: Karyawan Swasta"
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">NIK (Nomor KTP)</label>
                            <input type="text" name="nik" placeholder="16 digit NIK" required
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">No. HP / WhatsApp</label>
                            <input type="text" name="no_hp" placeholder="Contoh: 081298765432" required
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Alamat Lengkap (KTP)</label>
                        <textarea name="alamat" rows="2" placeholder="Jl. Pajajaran No. 45, Kota Bogor" required
                            class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600"></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Status Pelanggan</label>
                            <select name="status"
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                                <option value="Aman">🟢 Aman / Trusted (Whitelist)</option>
                                <option value="Bermasalah">🔴 Bermasalah / Blacklist</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Catatan / Alasan Blacklist</label>
                            <input type="text" name="catatan" placeholder="Contoh: Terlambat mengembalikan unit"
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Upload Foto E-KTP</label>
                            <input type="file" name="foto_ktp" accept="image/*"
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-2 text-slate-800">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Upload Foto SIM A</label>
                            <input type="file" name="foto_sim" accept="image/*"
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-2 text-slate-800">
                        </div>
                    </div>

                    <div
                        class="pt-4 pb-12 sm:pb-0 flex flex-col-reverse sm:flex-row justify-end gap-3 border-t border-slate-100">
                        <button type="button"
                            onclick="document.getElementById('form-penyewa-modal').classList.add('hidden')"
                            class="w-full sm:w-auto px-5 py-3 bg-slate-100 text-slate-600 font-bold text-xs rounded-xl hover:bg-slate-200 transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="w-full sm:w-auto px-5 py-3 bg-blue-600 text-white font-bold text-xs rounded-xl shadow-lg shadow-blue-600/20 hover:bg-blue-700 transition">
                            Simpan Data Penyewa
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL EDIT PENYEWA -->
        <div id="edit-penyewa-modal"
            class="hidden fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4">
            <div
                class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 space-y-6 max-h-[85vh] overflow-y-auto shadow-2xl border border-slate-200 mb-12 sm:mb-0">
                <div class="flex justify-between items-center border-b border-slate-100 pb-4">
                    <h3 class="font-extrabold text-lg text-slate-900">Edit Data Penyewa</h3>
                    <button onclick="document.getElementById('edit-penyewa-modal').classList.add('hidden')"
                        class="text-slate-400 hover:text-slate-600 font-bold p-2">✕</button>
                </div>

                <form id="edit-penyewa-form" action="" method="POST" enctype="multipart/form-data"
                    class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Nama Lengkap</label>
                            <input type="text" name="nama" id="edit_nama" required
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Pekerjaan</label>
                            <input type="text" name="pekerjaan" id="edit_pekerjaan"
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">NIK (Nomor KTP)</label>
                            <input type="text" name="nik" id="edit_nik" required
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">No. HP / WhatsApp</label>
                            <input type="text" name="no_hp" id="edit_no_hp" required
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Alamat Lengkap (KTP)</label>
                        <textarea name="alamat" id="edit_alamat" rows="2" required
                            class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600"></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Status Pelanggan</label>
                            <select name="status" id="edit_status"
                                class="w-full text-xs font-bold bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                                <option value="Aman">🟢 Aman / Trusted (Whitelist)</option>
                                <option value="Bermasalah">🔴 Bermasalah / Blacklist</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Catatan / Alasan Blacklist</label>
                            <input type="text" name="catatan" id="edit_catatan" placeholder="Sebab bermasalah"
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Ganti Foto E-KTP (Opsional)</label>
                            <input type="file" name="foto_ktp" accept="image/*"
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-2 text-slate-800">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Ganti Foto SIM A (Opsional)</label>
                            <input type="file" name="foto_sim" accept="image/*"
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-2 text-slate-800">
                        </div>
                    </div>

                    <div
                        class="pt-4 pb-12 sm:pb-0 flex flex-col-reverse sm:flex-row justify-end gap-3 border-t border-slate-100">
                        <button type="button"
                            onclick="document.getElementById('edit-penyewa-modal').classList.add('hidden')"
                            class="w-full sm:w-auto px-5 py-3 bg-slate-100 text-slate-600 font-bold text-xs rounded-xl hover:bg-slate-200 transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="w-full sm:w-auto px-5 py-3 bg-blue-600 text-white font-bold text-xs rounded-xl shadow-lg shadow-blue-600/20 hover:bg-blue-700 transition">
                            Perbarui Data
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- DAFTAR PENYEWA (TABEL UNTUK WEB / KARTU RESPONSIF UNTUK HP) -->
        <div class="bg-white rounded-3xl border border-slate-200/60 p-4 sm:p-6 shadow-sm">

            <!-- 1. TAMPILAN KARTU / LIST KHUSUS HP (Hanya tampil di layar kecil / md:hidden) -->
            <div class="space-y-4 md:hidden">
                @forelse($penyewas ?? [] as $penyewa)
                    <div
                        class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50 space-y-3 {{ ($penyewa->status ?? '') == 'Bermasalah' ? 'bg-rose-50/60 border-rose-200' : '' }}">

                        <!-- Header Kartu: Nama & Status -->
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <h4 class="font-extrabold text-sm text-slate-900">{{ $penyewa->nama }}</h4>
                                <span class="text-[11px] text-slate-500 font-medium">NIK: {{ $penyewa->nik }}</span>
                            </div>
                            <div>
                                @if (($penyewa->status ?? 'Aman') == 'Bermasalah')
                                    <span
                                        class="px-2.5 py-1 rounded-full text-[9px] font-extrabold bg-rose-100 text-rose-700 border border-rose-200">
                                        🚨 BLACKLIST
                                    </span>
                                @else
                                    <span
                                        class="px-2.5 py-1 rounded-full text-[9px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-200/60">
                                        🟢 Whitelist
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Detail Kontak & Pekerjaan -->
                        <div class="grid grid-cols-2 gap-2 text-xs pt-1 border-t border-slate-200/60">
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">No. WhatsApp / HP</span>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $penyewa->no_hp) }}"
                                    target="_blank" class="font-bold text-blue-600 hover:underline">
                                    {{ $penyewa->no_hp }} ↗
                                </a>
                            </div>
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">Pekerjaan</span>
                                <span class="font-semibold text-slate-700">{{ $penyewa->pekerjaan ?? '-' }}</span>
                            </div>
                        </div>

                        <!-- Catatan jika bermasalah -->
                        @if (($penyewa->status ?? '') == 'Bermasalah' && $penyewa->catatan)
                            <div class="text-[11px] bg-rose-100/70 text-rose-800 p-2 rounded-xl font-medium">
                                <strong>Catatan:</strong> {{ $penyewa->catatan }}
                            </div>
                        @endif

                        <!-- Dokumen & Tombol Aksi -->
                        <div class="flex items-center justify-between pt-2 border-t border-slate-200/60 gap-2">
                            <!-- Dokumen KTP & SIM (Tanpa /storage/) -->
                            <div class="flex items-center gap-1.5">
                                @if ($penyewa->foto_ktp)
                                    <a href="{{ asset($penyewa->foto_ktp) }}" target="_blank"
                                        class="px-2.5 py-1.5 bg-blue-50 text-blue-600 font-bold text-[10px] rounded-lg border border-blue-200 flex items-center gap-1">
                                        <span>🪪</span> KTP
                                    </a>
                                @else
                                    <span class="px-2 py-1.5 bg-slate-100 text-slate-400 text-[10px] rounded-lg">KTP
                                        (-)
                                    </span>
                                @endif

                                @if ($penyewa->foto_sim)
                                    <a href="{{ asset($penyewa->foto_sim) }}" target="_blank"
                                        class="px-2.5 py-1.5 bg-emerald-50 text-emerald-600 font-bold text-[10px] rounded-lg border border-emerald-200 flex items-center gap-1">
                                        <span>💳</span> SIM A
                                    </a>
                                @else
                                    <span class="px-2 py-1.5 bg-slate-100 text-slate-400 text-[10px] rounded-lg">SIM
                                        (-)</span>
                                @endif
                            </div>

                            <!-- Tombol Edit & Hapus -->
                            <div class="flex items-center gap-2">
                                <button onclick="openEditPenyewaModal({{ json_encode($penyewa) }})"
                                    class="px-3 py-1.5 bg-slate-900 text-white text-xs font-bold rounded-xl shadow-sm">
                                    Edit
                                </button>
                                <form action="{{ route('penyewa.destroy', $penyewa->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data penyewa {{ $penyewa->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-3 py-1.5 bg-rose-50 text-rose-600 text-xs font-bold rounded-xl border border-rose-200">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>

                    </div>
                @empty
                    <div class="py-8 text-center text-slate-400 font-medium text-xs">
                        Belum ada data penyewa terdaftar.
                    </div>
                @endforelse
            </div>


            <!-- 2. TAMPILAN TABEL KLASIK (Hanya tampil di layar Desktop / hidden md:block) -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                            <th class="py-3 px-4">Nama Penyewa & NIK</th>
                            <th class="py-3 px-4">Kontak & Pekerjaan</th>
                            <th class="py-3 px-4">Status / Verifikasi</th>
                            <th class="py-3 px-4 text-center">Dokumen (KTP & SIM)</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                        @forelse($penyewas ?? [] as $penyewa)
                            <tr
                                class="hover:bg-slate-50/80 transition {{ ($penyewa->status ?? '') == 'Bermasalah' ? 'bg-rose-50/40' : '' }}">
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-slate-900">{{ $penyewa->nama }}</div>
                                    <span class="text-[10px] text-slate-400">NIK: {{ $penyewa->nik }}</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-slate-800">{{ $penyewa->no_hp }}</div>
                                    <span
                                        class="text-[10px] text-slate-400">{{ $penyewa->pekerjaan ?? 'Karyawan' }}</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    @if (($penyewa->status ?? 'Aman') == 'Bermasalah')
                                        <div
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-rose-100 text-rose-700 border border-rose-200">
                                            <span>🚨 BLACKLIST</span>
                                        </div>
                                        @if ($penyewa->catatan)
                                            <div class="text-[10px] text-rose-600 font-semibold mt-0.5 line-clamp-1">
                                                Ket: {{ $penyewa->catatan }}
                                            </div>
                                        @endif
                                    @else
                                        <div
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600">
                                            <span>🟢 Whitelist (Aman)</span>
                                        </div>
                                    @endif
                                </td>
                                <!-- Dokumen KTP & SIM (Tanpa /storage/) -->
                                <td class="py-3.5 px-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        @if ($penyewa->foto_ktp)
                                            <a href="{{ asset($penyewa->foto_ktp) }}" target="_blank"
                                                class="px-2.5 py-1 bg-blue-50 text-blue-600 font-bold text-[10px] rounded-lg hover:bg-blue-100 transition">
                                                🪪 KTP
                                            </a>
                                        @else
                                            <span class="text-[10px] text-slate-300">KTP (-)</span>
                                        @endif

                                        @if ($penyewa->foto_sim)
                                            <a href="{{ asset($penyewa->foto_sim) }}" target="_blank"
                                                class="px-2.5 py-1 bg-emerald-50 text-emerald-600 font-bold text-[10px] rounded-lg hover:bg-emerald-100 transition">
                                                💳 SIM A
                                            </a>
                                        @else
                                            <span class="text-[10px] text-slate-300">SIM (-)</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <button onclick="openEditPenyewaModal({{ json_encode($penyewa) }})"
                                            class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold rounded-lg transition">
                                            Edit
                                        </button>

                                        <form action="{{ route('penyewa.destroy', $penyewa->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data penyewa {{ $penyewa->nama }}?')">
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
                                <td colspan="5" class="py-6 text-center text-slate-400 font-medium">Belum ada data
                                    penyewa terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (isset($penyewas) && method_exists($penyewas, 'links'))
                <div class="mt-4 pt-4 border-t border-slate-100">
                    {{ $penyewas->links() }}
                </div>
            @endif
        </div>

    </div>

    <script>
        function openEditPenyewaModal(penyewa) {
            document.getElementById('edit-penyewa-form').action = '/penyewa/' + penyewa.id;
            document.getElementById('edit_nama').value = penyewa.nama || '';
            document.getElementById('edit_pekerjaan').value = penyewa.pekerjaan || '';
            document.getElementById('edit_nik').value = penyewa.nik || '';
            document.getElementById('edit_no_hp').value = penyewa.no_hp || '';
            document.getElementById('edit_alamat').value = penyewa.alamat || '';
            document.getElementById('edit_status').value = penyewa.status || 'Aman';
            document.getElementById('edit_catatan').value = penyewa.catatan || '';

            document.getElementById('edit-penyewa-modal').classList.remove('hidden');
        }
    </script>
@endsection
