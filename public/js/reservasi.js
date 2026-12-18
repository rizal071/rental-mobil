const {
    col: COL,
    days: DAYS,
    monthStart: MONTH_START,
    bulan: EXPORT_BULAN,
    tahun: EXPORT_TAHUN,
    exportRows: EXPORT_ROWS,
    tarif: TARIF,
} = window.RESERVASI;

let currentActiveSpk = null;

const rp = (n) => "Rp " + Number(n).toLocaleString("id-ID");

// ===== Hitung biaya otomatis =====
function hitungBiaya(prefix) {
    const m = document.getElementById(prefix + "_tgl_mulai").value;
    const s = document.getElementById(prefix + "_tgl_selesai").value;
    const wilayah = document.getElementById(prefix + "_wilayah").value;
    const out = document.getElementById(prefix + "_total_biaya");
    const info = document.getElementById(prefix + "_rincian");

    if (!m || !s) {
        if (out) out.value = rp(0);
        if (info) info.textContent = "Isi tanggal mulai dan selesai.";
        return;
    }

    const detik = (new Date(s) - new Date(m)) / 1000;
    if (detik <= 0) {
        if (out) out.value = rp(0);
        if (info) info.textContent = "Tanggal selesai harus setelah mulai.";
        return;
    }

    let hari = Math.floor(detik / 86400);
    const sisaJam = (detik - hari * 86400) / 3600;
    let setHari = 0;

    if (sisaJam > 0) {
        if (sisaJam <= TARIF.batas_set_hari_jam) setHari = 1;
        else hari++;
    }
    if (hari === 0 && setHari === 0) setHari = 1;

    const tarifHari = TARIF.harian[wilayah] ?? TARIF.harian["Jabodetabek"];
    const supirEl = document.getElementById(prefix + "_dengan_supir");
    const supir = supirEl ? supirEl.checked : false;
    const biayaSupir = supir ? (hari + setHari) * TARIF.supir_per_hari : 0;
    const total = hari * tarifHari + setHari * TARIF.set_hari + biayaSupir;

    const bagian = [];
    if (hari) bagian.push(hari + " hari × " + rp(tarifHari));
    if (setHari) bagian.push(setHari + " set hari × " + rp(TARIF.set_hari));
    if (supir) bagian.push("supir " + rp(biayaSupir));

    if (out) out.value = rp(total);
    if (info) info.textContent = bagian.join(" + ");
}

["create", "edit"].forEach((p) => {
    ["tgl_mulai", "tgl_selesai", "wilayah", "dengan_supir"].forEach((f) => {
        const el = document.getElementById(p + "_" + f);
        if (el) {
            el.addEventListener("input", () => hitungBiaya(p));
            el.addEventListener("change", () => hitungBiaya(p));
        }
    });
});

// ===== Modal umum =====
function closeModal(id) {
    document.getElementById(id).classList.add("hidden");
}

function openCreateModal(mobilId = "", start = "", end = "") {
    document.getElementById("create_mobil_id").value = mobilId;
    document.getElementById("create_tgl_mulai").value = start;
    document.getElementById("create_tgl_selesai").value = end;
    document.getElementById("create_tujuan_kota").value = "";

    const supirEl = document.getElementById("create_dengan_supir");
    if (supirEl) supirEl.checked = false;

    hitungBiaya("create");
    document.getElementById("form-spk-modal").classList.remove("hidden");
}

// ===== Servis =====
function openServisModal(mobilId = "") {
    document.getElementById("servis_mobil_id").value = mobilId;
    document.getElementById("servis-modal").classList.remove("hidden");
}

function hapusServis(id) {
    if (!confirm("Hapus jadwal servis ini?")) return;
    const f = document.getElementById("form_hapus_servis");
    f.action = "/servis/" + id;
    f.submit();
}

