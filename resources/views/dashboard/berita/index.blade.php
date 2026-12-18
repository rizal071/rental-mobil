@extends('dashboard.layouts.main')

@section('title', 'Kelola Berita & Edukasi — Admin Rental Acropolis')

@push('styles')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">

    <style>
        .note-editor.note-frame {
            border-radius: 1rem !important;
            border: 1px solid #e2e8f0 !important;
            overflow: hidden;
            background-color: #f8fafc;
        }

        .note-toolbar {
            background-color: #f1f5f9 !important;
            border-bottom: 1px solid #e2e8f0 !important;
            padding: 8px !important;
        }

        .note-btn {
            background: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 0.5rem !important;
            color: #334155 !important;
            padding: 4px 8px !important;
            font-size: 12px !important;
        }

        .note-btn:hover {
            background: #e2e8f0 !important;
        }

        .note-editable {
            background-color: #ffffff !important;
            font-size: 13px !important;
            color: #1e293b !important;
            line-height: 1.6;
        }

        /* Perbaikan z-index Modal Summernote agar tidak tertutup backdrop abu-abu */
        .note-modal {
            z-index: 1050 !important;
        }

        .note-modal-backdrop {
            z-index: 1040 !important;
        }

        .note-modal .modal-dialog {
            z-index: 1051 !important;
        }
    </style>
@endpush

