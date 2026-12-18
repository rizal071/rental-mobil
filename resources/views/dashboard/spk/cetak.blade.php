<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPR — {{ $spk->nomor_spk ?? 'SPK/ACR/2026/001' }} — Rental Acropolis</title>
    <style>
        @page {
            size: A4;
            margin: 1.2cm 1.3cm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11.5px;
            line-height: 1.4;
            color: #000;
            margin: 0 auto;
            background: #fff;
            max-width: 794px;
            padding: 10px;
        }

        /* ===== HALAMAN & 2 KOLOM (sesuai PDF) ===== */
        .page {
            position: relative;
            width: 100%;
            min-height: 26.4cm;
            margin-bottom: 40px;
        }

        .page-break {
            page-break-before: always;
        }

        .cols {
            display: flex;
            gap: 26px;
            align-items: flex-start;
        }

        .col {
            width: 50%;
            flex: 1 1 50%;
            text-align: justify;
        }

        .page-number {
            position: absolute;
            right: 0;
            bottom: 0;
            font-size: 10.5px;
            font-weight: bold;
        }

        /* ===== JUDUL ===== */
        h1.main-title {
            text-align: center;
            font-size: 17px;
            font-weight: bold;
            line-height: 1.3;
            margin: 6px 0 18px 0;
            text-transform: uppercase;
        }

        p {
            margin: 0 0 8px 0;
        }

        /* ===== IDENTITAS ===== */
        table.identity {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }

        table.identity td {
            padding: 1.5px 0;
            vertical-align: top;
            text-align: left;
        }

        table.identity td.lbl {
            width: 78px;
        }

        table.identity td.sep {
            width: 10px;
        }

        /* ===== DAFTAR PASAL ===== */
        ol.rules {
            margin: 0;
            padding-left: 20px;
        }

        ol.rules>li {
            margin-bottom: 9px;
            padding-left: 2px;
        }

        ol.rules>li::marker {
            font-weight: bold;
        }

        /* sorotan merah pada frasa penting */
        .hl {
            background-color: #ff0000;
            color: #fff;
            font-weight: normal;
            padding: 0 1px;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        /* detail unit & masa sewa (pasal 1) */
        table.detail {
            border-collapse: collapse;
            margin: 2px 0 4px 8px;
        }

        table.detail td {
            padding: 1px 0;
            vertical-align: top;
            text-align: left;
        }

        table.detail td.lbl {
            width: 84px;
            font-weight: bold;
        }

        table.detail.sub {
            margin-left: 14px;
        }

        table.detail.sub td.lbl {
            font-weight: normal;
        }

        table.detail td.sep {
            width: 10px;
        }

        /* ===== CHECKLIST ===== */
        .checklist-title {
            text-align: center;
            font-size: 12px;
            margin: 12px 0 8px 0;
        }

        table.checklist {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        table.checklist th,
        table.checklist td {
            border: 1px solid #000;
            padding: 2px 3px;
            text-align: center;
            font-size: 9.5px;
            line-height: 1.25;
            height: 17px;
        }

        table.checklist th {
            background: #000;
            color: #fff;
            font-weight: bold;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        table.checklist td.left {
            text-align: left;
            font-weight: normal;
        }

        table.checklist td.blk {
            background: #000;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .catatan-utama {
            font-size: 11.5px;
            margin-bottom: 10px;
            text-align: justify;
        }

        /* ===== CATATAN TAMBAHAN ===== */
        .catatan-tambahan {
            border: 1px solid #000;
            padding: 6px 10px 6px 10px;
            font-size: 9px;
            line-height: 1.35;
            margin-top: 6px;
        }

        .catatan-tambahan .judul {
            display: inline-block;
            background: #ffff00;
            font-weight: normal;
            padding: 0 2px;
            margin-bottom: 4px;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .catatan-tambahan ol {
            margin: 2px 0 0 0;
            padding-left: 16px;
        }

        .catatan-tambahan li {
            margin-bottom: 3px;
        }

        /* ===== TTD (kolom kanan hal. 2) ===== */
        .ttd-block {
            text-align: left;
        }

        .ttd-block .space {
            height: 62px;
        }

        .ttd-line {
            letter-spacing: 1px;
        }

        .nb {
            margin-top: 16px;
            text-align: justify;
        }

        /* ===== LAMPIRAN KTP / SIM ===== */
        .doc-frame {
            border: 1px solid #000;
            aspect-ratio: 1.58 / 1;
            height: auto;
            margin-top: 22px;
            position: relative;
            overflow: hidden;
            background: #fff;
        }

        .doc-frame .doc-label {
            position: absolute;
            top: 4px;
            left: 0;
            right: 0;
            text-align: center;
            font-family: "Courier New", monospace;
            font-size: 11px;
            z-index: 2;
            background: rgba(255, 255, 255, .8);
        }

        .doc-frame img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* ===== RESPONSIF KHUSUS LAYAR HP (MOBILE VIEW) ===== */
        @media screen and (max-width: 768px) {
            body {
                padding: 12px;
                font-size: 13px;
            }

            .cols {
                flex-direction: column;
                gap: 15px;
            }

            .col {
                width: 100%;
                flex: 1 1 100%;
            }

            .page {
                min-height: auto;
                margin-bottom: 30px;
                padding-bottom: 25px;
                border-bottom: 2px dashed #cbd5e1;
            }

            .page-number {
                position: relative;
                text-align: center;
                margin-top: 15px;
            }

            table.checklist {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }
        }

        @media print {
            body {
                max-width: none;
                padding: 0;
            }

            .no-print {
                display: none !important;
            }

            .page {
                min-height: 26.4cm;
                border-bottom: none;
                margin-bottom: 0;
            }

            .cols {
                flex-direction: row;
                gap: 26px;
            }

            .col {
                width: 50%;
                flex: 1 1 50%;
            }

            .page-number {
                position: absolute;
            }
        }
    </style>
</head>

<body>

    <div class="no-print" style="margin-bottom: 20px; text-align: right;">
        <button onclick="window.print()"
            style="padding: 10px 20px; background-color: #2563eb; color: #fff; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;">
            🖨️ Cetak / Simpan PDF (Presisi A4)
        </button>
    </div>

    @php
        $bulanIndo = [
            1 => 'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember',
        ];
        $tglCetak = isset($spk->tgl_mulai) ? strtotime($spk->tgl_mulai) : time();
        $tglCetakStr = date('d', $tglCetak) . ' ' . $bulanIndo[(int) date('m', $tglCetak)] . ' ' . date('Y', $tglCetak);

        $jumlahHari =
            isset($spk->tgl_mulai) && isset($spk->tgl_selesai)
                ? str_replace(
                    '.',
                    ',',
                    (string) max(
                        0.5,
                        ceil(
                            abs(
                                \Carbon\Carbon::parse($spk->tgl_mulai)->floatDiffInDays(
                                    \Carbon\Carbon::parse($spk->tgl_selesai),
                                ),
                            ) * 2,
                        ) / 2,
                    ),
                )
                : '.....';
        $titik = '..................................................';
    @endphp

    <!-- ================= HALAMAN 1 ================= -->
    <div class="page">
        <div class="cols">

            <!-- KOLOM KIRI : judul, identitas, pasal 1-5 -->
            <div class="col">
                <h1 class="main-title">Surat Perjanjian<br>Rental / Sewa Mobil<br>(SPR)</h1>

                <p>Yang bertanda tangan di bawah ini adalah pihak-pihak yang telah menyepakati perjanjian:</p>

                <table class="identity">
                    <tr>
                        <td class="lbl">Nama</td>
                        <td class="sep">:</td>
                        <td><strong>Gunawan Ismail</strong></td>
                    </tr>
                    <tr>
                        <td class="lbl">Alamat KTP</td>
                        <td class="sep">:</td>
                        <td><strong>Perum BDB 2 Blok FM No 20 Sukahati Cibinong Bogor</strong></td>
                    </tr>
                    <tr>
                        <td class="lbl">No. Telp/HP</td>
                        <td class="sep">:</td>
                        <td><strong>021-8791-3178 /290-777-36 dan 0812-8791-563</strong></td>
                    </tr>
                    <tr>
                        <td class="lbl">No KTP</td>
                        <td class="sep">:</td>
                        <td><strong>3201011302700010</strong></td>
                    </tr>
                </table>
                <p>yang dalam perjanjian ini akan disebut sebagai <strong>PIHAK PERTAMA</strong>.</p>

                <table class="identity">
                    <tr>
                        <td class="lbl">Nama</td>
                        <td class="sep">:</td>
                        <td><strong>{{ $spk->penyewa->nama ?? $titik }}</strong></td>
                    </tr>
                    <tr>
                        <td class="lbl">Alamat</td>
                        <td class="sep">:</td>
                        <td><strong>{{ $spk->penyewa->alamat ?? $titik }}</strong></td>
                    </tr>
                    <tr>
                        <td class="lbl">Pekerjaan</td>
                        <td class="sep">:</td>
                        <td><strong>{{ $spk->penyewa->pekerjaan ?? $titik }}</strong></td>
                    </tr>
                    <tr>
                        <td class="lbl">No KTP/SIM</td>
                        <td class="sep">:</td>
                        <td><strong>{{ $spk->penyewa->nik ?? $titik }}</strong></td>
                    </tr>
                    <tr>
                        <td class="lbl">No Telp/WA</td>
                        <td class="sep">:</td>
                        <td><strong>{{ $spk->penyewa->no_hp ?? $titik }}</strong></td>
                    </tr>
                </table>
                <p>Selaku penyewa kendaraan yang selanjutnya disebut sebagai <strong>PIHAK KEDUA</strong>.</p>

                <p>Kedua belah pihak dengan ini menyepakati perjanjian sewa mobil dengan ketentuan sebagai berikut:</p>

                <ol class="rules">
                    <li>
                        Per tanggal :
                        <strong>{{ isset($spk->tgl_mulai) ? date('d/m/Y', strtotime($spk->tgl_mulai)) : '................' }}</strong>
                        <br>PIHAK PERTAMA menyewakan 1 (satu) unit
                        <table class="detail">
                            <tr>
                                <td class="lbl">Tipe Mobil</td>
                                <td class="sep">:</td>
                                <td><strong>{{ $spk->mobil->merk_tipe ?? '........................' }}</strong></td>
                            </tr>
                            <tr>
                                <td class="lbl">Nomor polisi</td>
                                <td class="sep">:</td>
                                <td><strong>{{ $spk->mobil->plat_nomor ?? '........................' }}</strong></td>
                            </tr>
                            <tr>
                                <td class="lbl">STNK nama</td>
                                <td class="sep">:</td>
                                <td><strong>{{ $spk->mobil->stnk_atas_nama ?? 'Gunawan Ismail' }}</strong></td>
                            </tr>
                            <tr>
                                <td class="lbl">Nomor Rangka</td>
                                <td class="sep">:</td>
                                <td><strong>{{ $spk->mobil->no_rangka ?? '........................' }}</strong></td>
                            </tr>
                        </table>
                        <div style="margin-left: 8px;">Lama rental / penyewaaan adalah :</div>
                        <table class="detail sub">
                            <tr>
                                <td class="lbl">Jumlah hari</td>
                                <td class="sep">:</td>
                                <td><strong>{{ $jumlahHari }} hari</strong></td>
                            </tr>
                            <tr>
                                <td class="lbl">Mulai Sewa</td>
                                <td class="sep">:</td>
                                <td><strong>{{ isset($spk->tgl_mulai) ? date('d-m-Y H:i', strtotime($spk->tgl_mulai)) : '................' }}</strong>
                                </td>
                            </tr>
                            <tr>
                                <td class="lbl">Selesai Sewa</td>
                                <td class="sep">:</td>
                                <td><strong>{{ isset($spk->tgl_selesai) ? date('d-m-Y H:i', strtotime($spk->tgl_selesai)) : '................' }}</strong>
                                </td>
                            </tr>
                            <tr>
                                <td class="lbl">Tujuan kota</td>
                                <td class="sep">:</td>
                                <td><strong>{{ $spk->tujuan_kota ?? '........................' }}</strong></td>
                            </tr>
                        </table>
                    </li>
                    <li>
                        PIHAK KEDUA (penyewa) <span class="hl">TIDAK DAPAT MENGUBAH WAKTU SEWA</span> di tengah
                        waktu
                        penyewaan tanpa disetujui PIHAK PERTAMA. Perpanjangan hanya bisa dilakukan dengan penerbitan
                        SPK baru secara resmi (tidak bisa hanya dengan pemberitahuan via telpon/WA).
                    </li>
                    <li>
                        PIHAK KEDUA tidak akan menggunakan mobil seperti membawa narkoba, buronan, teroris, barang
                        curian, merampok, pelanggaran lalu lintas, dsb.
                    </li>
                    <li>
                        PIHAK PERTAMA diberikan ijin oleh PIHAK KEDUA untuk sewaktu-waktu meninjau kendaraan yang
                        disewakan dengan pemberitahuan terlebih dahulu.
                    </li>
                    <li>
                        Segala kerusakan atau perawatan mobil yang disewakan merupakan tanggung jawab PIHAK KEDUA
                        sebagai penyewa.
                    </li>
                </ol>
            </div>

            <!-- KOLOM KANAN : pasal 6-16 -->
            <div class="col">
                <ol class="rules" start="6">
                    <li>
                        Jika mobil dikembalikan dalam keadaan cacat / rusak, maka PIHAK PERTAMA berhak menuntut ganti
                        rugi dari PIHAK KEDUA dengan standar perbaikan di <span class="hl">BENGKEL RESMI</span> dan
                        membayar biaya yang sama dengan biaya sewa per hari setara biaya sewa untuk tujuan luar
                        jabodetabek dikali jumlah hari perawatan/perbaikan di bengkel.
                    </li>
                    <li>
                        Jika terjadi kehilangan mobil saat di sewa, PIHAK KEDUA (penyewa) harus memberitahu pemilik
                        kendaraan tentang kehilangan tersebut, termasuk waktu dan lokasi kejadian.
                    </li>
                    <li>
                        PIHAK PERTAMA akan melaporkan kehilangan kendaraan ke polisi atau pihak berwajib setempat.
                    </li>
                    <li>
                        PIHAK KEDUA harus mengisi formulir laporan kehilangan kendaraan yang disediakan oleh PIHAK
                        PERTAMA untuk menjelaskan kronologi kehilangan. Formulir terpisah dari SPR ini.
                    </li>
                    <li>
                        PIHAK KEDUA harus mengganti nilai kehilangan kendaraan senilai harga kendaraan untuk jenis dan
                        tahun yang sama dengan asumsi kendaraan dalam keadaan baik dan terawat. Nilai kendaraan akan
                        dihitung berdasarkan referensi penjulan online yang terpercaya (misalnya OLX, Carsome,
                        Carmudi, atau lainnya yang disepakati) disertai penggantian waktu tunggu hingga penggantian
                        terealisasi sesuai nilai rental per hari setara sewa untuk tujuan luar jabodetabek.
                    </li>
                    <li>
                        PIHAK KEDUA tidak bisa menyandarkan penyelesaian jika terjadi kerusakan dan kehilangan pada
                        pihak asuransi.
                    </li>
                    <li>
                        Apabila saat digunakan berdasarkan laporan dan sesuai dengan waktu peminjaman terkena <span
                            class="hl">E-TILANG (ETLE)</span> maka PIHAK KEDUA bertanggung jawab sepenuhnya untuk
                        menyelesaikannya sekalipun laporan ETLE terbit setelah waktu peminjaman selesai.
                    </li>
                    <li>
                        PIHAK KEDUA wajib melaporkan kepada PIHAK PERTAMA apabila terjadi insiden yang menyebabkan
                        kerusakan pada kendaraan, baik pada body, mesin, ban, maupun komponen lainnya
                    </li>
                    <li>
                        Jika terjadi kecelakaan dan kejadian yang dianggap merugikan pada saat masa sewa, maka PIHAK
                        KEDUA tidak akan menuntut resiko hukum, resiko perdata, ganti rugi, klaim asuransi pengemudi,
                        penumpang dan pihak lainnya.
                    </li>
                    <li>
                        Pada saat pengembalian mobil, kondisi kendaraan dan bahan bakar sama pada posisi awal
                        pemakaian dan kondisi eksterior dan interior bersih dan rapih sama dengan sebelum penyewaan.
                        Dan apabila tidak sesuai, maka tanggung jawab tersebut dibebankan kepada PIHAK KEDUA
                    </li>
                    <li>
                        <span class="hl">TIDAK DIIJINKAN MEROKOK</span> di dalam kendaraan.
                    </li>
                </ol>
            </div>
        </div>

        <div class="page-number">Halaman 1</div>
    </div>

    <!-- ================= HALAMAN 2 ================= -->
    <div class="page page-break">
        <div class="cols">

            <!-- KOLOM KIRI : pasal 17-20, checklist, catatan -->
            <div class="col">
                <ol class="rules" start="17">
                    <li>
                        Apabila kendaraan tidak diantarkan ke alamat PIHAK PERTAMA, maka dikenakan biaya sebesar <span
                            class="hl">RP. 100.000 (SERATUS RIBU RUPIAH)</span> untuk pengambilannya.
                    </li>
                    <li>
                        Melengkapi syarat-syarat ini PIHAK KEDUA menyerahkan salinan KTP, Rekening Listrik/PAM/Telepon
                        atas nama PIHAK KEDUA dan menunjukkan dokumen aslinya.
                    </li>
                    <li>
                        PIHAK KEDUA melaporkan kepada PIHAK PERTAMA, jika ada barang pribadi yang tertinggal dalam
                        kendaraan dalam waktu 1x24 jam.
                    </li>
                    <li>
                        PIHAK KEDUA <span class="hl">TIDAK BOLEH MEMINDAHKAN TANGANKAN</span> (dipinjamkan/disewakan
                        kembali, digadaikan, atau bentuk pengalihan lain) unit mobil yang disewa ini.
                    </li>
                </ol>

                <div class="checklist-title">CHECK LIST SERAH TERIMA KENDARAAN:</div>

                <table class="checklist">
                    <thead>
                        <tr>
                            <th rowspan="2" style="width: 20%;">Kelengkapan</th>
                            <th colspan="3">Sebelum Sewa</th>
                            <th colspan="3">Sesudah Sewa</th>
                        </tr>
                        <tr>
                            <th style="width: 8%;">Ada</th>
                            <th style="width: 9%;">Tidak Ada</th>
                            <th style="width: 15%;">Kondisi</th>
                            <th style="width: 8%;">Ada</th>
                            <th style="width: 9%;">Tidak Ada</th>
                            <th style="width: 15%;">Kondisi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (['Kunci Kontak', 'STNK', 'Ban Serep', 'Dongkrak', 'Kunci Roda', 'AC', 'Audio/Visual'] as $item)
                            <tr>
                                <td class="left">{{ $item }}</td>
                                <td>v</td>
                                <td></td>
                                <td>baik</td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        @endforeach
                        <tr>
                            <td class="left">Bodi dan Cat</td>
                            <td class="blk"></td>
                            <td class="blk"></td>
                            <td>(sesuai foto WA) mulus</td>
                            <td class="blk"></td>
                            <td class="blk"></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td class="left">Ban</td>
                            <td class="blk"></td>
                            <td class="blk"></td>
                            <td>baik</td>
                            <td class="blk"></td>
                            <td class="blk"></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td class="left">Jok dan Interior</td>
                            <td class="blk"></td>
                            <td class="blk"></td>
                            <td>baik</td>
                            <td class="blk"></td>
                            <td class="blk"></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td class="left">Bensin</td>
                            <td class="blk"></td>
                            <td class="blk"></td>
                            <td>STRIP (sesuai foto WA)</td>
                            <td class="blk"></td>
                            <td class="blk"></td>
                            <td>.... strip</td>
                        </tr>
                        <tr>
                            <td class="left">Kilometer</td>
                            <td class="blk"></td>
                            <td class="blk"></td>
                            <td>........ KM</td>
                            <td class="blk"></td>
                            <td class="blk"></td>
                            <td>........ KM</td>
                        </tr>
                        <tr>
                            <td class="left">Jam</td>
                            <td colspan="3">Keluar: ........ WIB</td>
                            <td colspan="3">Kembali: ........ WIB</td>
                        </tr>
                    </tbody>
                </table>

                <p class="catatan-utama">
                    Catatan : Lampiran Identitas Pihak Kedua dan Foto Kondisi Mobil (lihat juga lampiran WA)
                </p>

                <p class="catatan-utama">
                    Demikianlah perjanjian ini dibuat dan disepakati bersama oleh kedua pihak untuk dijalankan
                    sebagaimana mestinya, yang dibuat rangkap dua dan bermaterai cukup.
                </p>

                <div class="catatan-tambahan">
                    <span class="judul">Catatan Tambahan :</span>
                    <ol>
                        <li>Pihak Kedua wajib memelihara keutuhan sparepart dalam keadaan normal, lengkap dan bersih.
                        </li>
                        <li>Mobil saat disewa dalam keadaan baik dan normal sebagaimana foto di WA, Jika kondisi
                            khusus (cacat, ketidaknormalan, dll) juga diberikan foto dan informasi di WA).</li>
                        <li>Kendaraan selama penyewa disimpan di tempat yang aman dan terjaga dari kerusakan dan
                            cacat.</li>
                        <li>Jika ada kejadian saat penyewa mohon di selesaikan dengan baik tanpa harus hadirnya pihak
                            pertama.</li>
                        <li>Jika butuh dukungan bengkel atau service harus di tempat bengkel terpercaya dan bisa
                            dihubungi dengan mudah.</li>
                    </ol>
                </div>
            </div>

            <!-- KOLOM KANAN : tanggal, TTD, NB, lampiran KTP & SIM -->
            <div class="col">
                <div class="ttd-block">
                    <p>Cibinong, {{ $tglCetakStr }}</p>

                    <p style="margin-top: 14px;">PIHAK PERTAMA</p>
                    <div class="space"></div>
                    <div class="ttd-line">......................................................</div>

                    <p style="margin-top: 18px;">PIHAK KEDUA</p>
                    <div class="space"></div>
                    <div class="ttd-line">
                        @if (isset($spk->penyewa->nama) && $spk->penyewa->nama)
                            {{ $spk->penyewa->nama }}
                        @else
                            ......................................................
                        @endif
                    </div>

                    <p style="margin-top: 14px;">[End]</p>
                </div>

                <p class="nb">
                    NB : Perjanjian ini dicetak dengan kualitas draft di atas kertas daur ulang (bekas) tanpa
                    mengurangi kekuatan hukum perjanjian.
                </p>

                <!-- Lampiran KTP -->
                <div class="doc-frame">
                    <div class="doc-label">KTP</div>
                    @if (isset($spk->penyewa->foto_ktp) && $spk->penyewa->foto_ktp)
                        <img src="{{ asset($spk->penyewa->foto_ktp) }}" alt="Foto KTP Penyewa">
                    @endif
                </div>

                <!-- Lampiran SIM -->
                <div class="doc-frame">
                    <div class="doc-label">SIM</div>
                    @if (isset($spk->penyewa->foto_sim) && $spk->penyewa->foto_sim)
                        <img src="{{ asset($spk->penyewa->foto_sim) }}" alt="Foto SIM Penyewa">
                    @endif
                </div>
            </div>

            <div class="page-number">Halaman 2</div>
        </div>
    </div>

</body>

</html>