// ===== Modal aksi SPK =====
function openActionModal(spk) {
    currentActiveSpk = spk;

    document.getElementById("modal_sub_spk").innerText = spk.nomor_spk || "-";
    document.getElementById("modal_penyewa_nama").innerText = spk.penyewa
        ? spk.penyewa.nama
        : "-";
    document.getElementById("modal_mobil_nama").innerText = spk.mobil
        ? spk.mobil.merk_tipe + " (" + spk.mobil.plat_nomor + ")"
        : "-";

    const mulai = spk.tgl_mulai
        ? spk.tgl_mulai.replace("T", " ").substring(0, 16)
        : "-";
    const selesai = spk.tgl_selesai
        ? spk.tgl_selesai.replace("T", " ").substring(0, 16)
        : "-";
    document.getElementById("modal_masa_sewa").innerText =
        mulai + " s.d " + selesai;

    document.getElementById("btn_cetak_pdf").href = "/spk/" + spk.id + "/cetak";
    document.getElementById("form_delete_spk").action = "/spk/" + spk.id;

    const konf = document.getElementById("form_konfirmasi");
    if (konf) {
        konf.action = "/spk/" + spk.id + "/konfirmasi";
        konf.classList.toggle(
            "hidden",
            !spk.status || spk.status === "Terkonfirmasi",
        );
    }

    document.getElementById("action-spk-modal").classList.remove("hidden");
}

function openEditFromActionModal() {
    closeModal("action-spk-modal");
    if (!currentActiveSpk) return;
    const spk = currentActiveSpk;

    document.getElementById("edit-spk-form").action = "/spk/" + spk.id;
    document.getElementById("edit_nomor_spk").value = spk.nomor_spk || "";
    document.getElementById("edit_penyewa_id").value = spk.penyewa_id || "";
    document.getElementById("edit_mobil_id").value = spk.mobil_id || "";
    document.getElementById("edit_wilayah").value =
        spk.wilayah || "Jabodetabek";

    const editSupir = document.getElementById("edit_dengan_supir");
    if (editSupir) editSupir.checked = !!spk.dengan_supir;

    document.getElementById("edit_tujuan_kota").value = spk.tujuan_kota || "";
    document.getElementById("edit_status_pembayaran").value =
        spk.status_pembayaran || "DP 50%";

    if (spk.tgl_mulai) {
        document.getElementById("edit_tgl_mulai").value = spk.tgl_mulai
            .replace(" ", "T")
            .substring(0, 16);
    }
    if (spk.tgl_selesai) {
        document.getElementById("edit_tgl_selesai").value = spk.tgl_selesai
            .replace(" ", "T")
            .substring(0, 16);
    }

    hitungBiaya("edit");
    document.getElementById("edit-spk-modal").classList.remove("hidden");
}

// ===== Modal Konfirmasi Universal (Edit/Hapus) =====
function openConfirmModal(title, message, formId, type = "danger") {
    closeModal("action-spk-modal");

    document.getElementById("confirm_title").innerText = title;
    document.getElementById("confirm_message").innerText = message;

    const submitBtn = document.getElementById("confirm_btn_submit");
    submitBtn.setAttribute(
        "onclick",
        `document.getElementById('${formId}').submit()`,
    );

    const iconBox = document.getElementById("confirm_icon_box");
    if (type === "primary") {
        iconBox.className =
            "w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl mx-auto font-bold";
        iconBox.innerHTML = "ℹ️";
        submitBtn.className =
            "w-1/2 py-3 bg-blue-600 text-white font-extrabold text-xs rounded-2xl shadow-lg shadow-blue-500/20 hover:bg-blue-700 transition";
        submitBtn.innerText = "Ya, Simpan";
    } else {
        iconBox.className =
            "w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl mx-auto font-bold";
        iconBox.innerHTML = "⚠️";
        submitBtn.className =
            "w-1/2 py-3 bg-rose-600 text-white font-extrabold text-xs rounded-2xl shadow-lg shadow-rose-500/20 hover:bg-rose-700 transition";
        submitBtn.innerText = "Ya, Hapus";
    }

    document
        .getElementById("universal-confirm-modal")
        .classList.remove("hidden");
}

