@extends('public.layouts.main')

@section('title', 'Formulir Sewa Mobil — Acropolis Rental')

@section('content')
    <div class="bg-slate-50/60 min-h-screen pt-24 sm:pt-28 pb-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- HEADER SEKSI -->
            <div class="space-y-1">
                <span
                    class="px-2.5 py-1 bg-slate-900 text-white text-[10px] font-bold rounded-md tracking-wider uppercase inline-block">
                    Reservasi Online
                </span>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                    Formulir Sewa Mobil
                </h1>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Lengkapi langkah singkat berikut untuk mengamankan unit kendaraan Anda.
                </p>
            </div>

            <!-- RINGKASAN PILIHAN MOBIL & TANGGAL -->
            @php
                use Carbon\Carbon;
                Carbon::setLocale('id');

                $inp =
                    'w-full text-xs sm:text-sm font-medium bg-white border border-slate-200 rounded-xl p-3 text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition';
                $lbl = 'block text-[11px] sm:text-xs font-bold text-slate-700 uppercase mb-1.5';

                $mulai = Carbon::parse(request('tgl_mulai'));
                $selesai = Carbon::parse(request('tgl_selesai'));

                $startStep = 1;
                if ($errors->hasAny(['foto_ktp', 'foto_sim'])) {
                    $startStep = 2;
                }
                if ($errors->has('pembayaran')) {
                    $startStep = 3;
                }
                if (
                    $errors->hasAny([
                        'nama',
                        'nik',
                        'no_hp',
                        'alamat',
                        'wilayah',
                        'tujuan_kota',
                        'layanan',
                        'mobil_id',
                        'pekerjaan',
                    ])
                ) {
                    $startStep = 1;
                }
            @endphp

            <div class="flex items-center gap-3 p-4 bg-white border border-slate-200 rounded-2xl shadow-sm">
                <div class="w-20 h-14 rounded-xl bg-slate-100 overflow-hidden shrink-0">
                    @if ($mobil->foto_mobil)
                        <img src="{{ asset($mobil->foto_mobil) }}" alt="{{ $mobil->merk_tipe }}"
                            class="w-full h-full object-cover">
                    @endif
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-extrabold text-slate-900 truncate">{{ $mobil->merk_tipe }}</p>
                    <p class="text-[11px] text-slate-400 font-mono">{{ $mobil->plat_nomor }}</p>
                    <p class="text-[11px] text-slate-600 font-medium mt-0.5">
                        {{ $mulai->translatedFormat('j M Y H:i') }} → {{ $selesai->translatedFormat('j M Y H:i') }}
                    </p>
                </div>
                <a href="{{ route('katalog.mobil', ['tgl_mulai' => request('tgl_mulai'), 'tgl_selesai' => request('tgl_selesai')]) }}"
                    class="text-xs font-bold text-blue-600 hover:underline shrink-0 px-3 py-1.5 bg-blue-50 rounded-xl">Ubah
                    Unit</a>
            </div>

            <!-- KARTU UTAMA FORMULIR -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm space-y-6">

                <!-- STEPPER -->
                <div class="flex items-center justify-center gap-2 sm:gap-3 border-b border-slate-100 pb-5">
                    @foreach ([1 => 'Data Diri', 2 => 'Unggah Berkas', 3 => 'Pembayaran'] as $n => $t)
                        <div id="stepper-{{ $n }}" class="flex items-center gap-2">
                            <div id="badge-{{ $n }}"
                                class="w-8 h-8 rounded-full bg-slate-100 text-slate-400 font-extrabold text-xs flex items-center justify-center transition">
                                {{ $n }}</div>
                            <span id="title-{{ $n }}"
                                class="text-[11px] sm:text-xs font-bold text-slate-400 transition">{{ $t }}</span>
                        </div>
                        @if ($n < 3)
                            <div id="conn-{{ $n }}" class="w-6 sm:w-10 h-0.5 bg-slate-200"></div>
                        @endif
                    @endforeach
                </div>

                @if ($errors->any())
                    <div class="p-4 bg-rose-50 border border-rose-200 rounded-2xl text-rose-700 text-xs space-y-1">
                        <p class="font-extrabold text-sm">Mohon perbaiki kesalahan berikut:</p>
                        <ul class="list-disc list-inside font-medium space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="wizard" action="{{ route('public.simpan-minat') }}" method="POST"
                    enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <input type="hidden" name="mobil_id" value="{{ $mobil->id }}">
                    <input type="hidden" name="tgl_mulai" value="{{ request('tgl_mulai') }}">
                    <input type="hidden" name="tgl_selesai" value="{{ request('tgl_selesai') }}">

                    <!-- LANGKAH 1: DATA DIRI -->
                    <div id="step-1" class="step space-y-4">
                        <h3
                            class="text-xs font-extrabold text-slate-900 uppercase tracking-wider border-l-4 border-blue-600 pl-3">
                            1. Data Diri & Tujuan</h3>

                        <p class="text-[11px] text-slate-500">
                            Pernah sewa di sini? Isi <b>NIK</b> dan <b>No. WhatsApp</b> yang sama, data Anda akan terisi
                            otomatis.
                        </p>

                        <div id="banner-returning"
                            class="hidden p-3.5 bg-emerald-50 border border-emerald-200 rounded-xl text-xs text-emerald-800 font-medium">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label class="{{ $lbl }}">NIK (16 Digit) <span
                                        class="text-rose-500">*</span></label>
                                <input type="text" name="nik" value="{{ old('nik') }}" maxlength="16"
                                    minlength="16" required inputmode="numeric" pattern="[0-9]{16}"
                                    class="{{ $inp }}">
                            </div>
                            <div>
                                <label class="{{ $lbl }}">No. WhatsApp <span
                                        class="text-rose-500">*</span></label>
                                <input type="tel" name="no_hp" value="{{ old('no_hp') }}" placeholder="081234567890"
                                    required class="{{ $inp }}">
                            </div>
                            <div>
                                <label class="{{ $lbl }}">Nama Lengkap (KTP) <span
                                        class="text-rose-500">*</span></label>
                                <input type="text" name="nama" value="{{ old('nama') }}" required
                                    class="{{ $inp }}">
                            </div>
                            <div>
                                <label class="{{ $lbl }}">Pekerjaan</label>
                                <input type="text" name="pekerjaan" value="{{ old('pekerjaan') }}"
                                    class="{{ $inp }}">
                            </div>
                        </div>

                        <div>
                            <label class="{{ $lbl }}">Alamat Domisili <span class="text-rose-500">*</span></label>
                            <textarea name="alamat" rows="2" required class="{{ $inp }}">{{ old('alamat') }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label class="{{ $lbl }}">Wilayah Tujuan <span
                                        class="text-rose-500">*</span></label>
                                <select name="wilayah" id="wilayah" required class="{{ $inp }}">
                                    <option value="Jabodetabek" @selected(old('wilayah') === 'Jabodetabek')>Jabodetabek</option>
                                    <option value="Luar Jabodetabek" @selected(old('wilayah') === 'Luar Jabodetabek')>Luar Jabodetabek</option>
                                </select>
                            </div>
                            <div>
                                <label class="{{ $lbl }}">Tujuan / Kota <span
                                        class="text-rose-500">*</span></label>
                                <input type="text" name="tujuan_kota" value="{{ old('tujuan_kota') }}" maxlength="100"
                                    required placeholder="Contoh: Bandung, Bogor" class="{{ $inp }}">
                            </div>

                            <div class="sm:col-span-2">
                                <label class="{{ $lbl }}">Layanan <span class="text-rose-500">*</span></label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @foreach ([['lepas_kunci', 'Lepas kunci', 'Anda menyetir sendiri'], ['supir', 'Dengan supir', '+ ' . 'Rp ' . number_format(config('tarif.supir_per_hari'), 0, ',', '.') . '/hari']] as [$v, $j, $k])
                                        <label class="cursor-pointer">
                                            <input type="radio" name="layanan" value="{{ $v }}"
                                                class="peer sr-only layanan" @checked(old('layanan', 'lepas_kunci') === $v)>
                                            <div
                                                class="p-3.5 rounded-xl border border-slate-200 bg-slate-50 peer-checked:border-blue-600 peer-checked:bg-blue-50/50 transition">
                                                <p class="text-xs font-extrabold text-slate-900">{{ $j }}</p>
                                                <p class="text-[11px] text-slate-500 mt-0.5">{{ $k }}</p>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-600">Estimasi Total Biaya:</span>
                            <span class="total-teks text-base font-extrabold text-blue-600"></span>
                        </div>

                        <!-- Survey: hanya untuk pelanggan baru -->
                        <div id="survey-box" class="p-4 bg-amber-50 border border-amber-200 rounded-xl">
                            <input type="hidden" name="survey" value="0">
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input type="checkbox" name="survey" value="1" @checked(old('survey') == '1')
                                    class="mt-0.5 w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-600/30">
                                <span class="text-xs text-slate-700 leading-relaxed">
                                    <b class="text-slate-900">Saya bersedia disurvey ke lokasi.</b>
                                    Khusus penyewa baru. Tim kami akan menghubungi Anda lewat WhatsApp bila
                                    diperlukan.
                                </span>
                            </label>
                        </div>

                        <button type="button" id="btn-step1" onclick="goToStep(2)"
                            class="w-full py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs sm:text-sm rounded-xl shadow-sm transition">
                            Lanjut ke Unggah Berkas →
                        </button>
                    </div>

                    <!-- LANGKAH 2: UNGGAH BERKAS -->
                    <div id="step-2" class="step hidden space-y-4">
                        <h3
                            class="text-xs font-extrabold text-slate-900 uppercase tracking-wider border-l-4 border-blue-600 pl-3">
                            2. Unggah Berkas Identitas</h3>

                        <div class="p-5 bg-slate-50 border border-slate-200 rounded-2xl space-y-6">

                            <!-- 1. FOTO KTP -->
                            <div id="block-ktp">
                                <label class="block text-xs font-bold text-slate-800 mb-1">
                                    Foto E-KTP <span class="text-rose-500">*</span>
                                    <span class="text-slate-400 font-normal">(wajib)</span>
                                </label>

                                <p id="ktp-error" class="hidden mb-2 text-xs font-bold text-rose-600">
                                    Foto KTP wajib diambil sebelum lanjut ke pembayaran.
                                </p>

                                <span class="text-[10px] text-slate-500 mb-2 block">
                                    Ketuk kotak di bawah untuk memotret KTP:
                                </span>

                                <!-- Tampilan Live Kamera KTP -->
                                <div id="camera-container-ktp"
                                    class="relative w-full aspect-[1.58/1] bg-slate-900 rounded-xl overflow-hidden shadow-inner hidden flex flex-col items-center justify-end p-4">
                                    <video id="video-ktp" autoplay playsinline
                                        class="absolute inset-0 w-full h-full object-cover"></video>

                                    <button type="button" onclick="captureMedia('ktp')"
                                        class="relative z-20 mb-1 px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-extrabold rounded-full shadow-2xl transition active:scale-95 flex items-center gap-1.5">
                                        📸 Jepret KTP
                                    </button>
                                </div>

                                <!-- Kotak Pemicu & Preview Hasil KTP -->
                                <div id="trigger-box-ktp"
                                    class="relative w-full aspect-[1.58/1] bg-slate-900 border-2 border-dashed border-blue-400 rounded-xl overflow-hidden flex items-center justify-center shadow-inner cursor-pointer group"
                                    onclick="startCamera('ktp')">
                                    <div id="ktp-placeholder"
                                        class="absolute inset-0 flex flex-col items-center justify-center p-4 text-center text-white bg-slate-900/40 group-hover:bg-slate-900/50 transition">
                                        <svg class="w-8 h-8 mb-1 text-blue-400 animate-pulse" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        <span class="text-xs font-bold">Ketuk untuk Buka Kamera KTP</span>
                                        <span class="text-[9px] text-slate-300 mt-0.5">Kamera langsung terbuka di
                                            layar</span>
                                    </div>
                                    <img id="ktp-preview" class="absolute inset-0 w-full h-full object-cover hidden"
                                        alt="Preview KTP">
                                </div>

                                <input type="file" id="input-ktp" name="foto_ktp" accept="image/*" class="hidden">
                                <span class="text-[10px] text-slate-400 mt-1.5 block">Otomatis dioptimalkan & dikompres
                                    agar ringan namun tetap jernih.</span>
                            </div>

                            <hr id="hr-berkas" class="border-slate-200">

                            <!-- 2. FOTO SIM A -->
                            <div id="block-sim">
                                <label class="block text-xs font-bold text-slate-800 mb-1">
                                    Foto SIM A <span class="text-slate-400 font-normal">(opsional, bisa sekarang atau
                                        dikirim nanti lewat WhatsApp)</span>
                                </label>
                                <span class="text-[10px] text-slate-500 mb-2 block">
                                    Ketuk kotak di bawah untuk memotret SIM A:
                                </span>

                                <!-- Tampilan Live Kamera SIM -->
                                <div id="camera-container-sim"
                                    class="relative w-full aspect-[1.58/1] bg-slate-900 rounded-xl overflow-hidden shadow-inner hidden flex flex-col items-center justify-end p-4">
                                    <video id="video-sim" autoplay playsinline
                                        class="absolute inset-0 w-full h-full object-cover"></video>

                                    <button type="button" onclick="captureMedia('sim')"
                                        class="relative z-20 mb-1 px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-extrabold rounded-full shadow-2xl transition active:scale-95 flex items-center gap-1.5">
                                        📸 Jepret SIM
                                    </button>
                                </div>

                                <!-- Kotak Pemicu & Preview Hasil SIM -->
                                <div id="trigger-box-sim"
                                    class="relative w-full aspect-[1.58/1] bg-slate-900 border-2 border-dashed border-slate-400 rounded-xl overflow-hidden flex items-center justify-center shadow-inner cursor-pointer group"
                                    onclick="startCamera('sim')">
                                    <div id="sim-placeholder"
                                        class="absolute inset-0 flex flex-col items-center justify-center p-4 text-center text-white bg-slate-900/40 group-hover:bg-slate-900/50 transition">
                                        <svg class="w-8 h-8 mb-1 text-slate-300 animate-pulse" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z">
                                            </path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        <span class="text-xs font-bold">Ketuk untuk Buka Kamera SIM A</span>
                                        <span class="text-[9px] text-slate-300 mt-0.5">Kamera langsung terbuka di
                                            layar</span>
                                    </div>
                                    <img id="sim-preview" class="absolute inset-0 w-full h-full object-cover hidden"
                                        alt="Preview SIM">
                                </div>

                                <input type="file" id="input-sim" name="foto_sim" accept="image/*" class="hidden">
                                <span class="text-[10px] text-slate-400 mt-1.5 block">Boleh dikirim belakangan via WhatsApp
                                    jika belum sempat difoto.</span>
                            </div>

                        </div>

                        <div class="flex items-center gap-3">
                            <button type="button" onclick="goToStep(1)"
                                class="w-1/3 py-3.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs sm:text-sm rounded-xl transition">←
                                Kembali</button>
                            <button type="button" onclick="goToStep(3)"
                                class="w-2/3 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs sm:text-sm rounded-xl shadow-sm transition">
                                Lanjut ke Pembayaran →
                            </button>
                        </div>
                    </div>

                    <!-- LANGKAH 3: PEMBAYARAN -->
                    <div id="step-3" class="step hidden space-y-4">
                        <h3
                            class="text-xs font-extrabold text-slate-900 uppercase tracking-wider border-l-4 border-blue-600 pl-3">
                            3. Cara Pembayaran</h3>

                        <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-600">Total Biaya Sewa:</span>
                            <span class="total-teks text-base font-extrabold text-blue-600"></span>
                        </div>

                        <div class="space-y-2.5">
                            @foreach ([['dp', 'Bayar DP 50% sekarang', '<span class="nominal-dp"></span> · online (QRIS, transfer, e-wallet)'], ['lunas', 'Bayar lunas sekarang', '<span class="nominal-total"></span> · online'], ['nanti', 'Bayar nanti / tunai', 'Pesanan ditahan ' . config('rental.hold_nanti_jam') . ' jam, konfirmasi lewat WhatsApp']] as [$val, $judul, $ket])
                                <label class="cursor-pointer block">
                                    <input type="radio" name="pembayaran" value="{{ $val }}" required
                                        class="peer sr-only" @checked(old('pembayaran', 'dp') === $val)>
                                    <div
                                        class="p-4 rounded-xl border border-slate-200 bg-white peer-checked:border-blue-600 peer-checked:bg-blue-50/50 transition">
                                        <p class="text-xs font-extrabold text-slate-900">{{ $judul }}</p>
                                        <p class="text-[11px] text-slate-500 mt-0.5">{!! $ket !!}</p>
                                    </div>
                                </label>
                            @endforeach
                        </div>

                        <div class="flex items-center gap-3 pt-2">
                            <button type="button" onclick="goToStep(2)"
                                class="w-1/3 py-3.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs sm:text-sm rounded-xl transition">←
                                Kembali</button>
                            <button type="submit"
                                class="w-2/3 py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs sm:text-sm rounded-xl shadow-sm transition">
                                Pesan Sekarang
                            </button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script>
        const TOTALS = @json($totals);
        const rp = n => 'Rp ' + Number(n).toLocaleString('id-ID');
        const sel = document.getElementById('wilayah');
        const RASIO_KARTU = 1.58;

        function updateTotal() {
            const supir = document.querySelector('input[name="layanan"]:checked')?.value === 'supir' ? 1 : 0;
            const total = TOTALS[sel.value + '|' + supir];
            document.querySelectorAll('.total-teks').forEach(e => e.textContent = rp(total));
            document.querySelectorAll('.nominal-total').forEach(e => e.textContent = rp(total));
            document.querySelectorAll('.nominal-dp').forEach(e => e.textContent = rp(Math.ceil(total * 0.5)));
        }
        sel.addEventListener('change', updateTotal);
        document.querySelectorAll('.layanan').forEach(r => r.addEventListener('change', updateTotal));
        updateTotal();

        // ===== Deteksi pelanggan lama (NIK + No. WA harus cocok) =====
        let punyaKtp = false;
        let punyaSim = false;
        let skipBerkas = false;
        let lookupTimer;
        const nikEl = document.querySelector('[name="nik"]');
        const hpEl = document.querySelector('[name="no_hp"]');

        function isiField(name, val) {
            const el = document.querySelector(`[name="${name}"]`);
            if (el && val) el.value = val;
        }

        function setReturning(d) {
            const found = !!d.found;
            punyaKtp = found && !!d.has_ktp;
            punyaSim = found && !!d.has_sim;
            skipBerkas = punyaKtp && punyaSim;

            const banner = document.getElementById('banner-returning');
            if (found) {
                isiField('nama', d.nama);
                isiField('pekerjaan', d.pekerjaan);
                isiField('alamat', d.alamat);
                banner.textContent = 'Selamat datang kembali, ' + d.nama + '! Data Anda sudah terisi otomatis.';
                banner.classList.remove('hidden');
            } else {
                banner.classList.add('hidden');
            }

            // Berkas yang sudah tersimpan tidak perlu diunggah lagi
            document.getElementById('block-ktp').classList.toggle('hidden', punyaKtp);
            document.getElementById('block-sim').classList.toggle('hidden', punyaSim);
            document.getElementById('hr-berkas').classList.toggle('hidden', punyaKtp || punyaSim);

            // Kalau KTP dan SIM sudah ada, Langkah 2 dilewati seluruhnya
            document.getElementById('stepper-2').classList.toggle('hidden', skipBerkas);
            document.getElementById('conn-2').classList.toggle('hidden', skipBerkas);
            document.getElementById('badge-3').textContent = skipBerkas ? '2' : '3';
            document.getElementById('btn-step1').textContent =
                skipBerkas ? 'Lanjut ke Pembayaran →' : 'Lanjut ke Unggah Berkas →';

            // Checkbox survey hanya untuk pelanggan baru
            document.getElementById('survey-box').classList.toggle('hidden', found);
        }

        async function cekPenyewa() {
            const nik = nikEl.value.trim();
            const hp = hpEl.value.trim();
            if (!/^\d{16}$/.test(nik) || hp.replace(/\D/g, '').length < 9) return;

            try {
                const res = await fetch("{{ route('public.cek-penyewa') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        nik,
                        no_hp: hp
                    })
                });
                if (!res.ok) throw new Error();
                setReturning(await res.json());
            } catch (e) {
                setReturning({
                    found: false
                });
            }
        }

        function jadwalCek() {
            setReturning({
                found: false
            });
            clearTimeout(lookupTimer);
            lookupTimer = setTimeout(cekPenyewa, 500);
        }
        nikEl.addEventListener('input', jadwalCek);
        hpEl.addEventListener('input', jadwalCek);
        cekPenyewa(); // jika halaman dimuat ulang dengan old() setelah error validasi

        // ===== Wizard =====
        let current = 1;
        let activeStream = null;

        function paintStepper(n) {
            for (let i = 1; i <= 3; i++) {
                const badge = document.getElementById('badge-' + i);
                const title = document.getElementById('title-' + i);
                const aktif = i <= n;
                badge.className =
                    'w-8 h-8 rounded-full font-extrabold text-xs flex items-center justify-center transition ' +
                    (aktif ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 text-slate-400');
                title.className = 'text-[11px] sm:text-xs font-bold transition ' +
                    (aktif ? 'text-slate-900' : 'text-slate-400');
            }
        }

        function goToStep(n) {
            stopActiveCamera();

            // Langkah 2 dilewati kalau KTP & SIM sudah tersimpan
            if (n === 2 && skipBerkas) n = current < 2 ? 3 : 1;

            if (n > current) {
                const fields = document.querySelectorAll('#step-' + current + ' input, #step-' + current +
                    ' select, #step-' + current + ' textarea');
                for (const f of fields) {
                    if (f && !f.checkValidity()) {
                        f.reportValidity();
                        return;
                    }
                }

                // KTP wajib sebelum lanjut ke pembayaran (kecuali sudah tersimpan)
                if (current === 2 && n === 3 && !punyaKtp) {
                    const ktp = document.getElementById('input-ktp');
                    if (!ktp.files.length) {
                        const err = document.getElementById('ktp-error');
                        err.classList.remove('hidden');
                        err.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                        return;
                    }
                }
            }

            document.querySelectorAll('.step').forEach(s => s.classList.add('hidden'));
            document.getElementById('step-' + n).classList.remove('hidden');
            current = n;
            paintStepper(n);
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        // 1. Menyalakan kamera live
        async function startCamera(type) {
            stopActiveCamera();

            const triggerBox = document.getElementById(`trigger-box-${type}`);
            const cameraContainer = document.getElementById(`camera-container-${type}`);
            const videoElement = document.getElementById(`video-${type}`);

            triggerBox.classList.add('hidden');
            cameraContainer.classList.remove('hidden');

            try {
                activeStream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: {
                            exact: "environment"
                        }
                    },
                    audio: false
                });
            } catch (err) {
                try {
                    activeStream = await navigator.mediaDevices.getUserMedia({
                        video: true,
                        audio: false
                    });
                } catch (e) {
                    alert("Akses kamera ditolak atau tidak didukung oleh browser Anda.");
                    cameraContainer.classList.add('hidden');
                    triggerBox.classList.remove('hidden');
                    return;
                }
            }

            videoElement.srcObject = activeStream;
        }

        // 2. Menghentikan stream kamera
        function stopActiveCamera() {
            if (activeStream) {
                activeStream.getTracks().forEach(track => track.stop());
                activeStream = null;
            }
        }

        // 3. Jepret: crop tengah frame sesuai rasio kartu
        function captureMedia(type) {
            const video = document.getElementById(`video-${type}`);
            const vw = video.videoWidth || 1280;
            const vh = video.videoHeight || 720;

            let sw, sh, sx, sy;
            if (vw / vh > RASIO_KARTU) {
                sh = vh;
                sw = vh * RASIO_KARTU;
                sx = (vw - sw) / 2;
                sy = 0;
            } else {
                sw = vw;
                sh = vw / RASIO_KARTU;
                sx = 0;
                sy = (vh - sh) / 2;
            }

            const w = Math.min(Math.round(sw), 1200);
            const h = Math.round(w / RASIO_KARTU);

            const canvas = document.createElement('canvas');
            canvas.width = w;
            canvas.height = h;
            canvas.getContext('2d').drawImage(video, sx, sy, sw, sh, 0, 0, w, h);

            stopActiveCamera();

            canvas.toBlob(function(finalBlob) {
                const fileName = type === 'ktp' ? 'foto_ktp.jpg' : 'foto_sim.jpg';
                const file = new File([finalBlob], fileName, {
                    type: 'image/jpeg',
                    lastModified: Date.now()
                });

                const dt = new DataTransfer();
                dt.items.add(file);
                document.getElementById(`input-${type}`).files = dt.files;

                if (type === 'ktp') {
                    document.getElementById('ktp-error').classList.add('hidden');
                }

                const preview = document.getElementById(`${type}-preview`);
                preview.src = URL.createObjectURL(finalBlob);
                preview.classList.remove('hidden');

                document.getElementById(`camera-container-${type}`).classList.add('hidden');
                document.getElementById(`trigger-box-${type}`).classList.remove('hidden');
            }, 'image/jpeg', 0.85);
        }

        (function() {
            const start = {{ $startStep }};
            document.querySelectorAll('.step').forEach(s => s.classList.add('hidden'));
            document.getElementById('step-' + start).classList.remove('hidden');
            current = start;
            paintStepper(start);
        })();
    </script>
@endsection
