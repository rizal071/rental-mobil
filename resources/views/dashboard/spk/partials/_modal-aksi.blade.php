<div id="action-spk-modal" class="hidden fixed inset-0 z-50 bg-slate-900/40 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-sm w-full shadow-xl border border-slate-200 max-h-[90vh] overflow-y-auto">
        <div class="flex items-start justify-between px-5 pt-4 pb-3 border-b border-slate-100">
            <div>
                <h3 class="font-semibold text-sm text-slate-900">Kelola Reservasi</h3>
                <p id="modal_sub_spk" class="text-xs text-slate-500 mt-0.5"></p>
            </div>
            <button type="button" onclick="closeModal('action-spk-modal')"
                class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition"
                aria-label="Tutup">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </div>

        <dl class="px-5 py-4 space-y-2.5 text-xs">
            <div class="flex justify-between gap-4">
                <dt class="text-slate-500">Penyewa</dt>
                <dd id="modal_penyewa_nama" class="font-medium text-slate-900 text-right">-</dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-slate-500">Mobil</dt>
                <dd id="modal_mobil_nama" class="font-medium text-slate-900 text-right">-</dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-slate-500">Masa sewa</dt>
                <dd id="modal_masa_sewa" class="font-medium text-slate-900 text-right">-</dd>
            </div>
        </dl>

        {{-- ================= PEMBAYARAN ================= --}}
        <div id="pay-section" class="hidden px-5 pb-4 space-y-3">
            <div class="rounded-lg border border-slate-200 bg-slate-50 p-3 text-xs space-y-1">
                <div class="flex justify-between"><span class="text-slate-500">Total</span><span id="pay_total"
                        class="font-medium text-slate-900">-</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Sudah dibayar</span><span id="pay_paid"
                        class="font-medium text-emerald-700">-</span></div>
                <div class="flex justify-between border-t border-slate-200 pt-1"><span
                        class="text-slate-500">Sisa</span><span id="pay_sisa"
                        class="font-semibold text-slate-900">-</span></div>
            </div>

            <div id="pay-lunas-note"
                class="hidden p-2.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs text-center font-medium">
                Pembayaran sudah lunas.
            </div>

            <div id="pay-actions" class="space-y-3">
                {{-- Catat pembayaran manual (tunai / transfer) --}}
                <form id="form_catat" action="" method="POST" class="space-y-2">
                    @csrf
                    <p class="text-[11px] font-semibold text-slate-700 uppercase">Catat pembayaran masuk (tunai /
                        transfer)</p>
                    <div class="flex gap-2">
                        <button type="button" id="btn_isi_dp" onclick="payIsi('dp')"
                            class="flex-1 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-medium rounded-lg border border-blue-200 transition">
                            Isi DP 50%
                        </button>
                        <button type="button" onclick="payIsi('lunas')"
                            class="flex-1 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-medium rounded-lg border border-emerald-200 transition">
                            Isi Lunas (sisa)
                        </button>
                    </div>
                    <input type="number" name="jumlah" id="pay_jumlah" min="1" required
                        placeholder="Jumlah (Rp)" class="{{ $inp }}">
                    <select name="metode" required class="{{ $inp }}">
                        <option value="Tunai">Tunai</option>
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                    <input type="text" name="catatan" maxlength="150" placeholder="Catatan (opsional)"
                        class="{{ $inp }}">
                    <button type="submit"
                        class="w-full py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-medium rounded-lg transition">
                        Simpan pembayaran
                    </button>
                </form>

                {{-- Buat link bayar online (Midtrans) --}}
                <form id="form_buat_link" action="" method="POST"
                    class="space-y-2 border-t border-slate-100 pt-3">
                    @csrf
                    <p class="text-[11px] font-semibold text-slate-700 uppercase">Link bayar online (Midtrans)</p>
                    <div class="flex gap-2">
                        <button type="submit" name="tipe" value="DP" data-for="baru"
                            class="flex-1 py-1.5 bg-white hover:bg-slate-50 text-slate-700 text-xs font-medium rounded-lg border border-slate-200 transition">
                            Link DP 50%
                        </button>
                        <button type="submit" name="tipe" value="Penuh" data-for="baru"
                            class="flex-1 py-1.5 bg-white hover:bg-slate-50 text-slate-700 text-xs font-medium rounded-lg border border-slate-200 transition">
                            Link Lunas
                        </button>
                        <button type="submit" name="tipe" value="Pelunasan" data-for="lanjut"
                            class="hidden flex-1 py-1.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-medium rounded-lg transition">
                            Buat link pelunasan
                        </button>
                    </div>
                    <div id="pay_links" class="space-y-1.5"></div>
                </form>
            </div>
        </div>

        <form id="form_konfirmasi" action="" method="POST" class="px-5 pb-3 hidden">
            @csrf
            <button type="submit"
                class="w-full py-2 bg-amber-500 hover:bg-amber-600 text-white text-xs font-medium rounded-lg transition">
                Konfirmasi SPK (ini masih draft)
            </button>
        </form>

        <div class="px-5 pb-5 space-y-2">
            <a id="btn_cetak_pdf" href="#" target="_blank"
                class="block w-full py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-medium rounded-lg text-center transition">
                Cetak dokumen SPK
            </a>
            <button type="button" onclick="openEditFromActionModal()"
                class="w-full py-2 bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-medium rounded-lg transition">
                Edit jadwal & data
            </button>

            <!-- FORM DELETE DENGAN MODAL KONFIRMASI KUSTOM -->
            <form id="form_delete_spk" action="" method="POST">
                @csrf
                @method('DELETE')
                <button type="button"
                    onclick="openConfirmModal('Hapus Data SPK Ini?', 'Tindakan ini tidak dapat dibatalkan. Status mobil akan otomatis dikembalikan menjadi Tersedia.', 'form_delete_spk', 'danger')"
                    class="w-full py-2 text-xs font-medium text-slate-500 hover:text-red-600 rounded-lg transition">
                    Hapus reservasi
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    (function() {
        const URL_CATAT = @json(route('pembayaran.catat', '__ID__'));
        const URL_BUAT = @json(route('pembayaran.buat', '__ID__'));
        const URL_BAYAR = @json(url('/bayar'));
        const rp = n => 'Rp ' + Number(n || 0).toLocaleString('id-ID');
        const el = id => document.getElementById(id);
        let ctx = {
            total: 0,
            paid: 0,
            sisa: 0
        };

        // Tombol "Isi DP 50%" dan "Isi Lunas": hanya mengisi kolom jumlah, admin masih bisa mengubahnya
        window.payIsi = function(jenis) {
            const nilai = jenis === 'dp' ? Math.min(Math.ceil(ctx.total * 0.5), ctx.sisa) : ctx.sisa;
            el('pay_jumlah').value = nilai > 0 ? nilai : '';
        };

        function salin(teks, tombol) {
            const ok = () => {
                const lama = tombol.textContent;
                tombol.textContent = 'Tersalin';
                setTimeout(() => tombol.textContent = lama, 1500);
            };
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(teks).then(ok).catch(() => window.prompt('Salin link:', teks));
            } else {
                window.prompt('Salin link:', teks);
            }
        }

        function barisLink(p, spk) {
            const url = URL_BAYAR + '/' + p.order_id;

            const row = document.createElement('div');
            row.className =
                'flex items-center justify-between gap-2 text-[11px] bg-slate-50 border border-slate-200 rounded-lg px-2.5 py-1.5';

            const label = document.createElement('span');
            label.className = 'text-slate-600 truncate';
            label.textContent = p.tipe + ' · ' + rp(p.jumlah);
            row.appendChild(label);

            const aksi = document.createElement('div');
            aksi.className = 'flex items-center gap-1.5 shrink-0';

            const btnSalin = document.createElement('button');
            btnSalin.type = 'button';
            btnSalin.className =
                'px-2 py-0.5 rounded-md bg-white border border-slate-200 text-slate-700 font-medium hover:bg-slate-100';
            btnSalin.textContent = 'Salin';
            btnSalin.addEventListener('click', () => salin(url, btnSalin));
            aksi.appendChild(btnSalin);

            let hp = String((spk.penyewa && spk.penyewa.no_hp) || '').replace(/\D/g, '');
            if (hp.startsWith('0')) hp = '62' + hp.slice(1);
            if (hp) {
                const nama = (spk.penyewa && spk.penyewa.nama) || '';
                const pesan = 'Halo ' + nama + ', berikut link pembayaran ' + p.tipe + ' sebesar ' + rp(p.jumlah) +
                    ' untuk ' + spk.nomor_spk + ':\n' + url;
                const wa = document.createElement('a');
                wa.href = 'https://wa.me/' + hp + '?text=' + encodeURIComponent(pesan);
                wa.target = '_blank';
                wa.rel = 'noopener';
                wa.className = 'px-2 py-0.5 rounded-md bg-emerald-600 text-white font-medium hover:bg-emerald-700';
                wa.textContent = 'WA';
                aksi.appendChild(wa);
            }

            row.appendChild(aksi);
            return row;
        }

        function isiPembayaran(spk) {
            const sec = el('pay-section');

            // Wajib: SpkController@index memuat relasi 'pembayarans'
            if (!spk || !Array.isArray(spk.pembayarans) || spk.status === 'Dibatalkan') {
                sec.classList.add('hidden');
                return;
            }

            const total = Number(spk.total_biaya) || 0;
            const paid = spk.pembayarans
                .filter(p => p.status === 'paid')
                .reduce((a, p) => a + Number(p.jumlah || 0), 0);
            const sisa = Math.max(0, total - paid);
            ctx = {
                total,
                paid,
                sisa
            };

            el('pay_total').textContent = rp(total);
            el('pay_paid').textContent = rp(paid);
            el('pay_sisa').textContent = rp(sisa);

            el('form_catat').action = URL_CATAT.replace('__ID__', spk.id);
            el('form_buat_link').action = URL_BUAT.replace('__ID__', spk.id);
            el('pay_jumlah').value = '';

            const lunas = sisa <= 0;
            el('pay-lunas-note').classList.toggle('hidden', !lunas);
            el('pay-actions').classList.toggle('hidden', lunas);

            // Belum ada uang masuk: tawarkan DP / Lunas. Sudah ada DP: tawarkan pelunasan saja.
            const sudahAdaDp = paid > 0;
            el('btn_isi_dp').classList.toggle('hidden', sudahAdaDp);
            document.querySelectorAll('#form_buat_link [data-for="baru"]').forEach(b => b.classList.toggle('hidden',
                sudahAdaDp));
            document.querySelectorAll('#form_buat_link [data-for="lanjut"]').forEach(b => b.classList.toggle(
                'hidden', !sudahAdaDp));

            const box = el('pay_links');
            box.innerHTML = '';
            spk.pembayarans
                .filter(p => p.status === 'pending' && p.sumber === 'midtrans')
                .forEach(p => box.appendChild(barisLink(p, spk)));

            sec.classList.remove('hidden');
        }

        // Bungkus openActionModal milik reservasi.js setelah semua script termuat
        document.addEventListener('DOMContentLoaded', function() {
            const asli = window.openActionModal;
            if (typeof asli !== 'function') return;
            window.openActionModal = function(spk) {
                asli.apply(this, arguments);
                isiPembayaran(spk);
            };
        });
    })();
</script>