function closeConfirmModal() {
    document.getElementById("universal-confirm-modal").classList.add("hidden");
}

// ===== Util tanggal =====
function dayStr(i) {
    const d = new Date(MONTH_START + "T00:00:00");
    d.setDate(d.getDate() + i);
    const p = (n) => String(n).padStart(2, "0");
    return d.getFullYear() + "-" + p(d.getMonth() + 1) + "-" + p(d.getDate());
}

// ===== Ekspor SPK (Excel .xlsx) =====
async function exportSpk() {
    if (!EXPORT_ROWS.length) {
        alert("Tidak ada SPK pada bulan ini.");
        return;
    }
    if (typeof ExcelJS === "undefined") {
        alert(
            "Library Excel belum termuat. Periksa koneksi internet lalu coba lagi.",
        );
        return;
    }

    const wb = new ExcelJS.Workbook();
    const ws = wb.addWorksheet(EXPORT_BULAN, {
        views: [{ state: "frozen", ySplit: 4, showGridLines: false }],
        pageSetup: {
            orientation: "landscape",
            fitToPage: true,
            fitToWidth: 1,
            fitToHeight: 0,
        },
    });

    const cols = [
        { h: "No", w: 6 },
        { h: "Nomor SPK", w: 22 },
        { h: "Penyewa", w: 24 },
        { h: "Mobil", w: 28 },
        { h: "Plat Nomor", w: 14 },
        { h: "Tujuan", w: 18 },
        { h: "Mulai", w: 18 },
        { h: "Selesai", w: 18 },
        { h: "Total Biaya (Rp)", w: 18 },
        { h: "Status Pembayaran", w: 20 },
    ];
    cols.forEach((c, i) => (ws.getColumn(i + 1).width = c.w));
    const last = cols.length;

    ws.mergeCells(1, 1, 1, last);
    const title = ws.getCell(1, 1);
    title.value = "Daftar SPK";
    title.font = { bold: true, size: 16, color: { argb: "FF0F172A" } };
    title.alignment = { vertical: "middle" };
    ws.getRow(1).height = 26;

    ws.mergeCells(2, 1, 2, last);
    const sub = ws.getCell(2, 1);
    sub.value = "Periode " + EXPORT_BULAN + " " + EXPORT_TAHUN;
    sub.font = { size: 11, color: { argb: "FF64748B" } };

    const border = { style: "thin", color: { argb: "FFE2E8F0" } };
    const allBorders = {
        top: border,
        left: border,
        bottom: border,
        right: border,
    };
    const headerRow = ws.getRow(4);
    cols.forEach((c, i) => {
        const cell = headerRow.getCell(i + 1);
        cell.value = c.h;
        cell.font = { bold: true, color: { argb: "FFFFFFFF" } };
        cell.fill = {
            type: "pattern",
            pattern: "solid",
            fgColor: { argb: "FF0F172A" },
        };
        cell.alignment = {
            vertical: "middle",
            horizontal: i === 0 ? "center" : "left",
            wrapText: true,
        };
        cell.border = allBorders;
    });
    headerRow.height = 24;

    EXPORT_ROWS.forEach((r, idx) => {
        const row = ws.getRow(5 + idx);
        [idx + 1, ...r].forEach((v, i) => {
            const cell = row.getCell(i + 1);
            cell.value = v;
            cell.border = allBorders;
            cell.alignment = {
                vertical: "middle",
                horizontal: i === 0 ? "center" : i === 8 ? "right" : "left",
            };
            if (i === 8) cell.numFmt = "#,##0";
            if (idx % 2 === 1) {
                cell.fill = {
                    type: "pattern",
                    pattern: "solid",
                    fgColor: { argb: "FFF8FAFC" },
                };
            }
        });
        row.height = 20;
    });

    const firstData = 5;
    const lastData = 4 + EXPORT_ROWS.length;
    const totalRowNo = lastData + 1;
    const totalRow = ws.getRow(totalRowNo);
    ws.mergeCells(totalRowNo, 1, totalRowNo, 8);
    const lbl = totalRow.getCell(1);
    lbl.value = "Total";
    lbl.font = { bold: true };
    lbl.alignment = { horizontal: "right", vertical: "middle" };
    const sum = totalRow.getCell(9);
    sum.value = {
        formula: "SUM(I" + firstData + ":I" + lastData + ")",
        result: EXPORT_ROWS.reduce((t, r) => t + (r[7] || 0), 0),
    };
    sum.numFmt = "#,##0";
    sum.font = { bold: true };
    sum.alignment = { horizontal: "right", vertical: "middle" };
    for (let i = 1; i <= last; i++) {
        const c = totalRow.getCell(i);
        c.border = allBorders;
        c.fill = {
            type: "pattern",
            pattern: "solid",
            fgColor: { argb: "FFF1F5F9" },
        };
    }
    totalRow.height = 22;

    const buf = await wb.xlsx.writeBuffer();
    const blob = new Blob([buf], {
        type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
    });
    const a = document.createElement("a");
    a.href = URL.createObjectURL(blob);
    a.download = "Daftar-SPK-" + EXPORT_BULAN + "-" + EXPORT_TAHUN + ".xlsx";
    document.body.appendChild(a);
    a.click();
    a.remove();
    URL.revokeObjectURL(a.href);
}

