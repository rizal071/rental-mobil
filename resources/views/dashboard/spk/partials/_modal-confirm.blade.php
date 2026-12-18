<!-- ========================================== -->
<!-- MODAL KUSTOM KONFIRMASI UNIVERSAL -->
<!-- ========================================== -->
<div id="universal-confirm-modal"
    class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-sm w-full p-6 space-y-5 shadow-2xl border border-slate-100 text-center">
        <div id="confirm_icon_box"
            class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl mx-auto font-bold">
            ⚠️
        </div>

        <div class="space-y-2">
            <h3 id="confirm_title" class="font-extrabold text-base text-slate-900">Konfirmasi Aksi</h3>
            <p id="confirm_message" class="text-xs text-slate-500 leading-relaxed">
                Apakah Anda yakin ingin melanjutkan tindakan ini?
            </p>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="button" onclick="closeConfirmModal()"
                class="w-1/2 py-3 bg-slate-100 text-slate-600 font-extrabold text-xs rounded-2xl hover:bg-slate-200 transition">
                Batal
            </button>
            <button type="button" id="confirm_btn_submit" onclick=""
                class="w-1/2 py-3 bg-rose-600 text-white font-extrabold text-xs rounded-2xl shadow-lg shadow-rose-500/20 hover:bg-rose-700 transition">
                Ya, Lanjutkan
            </button>
        </div>
    </div>
</div>