@section('content')
    <div class="space-y-6">

        <!-- Header & Action -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-extrabold text-2xl text-slate-900">Kelola Berita & Edukasi</h1>
                <p class="text-xs text-slate-500">Kelola publikasi artikel berita utama dan tips edukasi untuk website
                    publik.</p>
            </div>

            <button onclick="openModalBerita()"
                class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-2xl shadow-lg shadow-blue-600/20 transition flex items-center justify-center gap-2 shrink-0">
                <span>+ Tulis Artikel Baru</span>
            </button>
        </div>

        @if (session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-emerald-700 text-xs font-bold">
                {{ session('success') }}
            </div>
        @endif

        <!-- MODAL FORM TAMBAH BERITA -->
        <div id="form-berita-modal"
            class="hidden fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4">
            <div
                class="bg-white rounded-3xl max-w-3xl w-full p-6 sm:p-8 space-y-6 max-h-[85vh] overflow-y-auto shadow-2xl border border-slate-200 mb-12 sm:mb-0">
                <div class="flex justify-between items-center border-b border-slate-100 pb-4">
                    <h3 class="font-extrabold text-lg text-slate-900">Tambah Artikel Berita Baru</h3>
                    <button onclick="closeModalBerita()" class="text-slate-400 hover:text-slate-600 font-bold">✕</button>
                </div>

                <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data"
                    class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Judul Artikel</label>
                        <input type="text" name="judul" placeholder="Contoh: Syarat & Prosedur Lengkap Pembuatan SPK"
                            required
                            class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Posisi / Kategori Tampil</label>
                            <select name="kategori" required
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                                <option value="Panduan Utama">Panduan Utama (Berita Utama / Banner Atas)</option>
                                <option value="Berita & Tips">Berita & Tips (Kartu Kecil / Daftar Grid)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Penulis / Author</label>
                            <input type="text" name="penulis" value="Admin Rental" required
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Ringkasan Artikel (Excerpt)</label>
                        <textarea name="ringkasan" rows="2"
                            placeholder="Tuliskan ringkasan 2-3 kalimat yang akan tampil di kartu berita..." required
                            class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Isi Lengkap Artikel</label>
                        <textarea id="summernote_tambah" name="konten" required></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Gambar Sampul (Thumbnail)</label>
                        <input type="file" name="gambar" accept="image/*"
                            class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800 focus:outline-none focus:border-blue-600">
                    </div>

                    <div class="pt-4 pb-12 sm:pb-0 flex justify-end gap-3 border-t border-slate-100">
                        <button type="button" onclick="closeModalBerita()"
                            class="px-5 py-2.5 bg-slate-100 text-slate-600 font-bold text-xs rounded-xl hover:bg-slate-200 transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-5 py-2.5 bg-blue-600 text-white font-bold text-xs rounded-xl shadow-lg shadow-blue-600/20 hover:bg-blue-700 transition">
                            Publikasikan Artikel
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL FORM EDIT BERITA -->
        <div id="edit-berita-modal"
            class="hidden fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4">
            <div
                class="bg-white rounded-3xl max-w-3xl w-full p-6 sm:p-8 space-y-6 max-h-[85vh] overflow-y-auto shadow-2xl border border-slate-200 mb-12 sm:mb-0">
                <div class="flex justify-between items-center border-b border-slate-100 pb-4">
                    <h3 class="font-extrabold text-lg text-slate-900">Edit Artikel Berita</h3>
                    <button onclick="closeEditModalBerita()"
                        class="text-slate-400 hover:text-slate-600 font-bold">✕</button>
                </div>

                <form id="edit-berita-form" action="" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Judul Artikel</label>
                        <input type="text" id="edit_judul" name="judul" required
                            class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Posisi / Kategori Tampil</label>
                            <select id="edit_kategori" name="kategori" required
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                                <option value="Panduan Utama">Panduan Utama (Berita Utama / Banner Atas)</option>
                                <option value="Berita & Tips">Berita & Tips (Kartu Kecil / Daftar Grid)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Penulis / Author</label>
                            <input type="text" id="edit_penulis" name="penulis" required
                                class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Ringkasan Artikel (Excerpt)</label>
                        <textarea id="edit_ringkasan" name="ringkasan" rows="2" required
                            class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:outline-none focus:border-blue-600"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Isi Lengkap Artikel</label>
                        <textarea id="summernote_edit" name="konten" required></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Ganti Gambar Sampul (Opsional)</label>
                        <input type="file" name="gambar" accept="image/*"
                            class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-slate-800 focus:outline-none focus:border-blue-600">
                    </div>

                    <div class="pt-4 pb-12 sm:pb-0 flex justify-end gap-3 border-t border-slate-100">
                        <button type="button" onclick="closeEditModalBerita()"
                            class="px-5 py-2.5 bg-slate-100 text-slate-600 font-bold text-xs rounded-xl hover:bg-slate-200 transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-5 py-2.5 bg-blue-600 text-white font-bold text-xs rounded-xl shadow-lg shadow-blue-600/20 hover:bg-blue-700 transition">
                            Perbarui Artikel
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- TABEL DAFTAR ARTIKEL BERITA (Responsive: Card di HP, Table di Desktop) -->
        <div class="bg-white rounded-3xl border border-slate-200/60 p-4 sm:p-6 shadow-sm">

            <!-- TAMPILAN DESKTOP (Tidak Berubah) -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                            <th class="py-3 px-4">Artikel & Sampul</th>
                            <th class="py-3 px-4">Posisi Kategori</th>
                            <th class="py-3 px-4">Penulis & Tanggal</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                        @forelse($beritas ?? [] as $item)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3.5 px-4 max-w-sm">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-14 h-10 rounded-xl bg-slate-100 overflow-hidden shrink-0 border border-slate-200">
                                            @if ($item->gambar)
                                                <img src="{{ asset($item->gambar) }}" alt="{{ $item->judul }}"
                                                    class="w-full h-full object-cover">
                                            @else
                                                <div
                                                    class="w-full h-full flex items-center justify-center text-slate-400 font-bold text-[9px]">
                                                    NO IMG</div>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-900 line-clamp-1">{{ $item->judul }}</div>
                                            <span
                                                class="text-[10px] text-slate-400 line-clamp-1">{{ $item->ringkasan }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    @if ($item->kategori == 'Panduan Utama')
                                        <span
                                            class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-600 border border-blue-200">
                                            ⭐ Panduan Utama
                                        </span>
                                    @else
                                        <span
                                            class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">
                                            📰 Berita & Tips
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-slate-800">{{ $item->penulis ?? 'Admin' }}</div>
                                    <span
                                        class="text-[10px] text-slate-400">{{ date('d M Y', strtotime($item->created_at)) }}</span>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span
                                        class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600">
                                        Published
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <button onclick="openEditModalBerita({{ json_encode($item) }})"
                                            class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold rounded-lg transition">
                                            Edit
                                        </button>

                                        <form action="{{ route('admin.berita.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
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
                                <td colspan="5" class="py-6 text-center text-slate-400 font-medium">Belum ada artikel
                                    dipublikasikan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- TAMPILAN MOBILE / HP -->
            <div class="md:hidden space-y-3">
                @forelse($beritas ?? [] as $item)
                    <div class="bg-slate-50/80 border border-slate-200/80 rounded-2xl p-4 space-y-3 shadow-sm">

                        <!-- Header Card: Kategori & Status -->
                        <div class="flex items-center justify-between">
                            @if ($item->kategori == 'Panduan Utama')
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-600 border border-blue-200">
                                    ⭐ Panduan Utama
                                </span>
                            @else
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-200/70 text-slate-700">
                                    📰 Berita & Tips
                                </span>
                            @endif

                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600">
                                Published
                            </span>
                        </div>

                        <!-- Konten Utama: Gambar & Judul -->
                        <div class="flex items-start gap-3">
                            <div
                                class="w-16 h-12 rounded-xl bg-slate-200 overflow-hidden shrink-0 border border-slate-200">
                                @if ($item->gambar)
                                    <img src="{{ asset($item->gambar) }}" alt="{{ $item->judul }}"
                                        class="w-full h-full object-cover">
                                @else
                                    <div
                                        class="w-full h-full flex items-center justify-center text-slate-400 font-bold text-[9px]">
                                        NO IMG</div>
                                @endif
                            </div>
                            <div class="space-y-0.5 min-w-0 flex-1">
                                <h4 class="font-bold text-slate-900 text-xs line-clamp-2 leading-snug">{{ $item->judul }}
                                </h4>
                                <p class="text-[10px] text-slate-400">Oleh {{ $item->penulis ?? 'Admin' }} •
                                    {{ date('d M Y', strtotime($item->created_at)) }}</p>
                            </div>
                        </div>

                        <!-- Tombol Aksi HP (Edit & Hapus) -->
                        <div class="pt-2 border-t border-slate-200/60 flex items-center justify-end gap-2">
                            <button onclick="openEditModalBerita({{ json_encode($item) }})"
                                class="flex-1 py-2 bg-blue-50 hover:bg-blue-100 text-blue-600 text-xs font-bold rounded-xl transition text-center">
                                Edit Artikel
                            </button>

                            <form action="{{ route('admin.berita.destroy', $item->id) }}" method="POST" class="flex-1"
                                onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-full py-2 bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold rounded-xl transition text-center">
                                    Hapus
                                </button>
                            </form>
                        </div>

                    </div>
                @empty
                    <div class="py-8 text-center text-slate-400 text-xs font-medium">
                        Belum ada artikel dipublikasikan.
                    </div>
                @endforelse
            </div>

            <!-- Paginasi -->
            @if (isset($beritas) && method_exists($beritas, 'links'))
                <div class="mt-4">
                    {{ $beritas->links() }}
                </div>
            @endif
        </div>

    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <script>
        $(document).ready(function() {
            // Config Summernote Tambah
            $('#summernote_tambah').summernote({
                placeholder: 'Tuliskan isi berita di sini...',
                tabsize: 2,
                height: 300,
                dialogsInBody: true,
                dialogsFade: true,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });

            // Config Summernote Edit
            $('#summernote_edit').summernote({
                placeholder: 'Tuliskan isi berita di sini...',
                tabsize: 2,
                height: 300,
                dialogsInBody: true,
                dialogsFade: true,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });
        });

        function openModalBerita() {
            document.getElementById('form-berita-modal').classList.remove('hidden');
        }

        function closeModalBerita() {
            document.getElementById('form-berita-modal').classList.add('hidden');
        }

        function openEditModalBerita(item) {
            document.getElementById('edit-berita-form').action = '/admin-berita/' + item.id;

            document.getElementById('edit_judul').value = item.judul || '';
            document.getElementById('edit_kategori').value = item.kategori || 'Berita & Tips';
            document.getElementById('edit_penulis').value = item.penulis || 'Admin Rental';
            document.getElementById('edit_ringkasan').value = item.ringkasan || '';

            $('#summernote_edit').summernote('code', item.konten || '');

            document.getElementById('edit-berita-modal').classList.remove('hidden');
        }

        function closeEditModalBerita() {
            document.getElementById('edit-berita-modal').classList.add('hidden');
        }
    </script>
@endpush