// ===== Tombol & Fungsi Scroll ke Hari Ini =====
function scrollToToday(smooth) {
    const sc = document.getElementById("fc-scroll");
    if (!sc) return false;

    const idx = parseInt(sc.dataset.today, 10);
    if (isNaN(idx) || idx < 0) return false;

    // 220 adalah lebar kolom "Kendaraan" di sisi kiri
    const left = idx * COL + COL / 2 + 220 - sc.clientWidth / 2;

    sc.scrollTo({
        left: Math.max(0, left),
        behavior: smooth ? "smooth" : "auto",
    });
    return true;
}

const btnToday = document.getElementById("btn-today");
if (btnToday) {
    btnToday.addEventListener("click", (e) => {
        if (scrollToToday(true)) e.preventDefault();
    });
}

window.addEventListener("DOMContentLoaded", () => {
    setTimeout(() => {
        scrollToToday(false);
    }, 150);
});

window.addEventListener("load", () => {
    setTimeout(() => {
        scrollToToday(false);
    }, 150);
});

// ===== Drag di kalender untuk membuat reservasi =====
let drag = null;

function paintSelection() {
    if (!drag) return;
    const a = Math.min(drag.start, drag.end);
    const b = Math.max(drag.start, drag.end);
    drag.sel.style.display = "block";
    drag.sel.style.left = a * COL + 4 + "px";
    drag.sel.style.width = (b - a + 1) * COL - 8 + "px";
}

function dayFromEvent(e, track) {
    const x = e.clientX - track.getBoundingClientRect().left;
    return Math.max(0, Math.min(DAYS - 1, Math.floor(x / COL)));
}

document.querySelectorAll(".fc-track").forEach((track) => {
    track.addEventListener("mousedown", (e) => {
        if (e.target.closest(".fc-bar")) return;
        const i = dayFromEvent(e, track);
        const selElement = track.querySelector(".fc-sel");
        if (!selElement) return;

        drag = { track, start: i, end: i, sel: selElement };
        paintSelection();
        e.preventDefault();
    });
});

document.addEventListener("mousemove", (e) => {
    if (!drag) return;
    drag.end = dayFromEvent(e, drag.track);
    paintSelection();
});

document.addEventListener("mouseup", () => {
    if (!drag) return;
    const a = Math.min(drag.start, drag.end);
    const b = Math.max(drag.start, drag.end);
    const mobilId = drag.track.dataset.mobil;
    if (drag.sel) {
        drag.sel.style.display = "none";
    }
    drag = null;
    openCreateModal(mobilId, dayStr(a) + "T08:00", dayStr(b) + "T18:00");
});
