<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="{{ asset('Favicon.ico') }}">
    <title>Login Administrator - SPK Rental Mobil</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-800 antialiased">

    <div class="min-h-screen flex items-center justify-center p-4 md:p-8">

        <!-- CARD MAIN CONTAINER -->
        <div
            class="w-full max-w-4xl bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row relative my-auto">

            <!-- 1. SISI KIRI: BRANDING HERO -->
            <div
                class="relative bg-gradient-to-br from-blue-700 via-blue-800 to-slate-900 text-white p-8 md:p-12 md:w-5/12 flex flex-col justify-between items-center text-center min-h-[240px] md:min-h-[520px]">

                <div class="relative z-30 my-auto flex flex-col items-center">
                    <!-- Icon Mobil / SPK -->
                    <div
                        class="w-20 h-20 md:w-24 md:h-24 bg-white/10 rounded-2xl flex items-center justify-center border border-white/20 shadow-inner mb-4 p-3 backdrop-blur-sm overflow-hidden">
                        <img src="{{ asset('images/auth/logo.webp') }}" alt="Ilustrasi SPK"
                            class="w-full h-full object-cover rounded-xl">
                    </div>

                    <p class="text-xs uppercase tracking-widest text-blue-200 font-semibold mb-1">Aplikasi Management
                    </p>
                    <h1 class="text-2xl md:text-3xl font-black tracking-tight drop-shadow-md">Rental Mobil</h1>

                    <p class="text-xs text-blue-100/80 mt-3 max-w-xs hidden md:block leading-relaxed">
                        Sistem Informasi Pengelolaan Database Penyewa dan Pembuatan SPK Rental Mobil dengan Cepat &
                        Aman.
                    </p>
                </div>

                <!-- MOBILE MULTI-LAYER SMOOTH WAVES -->
                <div class="absolute -bottom-1 left-0 right-0 md:hidden pointer-events-none z-20 h-14 w-full">
                    <svg class="absolute inset-0 w-full h-full text-blue-600/40 fill-current" viewBox="0 0 1440 120"
                        preserveAspectRatio="none">
                        <path d="M0,20 C360,90 720,0 1080,70 C1260,95 1380,25 1440,35 L1440,120 L0,120 Z"></path>
                    </svg>
                    <svg class="absolute inset-0 w-full h-full text-white fill-current" viewBox="0 0 1440 120"
                        preserveAspectRatio="none">
                        <path d="M0,50 C320,110 640,20 960,80 C1200,100 1360,40 1440,50 L1440,120 L0,120 Z"></path>
                    </svg>
                </div>
            </div>

            <!-- 2. SISI KANAN: FORM LOGIN -->
            <div class="p-8 md:p-12 md:w-7/12 flex flex-col justify-center bg-white relative z-10 md:pl-16">

                <!-- TOMBOL KEMBALI KE HOME -->
                <div class="mb-4">
                    <a href="{{ route('home') }}"
                        class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-blue-700 transition group">
                        <svg class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>

                <div class="mb-6">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-slate-800">Masuk Administrator</h2>
                    <p class="text-xs text-slate-400 mt-1">Silakan masukkan email dan kata sandi Anda</p>
                </div>

                <!-- Session Status -->
                @if (session('status'))
                    <div
                        class="mb-4 text-xs font-medium text-green-600 bg-green-50 p-3 rounded-lg border border-green-200">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700">E-mail Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                            class="block mt-1 w-full border-0 border-b-2 border-slate-200 rounded-none px-0 py-2 focus:ring-0 focus:border-blue-700 text-sm transition"
                            placeholder="admin@rental.com" required autofocus autocomplete="username" />
                        @if ($errors->has('email'))
                            <p class="text-xs text-red-600 mt-1">{{ $errors->first('email') }}</p>
                        @endif
                    </div>

                    <!-- Password -->
                    <!-- Password -->
                    <div x-data="{ showPassword: false }">
                        <label for="password" class="block text-xs font-bold text-slate-700">Password</label>
                        <div class="relative flex items-center">
                            <input id="password" :type="showPassword ? 'text' : 'password'" name="password"
                                class="block mt-1 w-full border-0 border-b-2 border-slate-200 rounded-none px-0 py-2 pr-10 focus:ring-0 focus:border-blue-700 text-sm transition"
                                placeholder="••••••••" required autocomplete="current-password" />

                            <!-- Tombol Mata (Show/Hide) -->
                            <button type="button" @click="showPassword = !showPassword"
                                class="absolute right-0 bottom-2 text-slate-400 hover:text-slate-600 focus:outline-none">
                                <!-- Ikon Mata Terbuka (Muncul saat password terlihat) -->
                                <svg x-show="showPassword" class="w-5 h-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <!-- Ikon Mata Tertutup (Muncul saat password disembunyikan) -->
                                <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                        @if ($errors->has('password'))
                            <p class="text-xs text-red-600 mt-1">{{ $errors->first('password') }}</p>
                        @endif
                    </div>
                    <!-- Remember Me -->
                    <div class="flex items-center justify-between pt-1">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer">
                            <input id="remember_me" type="checkbox" name="remember"
                                class="rounded border-slate-300 text-blue-700 shadow-sm focus:ring-blue-700">
                            <span class="ms-2 text-xs font-semibold text-slate-600">Ingat Saya</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-4">
                        <button type="submit"
                            class="w-full justify-center bg-blue-700 hover:bg-blue-800 text-white font-bold py-3 px-8 rounded-xl text-xs transition shadow-md">
                            Masuk ke Dashboard
                        </button>
                    </div>
                </form>

            </div>

        </div>
    </div>

</body>

</html>
