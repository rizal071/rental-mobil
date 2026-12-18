<div id="form-spk-modal" class="hidden fixed inset-0 z-50 bg-slate-900/40 flex items-center justify-center p-4">
    <div
        class="bg-white rounded-xl max-w-2xl w-full p-5 space-y-4 max-h-[88vh] overflow-y-auto shadow-xl border border-slate-200">
        <div class="flex justify-between items-center border-b border-slate-100 pb-3">
            <h3 class="font-semibold text-sm text-slate-900">Tambah Reservasi Baru</h3>
            <button type="button" onclick="closeModal('form-spk-modal')"
                class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition"
                aria-label="Tutup"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                </svg></button>
        </div>

        <form action="{{ route('spk.store') }}" method="POST" class="space-y-3.5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="{{ $lbl }}">Nomor SPK</label>
                    <input type="text" name="nomor_spk"
                        value="SPK/ACR/{{ date('Y') }}/{{ sprintf('%03d', rand(1, 999)) }}" required
                        class="{{ $inp }}">
                </div>
                <div>
                    <label class="{{ $lbl }}">Penyewa (Pihak Kedua)</label>
                    <select name="penyewa_id" required class="{{ $inp }}">
                        <option value="">-- Pilih Penyewa Terdaftar --</option>
                        @foreach ($penyewas ?? [] as $p)
                            <option value="{{ $p->id }}" {{ $p->status == 'Bermasalah' ? 'disabled' : '' }}>
                                {{ $p->nama }} (NIK: {{ $p->nik }})
                                {{ $p->status == 'Bermasalah' ? '(Blacklist)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="{{ $lbl }}">Unit Mobil</label>
                <select name="mobil_id" id="create_mobil_id" required class="{{ $inp }}">
                    <option value="">-- Pilih Unit Mobil --</option>
                    @foreach ($mobils ?? [] as $m)
                        <option value="{{ $m->id }}">{{ $m->merk_tipe }} ({{ $m->plat_nomor }})</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="{{ $lbl }}">Wilayah Tarif</label>
                    <select name="wilayah" id="create_wilayah" required class="{{ $inp }}">
                        <option value="Jabodetabek">Jabodetabek (Rp 400.000/hari)</option>
                        <option value="Luar Jabodetabek">Luar Jabodetabek (Rp 500.000/hari)</option>
                    </select>
                </div>
                <div>
                    <label class="{{ $lbl }}">Tujuan / Kota</label>
                    <input type="text" name="tujuan_kota" id="create_tujuan_kota" maxlength="100" required
                        placeholder="Contoh: Bandung, Puncak, Bogor" class="{{ $inp }}">
                </div>
                <div><label class="flex items-center gap-2 text-xs font-medium text-slate-700">
                        <input type="checkbox" name="dengan_supir" value="1" id="create_dengan_supir"
                            class="rounded border-slate-300">
                        Dengan supir (+ Rp {{ number_format(config('tarif.supir_per_hari'), 0, ',', '.') }}/hari)
                    </label>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="{{ $lbl }}">Tanggal & Jam Mulai</label>
                    <input type="datetime-local" name="tgl_mulai" id="create_tgl_mulai" required
                        class="{{ $inp }}">
                </div>
                <div>
                    <label class="{{ $lbl }}">Tanggal & Jam Selesai</label>
                    <input type="datetime-local" name="tgl_selesai" id="create_tgl_selesai" required
                        class="{{ $inp }}">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="{{ $lbl }}">Total Biaya (otomatis)</label>
                    <input type="text" id="create_total_biaya" readonly value="Rp 0"
                        class="{{ $inp }} bg-slate-100 font-semibold">
                    <p id="create_rincian" class="text-[11px] text-slate-500 mt-1">Isi tanggal mulai dan selesai.</p>
                </div>
                <div>
                    <label class="{{ $lbl }}">Status Pembayaran</label>
                    <select name="status_pembayaran" required class="{{ $inp }}">
                        <option value="DP 50%">DP 50%</option>
                        <option value="Lunas">Lunas</option>
                        <option value="Belum Bayar">Belum Bayar</option>
                    </select>
                </div>
            </div>

            <div class="pt-3 flex justify-end gap-2.5 border-t border-slate-100">
                <button type="button" onclick="closeModal('form-spk-modal')"
                    class="px-4 py-2 bg-white border border-slate-200 text-slate-600 font-medium text-xs rounded-lg hover:bg-slate-50 transition">Batal</button>
                <button type="submit"
                    class="px-4 py-2 bg-slate-900 text-white font-medium text-xs rounded-lg hover:bg-slate-800 transition">Simpan
                    reservasi</button>
            </div>
        </form>
    </div>
</div>
