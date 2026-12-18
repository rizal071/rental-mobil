<div id="servis-modal" class="hidden fixed inset-0 z-50 bg-slate-900/40 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full p-5 space-y-4 shadow-xl border border-slate-200">
        <div class="flex justify-between items-center border-b border-slate-100 pb-3">
            <h3 class="font-semibold text-sm text-slate-900">Tambah Jadwal Servis</h3>
            <button type="button" onclick="closeModal('servis-modal')"
                class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition"
                aria-label="Tutup"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                </svg></button>
        </div>

        <form action="{{ route('servis.store') }}" method="POST" class="space-y-3.5">
            @csrf
            <div>
                <label class="{{ $lbl }}">Unit Mobil</label>
                <select name="mobil_id" id="servis_mobil_id" required class="{{ $inp }}">
                    <option value="">-- Pilih Unit Mobil --</option>
                    @foreach ($mobils ?? [] as $m)
                        <option value="{{ $m->id }}">{{ $m->merk_tipe }} ({{ $m->plat_nomor }})</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="{{ $lbl }}">Tanggal & Jam Mulai</label>
                    <input type="datetime-local" name="tgl_mulai" required class="{{ $inp }}">
                </div>
                <div>
                    <label class="{{ $lbl }}">Tanggal & Jam Selesai</label>
                    <input type="datetime-local" name="tgl_selesai" required class="{{ $inp }}">
                </div>
            </div>
            <div>
                <label class="{{ $lbl }}">Keterangan</label>
                <input type="text" name="keterangan" maxlength="150" placeholder="Contoh: Ganti oli, tune up"
                    class="{{ $inp }}">
            </div>
            <div class="pt-3 flex justify-end gap-2.5 border-t border-slate-100">
                <button type="button" onclick="closeModal('servis-modal')"
                    class="px-4 py-2 bg-white border border-slate-200 text-slate-600 font-medium text-xs rounded-lg hover:bg-slate-50 transition">Batal</button>
                <button type="submit"
                    class="px-4 py-2 bg-slate-900 text-white font-medium text-xs rounded-lg hover:bg-slate-800 transition">Simpan
                    servis</button>
            </div>
        </form>
    </div>
</div>
