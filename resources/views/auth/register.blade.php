<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#064e3b">
    <title>Daftar Akun - E-Mushaf Isyarat Hijaiyah</title>

    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="icon" href="{{ asset('icons/icon-192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Amiri:wght@400;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50 font-sans text-gray-800 antialiased selection:bg-emerald-600 selection:text-white">

    {{-- LAYOUT SPLIT: KIRI LOGO & BRANDING, KANAN FORM REGISTER --}}
    <div class="min-h-screen flex flex-col md:flex-row">

        {{-- SISI KIRI (DESKTOP & LAPTOP): LOGO AL-QUR'AN BESAR & BRANDING APLIKASI --}}
        <div class="w-full md:w-5/12 lg:w-5/12 xl:w-5/12 bg-gradient-to-br from-[#064e3b] via-[#043e2e] to-[#022c22] text-white p-8 sm:p-10 lg:p-12 flex flex-col justify-between relative overflow-hidden shrink-0">

            {{-- Cahaya Halus Ambient di Belakang Logo --}}
            <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-80 h-80 rounded-full bg-emerald-400/20 blur-3xl pointer-events-none"></div>
            <div class="absolute bottom-10 right-10 w-64 h-64 rounded-full bg-teal-400/15 blur-3xl pointer-events-none"></div>

            {{-- Header Mini Kiri Atas --}}
            <div class="relative z-10 flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-emerald-300 shadow-xs">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"></path>
                        <path d="M6 6h10"></path>
                        <path d="M6 10h10"></path>
                    </svg>
                </div>
                <div>
                    <span class="text-xs font-black tracking-wider uppercase text-emerald-200">E-Mushaf</span>
                    <span class="text-[11px] text-emerald-300/80 block">Isyarat Hijaiyah Juz 30</span>
                </div>
            </div>

            {{-- Bagian Tengah: LOGO QURAN BESAR & DESKRIPSI UTAMA --}}
            <div class="relative z-10 my-8 sm:my-auto text-center">

                {{-- LOGO AL-QUR'AN ISYARAT / TUNA RUNGU --}}
                <div class="flex justify-center mb-5">
                    <div class="p-3 bg-white rounded-2xl shadow-xl shadow-emerald-950/30 border border-white/20 inline-flex items-center justify-center">
                        <img src="{{ asset('images/logo-alquran-isyarat.jpg') }}" alt="Logo Al-Qur'an Isyarat" class="w-48 sm:w-56 h-auto object-contain rounded-xl" />
                    </div>
                </div>

                {{-- Judul Aplikasi --}}
                <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight leading-tight">
                    E - Mushaf<br>
                    <span class="text-emerald-300 font-extrabold">Isyarat Hijaiyah</span>
                </h1>

                <p class="text-xs sm:text-sm text-emerald-100/90 mt-3 max-w-sm mx-auto leading-relaxed">
                    Media bantu muroja'ah Al-Qur'an dengan visual Isyarat Hijaiyah. Daftarkan akun Anda untuk mencatat seluruh progres hafalan secara otomatis.
                </p>

                {{-- Keunggulan Aplikasi --}}
                <div class="mt-6 pt-5 border-t border-white/15 space-y-2.5 text-left max-w-xs mx-auto text-xs text-emerald-200">
                    <div class="flex items-center gap-2.5">
                        <span class="text-emerald-400 font-bold">✓</span>
                        <span>Membaca Al-Qur'an Juz 30 & Isyarat Tangan</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="text-emerald-400 font-bold">✓</span>
                        <span>Simpan Riwayat Muroja'ah dan Titik Hafalan</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="text-emerald-400 font-bold">✓</span>
                        <span>Sinkronisasi Progres di Seluruh Perangkat</span>
                    </div>
                </div>

            </div>

            {{-- Bagian Bawah Kiri: Ayat Al-Qur'an --}}
            <div class="relative z-10 pt-4 border-t border-white/10 text-center text-xs text-emerald-300/80">
                <p class="font-serif text-sm text-emerald-200" dir="rtl">
                    وَلَقَدْ يَسَّرْنَا الْقُرْآنَ لِلذِّكْرِ فَهَلْ مِنْ مُدَّكِرٍ
                </p>
                <p class="mt-1 text-[11px] text-emerald-300/70">
                    "Dan sungguh, telah Kami mudahkan Al-Qur'an untuk peringatan..." (QS. Al-Qamar: 17)
                </p>
            </div>

        </div>

        {{-- SISI KANAN: FORM DAFTAR AKUN BERSIH & FOKUS --}}
        <div class="flex-1 bg-white p-6 sm:p-10 lg:p-14 flex items-center justify-center">

            <div class="w-full max-w-md space-y-6">

                {{-- Judul Halaman Sesuai Diagram Pengguna --}}
                <div>
                    <h2 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">
                        Daftar Akun
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-1.5 leading-relaxed">
                        Buat akun untuk menyimpan perkembangan muroja'ah Anda.
                    </p>
                </div>

                {{-- Notifikasi Error --}}
                @if ($errors->any())
                    <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 text-xs text-rose-900">
                        <p class="font-bold mb-1">Periksa kembali data Anda:</p>
                        <ul class="list-disc list-inside space-y-0.5 text-[11px] text-rose-700">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Form Daftar Sesuai Diagram --}}
                <form method="POST" action="{{ route('register.process') }}" class="space-y-4">
                    @csrf

                    {{-- Field Nama --}}
                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                            Nama
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Nama Lengkap"
                            required
                            autofocus
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-gray-50 hover:bg-white focus:bg-white focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 text-sm font-medium text-gray-900 transition placeholder:text-gray-400"
                        >
                    </div>

                    {{-- Field Email --}}
                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                            Email
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            required
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-gray-50 hover:bg-white focus:bg-white focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 text-sm font-medium text-gray-900 transition placeholder:text-gray-400"
                        >
                    </div>

                    {{-- Field Password --}}
                    <div>
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                            Password
                        </label>
                        <div class="relative">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Minimal 8 karakter"
                                required
                                class="w-full pl-4 pr-11 py-3 rounded-xl border border-gray-300 bg-gray-50 hover:bg-white focus:bg-white focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 text-sm font-medium text-gray-900 transition placeholder:text-gray-400"
                            >
                            <button
                                type="button"
                                onclick="togglePasswordVisibility('password', this)"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-emerald-700 transition cursor-pointer"
                                aria-label="Tampilkan kata sandi"
                            >
                                <svg class="w-5 h-5 icon-eye-off" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.524 10.524 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                                <svg class="w-5 h-5 icon-eye hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Field Konfirmasi Password --}}
                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                            Konfirmasi Password
                        </label>
                        <div class="relative">
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Ulangi kata sandi"
                                required
                                class="w-full pl-4 pr-11 py-3 rounded-xl border border-gray-300 bg-gray-50 hover:bg-white focus:bg-white focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 text-sm font-medium text-gray-900 transition placeholder:text-gray-400"
                            >
                            <button
                                type="button"
                                onclick="togglePasswordVisibility('password_confirmation', this)"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-emerald-700 transition cursor-pointer"
                                aria-label="Tampilkan konfirmasi kata sandi"
                            >
                                <svg class="w-5 h-5 icon-eye-off" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.524 10.524 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                                <svg class="w-5 h-5 icon-eye hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Tombol Daftar Akun --}}
                    <button
                        type="submit"
                        class="w-full py-3.5 px-4 rounded-xl bg-gray-900 hover:bg-emerald-800 text-white font-bold text-sm shadow-sm hover:shadow-md transition duration-200 cursor-pointer text-center"
                    >
                        Daftar Akun
                    </button>
                </form>

                {{-- Link Masuk Sesuai Diagram Pengguna --}}
                <div class="text-center text-xs text-gray-600">
                    <span>Sudah memiliki akun?</span>
                    <a href="{{ route('login') }}" class="font-bold text-gray-900 hover:text-emerald-700 hover:underline ml-1">
                        Masuk
                    </a>
                </div>

                {{-- Divider Atau --}}
                <div class="relative my-4">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-200"></div>
                    </div>
                    <div class="relative flex justify-center text-xs uppercase">
                        <span class="bg-white px-3 text-gray-400 font-bold tracking-wider">
                            Atau
                        </span>
                    </div>
                </div>

                {{-- Tombol Masuk Tanpa Akun --}}
                <div>
                    <a
                        href="{{ route('guest') }}"
                        class="w-full py-3 px-4 rounded-xl border border-gray-900 bg-gray-100 hover:bg-gray-900 hover:text-white text-gray-900 font-bold text-sm transition duration-200 flex items-center justify-center gap-2 text-center"
                    >
                        <span>Masuk Tanpa Akun</span>
                        <span>→</span>
                    </a>
                </div>

                <div class="text-center pt-2 text-[11px] text-gray-400">
                    E-Mushaf Isyarat Hijaiyah &copy; {{ date('Y') }}
                </div>

            </div>

        </div>

    </div>

    {{-- Script toggle password --}}
    <script>
        function togglePasswordVisibility(fieldId, btnEl) {
            const input = document.getElementById(fieldId);
            if (!input) return;

            const eyeOff = btnEl.querySelector('.icon-eye-off');
            const eye = btnEl.querySelector('.icon-eye');

            if (input.type === 'password') {
                // Tampilkan password (teks terlihat) -> Icon berubah menjadi mata terbuka
                input.type = 'text';
                if (eyeOff) eyeOff.classList.add('hidden');
                if (eye) eye.classList.remove('hidden');
                btnEl.setAttribute('aria-label', 'Sembunyikan kata sandi');
            } else {
                // Sembunyikan password (titik-titik) -> Icon berubah menjadi mata tertutup/dicoret
                input.type = 'password';
                if (eyeOff) eyeOff.classList.remove('hidden');
                if (eye) eye.classList.add('hidden');
                btnEl.setAttribute('aria-label', 'Tampilkan kata sandi');
            }
        }
    </script>

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(() => {});
            });
        }
    </script>

</body>
</html>