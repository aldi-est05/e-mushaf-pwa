<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#047857">

    <title>@yield('title', 'E-Mushaf Isyarat Hijaiyah')</title>

    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="icon" href="{{ asset('icons/icon-192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Amiri:wght@400;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="min-h-screen bg-gray-50 text-gray-800 antialiased font-sans">

    @php
        $currentRoute = request()->route()?->getName();

        $navigation = [
            [
                'label' => 'Beranda',
                'route' => 'home',
                'icon' => '⌂',
                'active' => ['home'],
            ],
            [
                'label' => 'Daftar Surah',
                'route' => 'surah.index',
                'icon' => '▤',
                'active' => ['surah.index', 'surah.show'],
            ],
            [
                'label' => 'Muraja’ah',
                'route' => 'murojaah.index',
                'icon' => '↻',
                'active' => ['murojaah.index', 'murojaah.practice'],
            ],
            [
                'label' => 'Progres',
                'route' => 'progres.index',
                'icon' => '▥',
                'active' => ['progres.index'],
            ],
            [
                'label' => 'Panduan',
                'route' => 'panduan.section',
                'url' => route('home') . '#panduan',
                'icon' => '?',
                'active' => [],
            ],
        ];
    @endphp

    <div class="min-h-screen bg-gray-50 flex flex-col lg:flex-row">

        {{-- SIDEBAR DESKTOP (Flex Sibling Alami - Bebas Overlap) --}}
        <aside class="hidden lg:flex lg:flex-col w-64 shrink-0 h-screen sticky top-0 border-r border-gray-200/80 bg-white z-30 shadow-[1px_0_4px_rgba(0,0,0,0.02)]">

            {{-- Brand Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3 px-6 py-5 border-b border-gray-100 hover:bg-emerald-50/30 transition shrink-0">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-700 text-white shadow-sm">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:20px;height:20px;">
                        <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"></path>
                        <path d="M6 6h10"></path>
                        <path d="M6 10h10"></path>
                    </svg>
                </div>

                <div>
                    <p class="text-base font-extrabold tracking-tight text-gray-900 leading-tight">
                        E-Mushaf
                    </p>
                    <p class="text-xs font-semibold text-emerald-700">
                        Isyarat Hijaiyah
                    </p>
                </div>
            </a>

            {{-- Navigasi Sidebar --}}
            <nav class="flex-1 space-y-1.5 px-4 py-5 overflow-y-auto" aria-label="Navigasi utama">
                @php
                    $isHomeActive = ($currentRoute === 'home' || empty($currentRoute));
                @endphp

                {{-- Beranda (Kotak Outline Rapi) --}}
                <div>
                    <a href="{{ route('home') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 text-sm transition rounded-xl
                       {{ $isHomeActive
                            ? 'border-2 border-gray-900 bg-white text-gray-900 font-bold shadow-xs'
                            : 'text-gray-600 hover:text-emerald-800 hover:bg-emerald-50/50 font-medium' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 {{ $isHomeActive ? 'text-gray-900' : 'text-gray-400' }}" style="width:18px;height:18px;">
                            <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                        <span>Beranda</span>
                    </a>
                </div>

                {{-- Daftar Surah --}}
                <div>
                    <a href="{{ route('surah.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 text-sm transition rounded-xl {{ $currentRoute === 'surah.index' ? 'border-2 border-gray-900 bg-white text-gray-900 font-bold shadow-xs' : 'text-gray-600 hover:text-emerald-800 hover:bg-emerald-50/50 font-medium' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 text-gray-400" style="width:18px;height:18px;">
                            <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"></path>
                            <path d="M6 6h10"></path>
                            <path d="M6 10h10"></path>
                        </svg>
                        <span>Daftar Surah</span>
                    </a>
                </div>

                {{-- Muraja’ah --}}
                <div>
                    @auth
                        <a href="{{ route('murojaah.index') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 text-sm transition rounded-xl {{ in_array($currentRoute, ['murojaah.index', 'murojaah.practice']) ? 'border-2 border-gray-900 bg-white text-gray-900 font-bold shadow-xs' : 'text-gray-600 hover:text-emerald-800 hover:bg-emerald-50/50 font-medium' }}">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 text-gray-400" style="width:18px;height:18px;">
                                <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path>
                                <path d="M3 3v5h5"></path>
                                <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"></path>
                                <path d="M16 16h5v5"></path>
                            </svg>
                            <span>Muraja’ah</span>
                        </a>
                    @else
                        @php
                            $isMurojaahActive = in_array($currentRoute, ['murojaah.index', 'murojaah.practice']);
                        @endphp
                        <button type="button"
                                onclick="openGuestMurojaahModal('{{ route('murojaah.index') }}')"
                                class="w-full flex items-center gap-3 px-3.5 py-2.5 text-sm transition rounded-xl {{ $isMurojaahActive ? 'border-2 border-gray-900 bg-white text-gray-900 font-bold shadow-xs' : 'text-gray-600 hover:text-emerald-800 hover:bg-emerald-50/50 font-medium' }} text-left cursor-pointer">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 {{ $isMurojaahActive ? 'text-gray-900' : 'text-gray-400' }}" style="width:18px;height:18px;">
                                <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path>
                                <path d="M3 3v5h5"></path>
                                <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"></path>
                                <path d="M16 16h5v5"></path>
                            </svg>
                            <span>Muraja’ah</span>
                        </button>
                    @endauth
                </div>

                {{-- Progres --}}
                <div>
                    @auth
                        <a href="{{ route('progres.index') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 text-sm transition rounded-xl {{ $currentRoute === 'progres.index' ? 'border-2 border-gray-900 bg-white text-gray-900 font-bold shadow-xs' : 'text-gray-600 hover:text-emerald-800 hover:bg-emerald-50/50 font-medium' }}">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 {{ $currentRoute === 'progres.index' ? 'text-gray-900' : 'text-gray-400' }}" style="width:18px;height:18px;">
                                <line x1="18" y1="20" x2="18" y2="10"></line>
                                <line x1="12" y1="20" x2="12" y2="4"></line>
                                <line x1="6" y1="20" x2="6" y2="14"></line>
                            </svg>
                            <span>Progres</span>
                        </a>
                    @else
                        @php
                            $isProgresActive = ($currentRoute === 'progres.index');
                        @endphp
                        <button type="button"
                                onclick="openGuestProgresModal()"
                                class="w-full flex items-center gap-3 px-3.5 py-2.5 text-sm transition rounded-xl {{ $isProgresActive ? 'border-2 border-gray-900 bg-white text-gray-900 font-bold shadow-xs' : 'text-gray-600 hover:text-emerald-800 hover:bg-emerald-50/50 font-medium' }} text-left cursor-pointer">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 {{ $isProgresActive ? 'text-gray-900' : 'text-gray-400' }}" style="width:18px;height:18px;">
                                <line x1="18" y1="20" x2="18" y2="10"></line>
                                <line x1="12" y1="20" x2="12" y2="4"></line>
                                <line x1="6" y1="20" x2="6" y2="14"></line>
                            </svg>
                            <span>Progres</span>
                        </button>
                    @endauth
                </div>

                {{-- Panduan --}}
                <div>
                    <a href="{{ route('home') }}#panduan"
                       class="flex items-center gap-3 px-3.5 py-2.5 text-sm transition rounded-xl text-gray-600 hover:text-emerald-800 hover:bg-emerald-50/50 font-medium">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 text-gray-400" style="width:18px;height:18px;">
                            <circle cx="12" cy="12" r="10"></circle>
                            <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                            <line x1="12" y1="17" x2="12.01" y2="17"></line>
                        </svg>
                        <span>Panduan</span>
                    </a>
                </div>

                @auth
                    <div class="pt-1">
                        <a href="{{ route('history') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 text-sm transition rounded-xl {{ $currentRoute === 'history' ? 'border-2 border-gray-900 bg-white text-gray-900 font-bold shadow-xs' : 'text-gray-600 hover:text-emerald-800 hover:bg-emerald-50/50 font-medium' }}">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 text-gray-400" style="width:18px;height:18px;">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            <span>Riwayat Bacaan</span>
                        </a>
                    </div>
                @endauth
            </nav>

            {{-- User Bottom Box Sesuai Desain Awal --}}
            <div class="p-4 border-t border-gray-100 shrink-0">
                @auth
                    <div class="rounded-2xl bg-gray-50/80 border border-gray-200/70 p-3">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full bg-emerald-700 text-white font-bold flex items-center justify-center text-xs shrink-0 shadow-xs">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs font-bold text-gray-900 leading-tight">
                                    {{ auth()->user()->name }}
                                </p>
                                <p class="text-[10px] text-gray-400 font-medium truncate">
                                    Akun Terdaftar
                                </p>
                            </div>
                        </div>

                        <form action="{{ route('logout') }}" method="POST" class="mt-2 text-center">
                            @csrf
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-700 transition cursor-pointer">
                                Keluar dari Akun
                            </button>
                        </form>
                    </div>
                @else
                    <div class="text-center p-3.5 rounded-2xl bg-emerald-50/70 border border-emerald-100">
                        <p class="text-xs text-emerald-800 font-bold mb-1">Mode Tamu</p>
                        <p class="text-[11px] text-emerald-700/80 mb-3">Login untuk menyimpan riwayat hafalan</p>
                        <a href="{{ route('login') }}"
                           class="block w-full py-2 px-3 rounded-xl bg-emerald-700 text-white font-bold text-xs shadow-xs hover:bg-emerald-800 transition">
                            Masuk Akun
                        </a>
                    </div>
                @endauth
            </div>
        </aside>

        {{-- AREA KONTEN UTAMA (Flex Sibling - Selalu di Kanan Sidebar) --}}
        <div class="flex-1 min-w-0 flex flex-col min-h-screen">

            {{-- HEADER: NON-STICKY (TIDAK MENGIKUT SAAT SCROLL), HANYA SEARCH, NOTIFIKASI & AKUN --}}
            <header class="border-b border-gray-200/80 bg-white">
                <div class="flex items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">

                    {{-- Tombol Menu Mobile & Sapaan Singkat --}}
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        <button type="button"
                                id="mobile-menu-button"
                                aria-controls="mobile-menu"
                                aria-expanded="false"
                                class="flex h-10 w-10 items-center justify-center rounded-xl border border-gray-200 text-xl text-gray-700 lg:hidden hover:bg-gray-50 shrink-0">
                            ☰
                        </button>

                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-gray-900 leading-tight">
                                @auth
                                    Assalamu'alaikum, {{ explode(' ', auth()->user()->name)[0] }}
                                @else
                                    Selamat Datang di E-Mushaf
                                @endauth
                            </p>
                            <p class="truncate text-[11px] text-gray-400 font-medium">
                                Yuk mulai membaca &amp; muraja'ah hari ini
                            </p>
                        </div>
                    </div>

                    {{-- Right Header: HANYA NOTIFIKASI & AKUN --}}
                    <div class="flex items-center gap-2 sm:gap-3 relative shrink-0">

                        {{-- Tombol Lonceng Notifikasi (Hanya Icon - Klik untuk Pengaturan Jadwal) --}}
                        <div class="relative">
                            <button
                                type="button"
                                id="notification-button"
                                aria-label="Pengaturan Jadwal Pengingat Muroja'ah"
                                class="relative flex h-10 w-10 items-center justify-center rounded-full text-gray-700 hover:bg-gray-100 hover:text-emerald-700 transition cursor-pointer"
                            >
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                                @auth
                                    <span id="notification-badge" class="absolute top-2 right-2 w-2 h-2 rounded-full bg-emerald-500 ring-2 ring-white"></span>
                                @endauth
                            </button>

                            {{-- Modal / Dropdown Notifikasi Pengingat Muroja'ah --}}
                            <div
                                id="notification-popover"
                                class="hidden absolute right-0 mt-2 w-80 sm:w-96 rounded-2xl bg-white border border-gray-200 shadow-2xl p-5 z-50 text-left"
                            >
                                @auth
                                    <div class="flex items-center justify-between border-b border-gray-100 pb-3 mb-3">
                                        <div class="flex items-center gap-2">
                                            <span class="text-emerald-700 text-lg">🔔</span>
                                            <div>
                                                <h3 class="font-bold text-gray-900 text-sm">Jadwal Pengingat Muroja’ah</h3>
                                                <p class="text-[11px] text-emerald-800 font-semibold" id="active-schedule-label">
                                                    Aktif: Pukul 18:30 (Ba'da Maghrib)
                                                </p>
                                            </div>
                                        </div>
                                        <span class="text-[11px] px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 font-bold" id="reminder-status-badge">
                                            ● Aktif
                                        </span>
                                    </div>

                                    <div class="space-y-3.5">
                                        <div>
                                            <label class="block text-xs font-bold text-gray-700 mb-1.5">
                                                1. Pilih Waktu Pengingat Muroja'ah:
                                            </label>
                                            <div class="grid grid-cols-2 gap-2 text-xs">
                                                <button type="button" onclick="setReminderTime('05:30', 'Ba\'da Subuh')" class="reminder-slot p-2.5 rounded-xl border border-gray-200 hover:border-emerald-500 hover:bg-emerald-50 text-left font-medium text-gray-700 transition cursor-pointer">
                                                    🌅 Subuh (05:30)
                                                </button>
                                                <button type="button" onclick="setReminderTime('16:00', 'Ba\'da Ashar')" class="reminder-slot p-2.5 rounded-xl border border-gray-200 hover:border-emerald-500 hover:bg-emerald-50 text-left font-medium text-gray-700 transition cursor-pointer">
                                                    ☀️ Ashar (16:00)
                                                </button>
                                                <button type="button" onclick="setReminderTime('18:30', 'Ba\'da Maghrib')" class="reminder-slot p-2.5 rounded-xl border border-emerald-500 bg-emerald-50/90 text-left font-bold text-emerald-900 transition cursor-pointer">
                                                    🕌 Maghrib (18:30)
                                                </button>
                                                <button type="button" onclick="setReminderTime('20:30', 'Ba\'da Isya')" class="reminder-slot p-2.5 rounded-xl border border-gray-200 hover:border-emerald-500 hover:bg-emerald-50 text-left font-medium text-gray-700 transition cursor-pointer">
                                                    🌙 Isya (20:30)
                                                </button>
                                            </div>

                                            <div class="mt-2.5 flex items-center gap-2">
                                                <input type="time" id="custom-time-picker" value="18:30" class="flex-1 px-3 py-1.5 rounded-xl border border-gray-300 text-xs font-semibold text-gray-700 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                                                <button type="button" onclick="setCustomReminderTime()" class="px-3 py-1.5 rounded-xl bg-gray-100 hover:bg-emerald-100 text-emerald-800 font-bold text-xs border border-gray-200 transition cursor-pointer">
                                                    Setel Jam
                                                </button>
                                            </div>
                                        </div>

                                        {{-- Area Pengujian Cepat & Mudah --}}
                                        <div class="pt-2.5 border-t border-gray-100">
                                            <label class="block text-xs font-bold text-gray-700 mb-1.5">
                                                2. Uji Coba Pengingat (Sangat Mudah Dicoba):
                                            </label>
                                            <div class="grid grid-cols-2 gap-2">
                                                <button
                                                    type="button"
                                                    onclick="triggerTestNotificationNow()"
                                                    class="py-2.5 px-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-[11px] sm:text-xs shadow-xs transition flex items-center justify-center gap-1 cursor-pointer text-center"
                                                >
                                                    <span>🔔 Uji Sekarang</span>
                                                </button>
                                                <button
                                                    type="button"
                                                    id="btn-countdown-test"
                                                    onclick="startCountdownTest(5)"
                                                    class="py-2.5 px-2 rounded-xl bg-gray-900 hover:bg-emerald-900 text-white font-bold text-[11px] sm:text-xs shadow-xs transition flex items-center justify-center gap-1 cursor-pointer text-center"
                                                >
                                                    <span>⏱️ Uji (5 Detik)</span>
                                                </button>
                                            </div>
                                            <p class="text-[11px] text-gray-500 mt-2 leading-relaxed bg-gray-50 p-2.5 rounded-xl border border-gray-100">
                                                💡 <strong>Cara Pengujian:</strong> Tekan <em>Uji (5 Detik)</em> lalu buka tab lain atau minimalkan browser. Notifikasi & nada lonceng akan berdering otomatis setelah 5 detik!
                                            </p>
                                        </div>
                                    </div>
                                @else
                                    <div class="text-center py-2">
                                        <div class="w-12 h-12 rounded-full bg-emerald-50 text-emerald-700 flex items-center justify-center text-2xl mx-auto mb-3">
                                            🔔
                                        </div>
                                        <h3 class="font-bold text-gray-900 text-sm">
                                            Pengingat Jadwal Muroja’ah
                                        </h3>
                                        <p class="text-xs text-gray-500 mt-1.5 leading-relaxed">
                                            Fitur pengingat notifikasi hanya dapat diaktifkan jika Anda memiliki akun. Masuk sekarang untuk mengatur jadwal muroja’ah harian Anda.
                                        </p>
                                        <div class="mt-4 flex flex-col gap-2">
                                            <a href="{{ route('login') }}" class="w-full py-2 px-3 rounded-xl bg-emerald-700 text-white font-semibold text-xs text-center shadow-xs hover:bg-emerald-800 transition">
                                                Masuk ke Akun
                                            </a>
                                            <a href="{{ route('register') }}" class="w-full py-2 px-3 rounded-xl border border-gray-200 text-gray-700 font-semibold text-xs text-center hover:bg-gray-50 transition">
                                                Daftar Akun Baru
                                            </a>
                                        </div>
                                    </div>
                                @endauth
                            </div>
                        </div>

                        {{-- Profil Pengguna / Akun --}}
                        @auth
                            <div class="relative">
                                <button
                                    type="button"
                                    id="profile-dropdown-button"
                                    class="flex items-center gap-2 p-1 rounded-xl hover:bg-gray-100 transition cursor-pointer"
                                    aria-expanded="false"
                                >
                                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-emerald-700 text-white font-bold flex items-center justify-center text-sm shadow-xs">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>

                                    <div class="hidden md:block text-left">
                                        <p class="text-xs sm:text-sm font-bold text-gray-900 leading-tight">
                                            {{ auth()->user()->name }}
                                        </p>
                                        <p class="text-[11px] text-gray-400 font-medium">
                                            Mulai Mengaji
                                        </p>
                                    </div>
                                </button>

                                {{-- Menu Dropdown Profil --}}
                                <div
                                    id="profile-dropdown-menu"
                                    class="hidden absolute right-0 mt-2 w-48 rounded-2xl bg-white border border-gray-200 shadow-2xl py-2 z-50 text-sm font-medium text-gray-700"
                                >
                                    <a href="#akun" onclick="alert('Fitur Akun Saya: {{ auth()->user()->name }}')" class="block px-4 py-2 hover:bg-emerald-50 hover:text-emerald-800 transition">
                                        Akun Saya
                                    </a>
                                    <a href="#profil" onclick="alert('Profil Pengguna: Menghafal Al-Qur\'an Juz 30')" class="block px-4 py-2 hover:bg-emerald-50 hover:text-emerald-800 transition">
                                        Profil
                                    </a>
                                    <a href="javascript:void(0)" onclick="document.getElementById('notification-button').click()" class="block px-4 py-2 hover:bg-emerald-50 hover:text-emerald-800 transition">
                                        Pengaturan Jadwal
                                    </a>

                                    <div class="border-t border-gray-100 my-1"></div>

                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-2 text-rose-600 hover:bg-rose-50 transition cursor-pointer font-semibold">
                                            Keluar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('login') }}"
                               class="px-5 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs sm:text-sm transition shadow-xs">
                                Masuk
                            </a>
                        @endauth

                    </div>
                </div>

                {{-- NAVIGASI MOBILE DRAWER --}}
                <nav id="mobile-menu" class="hidden border-t border-gray-100 bg-white px-4 py-4 lg:hidden">
                    <div class="space-y-1">
                        @foreach ($navigation as $item)
                            @php
                                $isActive = $currentRoute === $item['route'];
                                $linkHref = $item['url'] ?? route($item['route']);
                                $isGuest = !auth()->check();
                                $onClickAttr = '';
                                if ($isGuest && $item['label'] === 'Muraja’ah') {
                                    $onClickAttr = "onclick=\"event.preventDefault(); openGuestMurojaahModal('" . route('murojaah.index') . "');\"";
                                } elseif ($isGuest && $item['label'] === 'Progres') {
                                    $onClickAttr = "onclick=\"event.preventDefault(); openGuestProgresModal();\"";
                                }
                            @endphp
                            <a href="{{ $linkHref }}"
                               {!! $onClickAttr !!}
                               class="block rounded-xl px-4 py-2.5 text-sm font-semibold
                               {{ $isActive ? 'bg-emerald-50 text-emerald-800' : 'text-gray-700 hover:bg-gray-50' }}">
                                {{ $item['label'] }}
                            </a>
                        @endforeach

                        @auth
                            <a href="{{ route('history') }}" class="block rounded-xl px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                                Riwayat Bacaan
                            </a>
                            <form action="{{ route('logout') }}" method="POST" class="pt-2">
                                @csrf
                                <button type="submit" class="w-full rounded-xl px-4 py-2 text-left text-sm font-semibold text-rose-600 hover:bg-rose-50">
                                    Keluar
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="block rounded-xl px-4 py-2.5 text-sm font-bold text-emerald-700 bg-emerald-50">
                                Masuk Akun
                            </a>
                        @endauth
                    </div>
                </nav>
            </header>

            {{-- Flash Messages --}}
            @if (session('success'))
                <div class="px-4 pt-5 sm:px-6 lg:px-8">
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800 flex items-center gap-2">
                        <span>✓</span>
                        <p>{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            {{-- KONTEN HALAMAN --}}
            <main class="flex-1 px-4 py-6 pb-24 sm:px-6 lg:px-8 lg:pb-6">
                @yield('content')
            </main>

            {{-- FOOTER SEDERHANA --}}
            <footer class="hidden lg:block border-t border-gray-200/60 bg-white py-4 text-center text-xs text-gray-400">
                E-Mushaf Isyarat Hijaiyah &copy; {{ date('Y') }} · Membantu Hafalan Al-Qur'an Indonesia
            </footer>

        </div>
    </div>

    {{-- NAVIGASI BAWAH (MOBILE) --}}
    <nav class="lg:hidden fixed inset-x-0 bottom-0 z-40 border-t border-gray-200 bg-white/95 backdrop-blur-md pb-[env(safe-area-inset-bottom)]" aria-label="Navigasi utama mobile">
        <div class="grid grid-cols-4">
            @php
                $bottomNavActive = fn ($routes) => in_array($currentRoute, $routes, true);
            @endphp

            <a href="{{ route('home') }}" class="flex flex-col items-center gap-1 py-2.5 text-[11px] font-semibold {{ $bottomNavActive(['home']) ? 'text-emerald-700' : 'text-gray-400' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                <span>Beranda</span>
            </a>

            <a href="{{ route('surah.index') }}" class="flex flex-col items-center gap-1 py-2.5 text-[11px] font-semibold {{ $bottomNavActive(['surah.index', 'surah.show']) ? 'text-emerald-700' : 'text-gray-400' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"></path><path d="M6 6h10"></path><path d="M6 10h10"></path></svg>
                <span>Baca Qur'an</span>
            </a>

            @auth
                <a href="{{ route('murojaah.index') }}" class="flex flex-col items-center gap-1 py-2.5 text-[11px] font-semibold {{ $bottomNavActive(['murojaah.index', 'murojaah.practice']) ? 'text-emerald-700' : 'text-gray-400' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path><path d="M3 3v5h5"></path><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"></path><path d="M16 16h5v5"></path></svg>
                    <span>Muraja'ah</span>
                </a>
            @else
                <button type="button" onclick="openGuestMurojaahModal('{{ route('murojaah.index') }}')" class="flex flex-col items-center gap-1 py-2.5 text-[11px] font-semibold {{ $bottomNavActive(['murojaah.index', 'murojaah.practice']) ? 'text-emerald-700' : 'text-gray-400' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path><path d="M3 3v5h5"></path><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"></path><path d="M16 16h5v5"></path></svg>
                    <span>Muraja'ah</span>
                </button>
            @endauth

            @auth
                <a href="{{ route('progres.index') }}" class="flex flex-col items-center gap-1 py-2.5 text-[11px] font-semibold {{ $bottomNavActive(['progres.index']) ? 'text-emerald-700' : 'text-gray-400' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                    <span>Progres</span>
                </a>
            @else
                <button type="button" onclick="openGuestProgresModal()" class="flex flex-col items-center gap-1 py-2.5 text-[11px] font-semibold {{ $bottomNavActive(['progres.index']) ? 'text-emerald-700' : 'text-gray-400' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                    <span>Progres</span>
                </button>
            @endauth
        </div>
    </nav>

    {{-- SCRIPT INTERAKSI HEADER & NOTIFIKASI PWA --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Mobile Menu
            const mobileBtn = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            if (mobileBtn && mobileMenu) {
                mobileBtn.addEventListener('click', () => {
                    mobileMenu.classList.toggle('hidden');
                });
            }

            // Profile Dropdown
            const profileBtn = document.getElementById('profile-dropdown-button');
            const profileDropdown = document.getElementById('profile-dropdown-menu');
            if (profileBtn && profileDropdown) {
                profileBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    profileDropdown.classList.toggle('hidden');
                    document.getElementById('notification-popover')?.classList.add('hidden');
                });
            }

            // Notification Popover
            const notifBtn = document.getElementById('notification-button');
            const notifPopover = document.getElementById('notification-popover');
            if (notifBtn && notifPopover) {
                notifBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    notifPopover.classList.toggle('hidden');
                    profileDropdown?.classList.add('hidden');
                });
            }

            // Click outside closes dropdowns
            document.addEventListener('click', (e) => {
                if (!profileDropdown?.contains(e.target) && !profileBtn?.contains(e.target)) {
                    profileDropdown?.classList.add('hidden');
                }
                if (!notifPopover?.contains(e.target) && !notifBtn?.contains(e.target)) {
                    notifPopover?.classList.add('hidden');
                }
            });
        });

        // Audio Chime synthesizer menggunakan Web Audio API (Merdu dan tanpa file mp3 eksternal)
        function playReminderChime() {
            try {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (!AudioCtx) return;
                const ctx = new AudioCtx();
                const now = ctx.currentTime;

                // Nada 1 (C5 - 523.25 Hz)
                const osc1 = ctx.createOscillator();
                const gain1 = ctx.createGain();
                osc1.type = 'sine';
                osc1.frequency.setValueAtTime(523.25, now);
                gain1.gain.setValueAtTime(0.25, now);
                gain1.gain.exponentialRampToValueAtTime(0.001, now + 0.9);
                osc1.connect(gain1);
                gain1.connect(ctx.destination);
                osc1.start(now);
                osc1.stop(now + 0.9);

                // Nada 2 (G5 - 783.99 Hz)
                const osc2 = ctx.createOscillator();
                const gain2 = ctx.createGain();
                osc2.type = 'sine';
                osc2.frequency.setValueAtTime(783.99, now + 0.18);
                gain2.gain.setValueAtTime(0.3, now + 0.18);
                gain2.gain.exponentialRampToValueAtTime(0.001, now + 1.3);
                osc2.connect(gain2);
                gain2.connect(ctx.destination);
                osc2.start(now + 0.18);
                osc2.stop(now + 1.3);
            } catch(err) {
                console.log("Audio not supported or blocked", err);
            }
        }

        // Tampilkan Toast Notifikasi Interaktif di Layar
        function showReminderToast(title, body) {
            const toast = document.getElementById('reminder-toast');
            if (toast) {
                if (title) document.getElementById('toast-title').textContent = title;
                if (body) document.getElementById('toast-body').textContent = body;
                toast.classList.remove('translate-y-[-150%]', 'opacity-0', 'pointer-events-none');
                toast.classList.add('translate-y-0', 'opacity-100', 'pointer-events-auto');
                playReminderChime();
            }
        }

        function hideReminderToast() {
            const toast = document.getElementById('reminder-toast');
            if (toast) {
                toast.classList.add('translate-y-[-150%]', 'opacity-0', 'pointer-events-none');
                toast.classList.remove('translate-y-0', 'opacity-100', 'pointer-events-auto');
            }
        }

        // Pengaturan Jadwal Notifikasi Muroja'ah
        function setReminderTime(time, label) {
            localStorage.setItem('emushaf_reminder_time', time);
            localStorage.setItem('emushaf_reminder_label', label);
            const labelEl = document.getElementById('active-schedule-label');
            if (labelEl) labelEl.textContent = `Aktif: Pukul ${time} (${label})`;

            document.querySelectorAll('.reminder-slot').forEach(el => {
                el.classList.remove('border-emerald-500', 'bg-emerald-50/90', 'font-bold', 'text-emerald-900');
                el.classList.add('border-gray-200', 'font-medium', 'text-gray-700');
            });

            if (event && event.currentTarget) {
                event.currentTarget.classList.add('border-emerald-500', 'bg-emerald-50/90', 'font-bold', 'text-emerald-900');
                event.currentTarget.classList.remove('border-gray-200', 'font-medium', 'text-gray-700');
            }

            showReminderToast("Jadwal Berhasil Disimpan! ✅", `Pengingat muroja'ah disetel setiap hari pukul ${time} (${label}).`);
        }

        function setCustomReminderTime() {
            const picker = document.getElementById('custom-time-picker');
            const timeVal = picker ? picker.value : '18:30';
            setReminderTime(timeVal, 'Waktu Kustom');
        }

        // Uji Coba Langsung Notifikasi
        function triggerTestNotificationNow() {
            const label = localStorage.getItem('emushaf_reminder_label') || "Ba'da Maghrib";
            showReminderToast(
                "Waktunya Muroja’ah Al-Qur'an! 📖🤲",
                `Mari istiqamah menjaga hafalan Anda. Waktu muroja’ah ${label} telah tiba!`
            );

            // Coba trigger Web Notification Browser jika diizinkan
            if ("Notification" in window) {
                if (Notification.permission === "granted") {
                    sendBrowserNotification();
                } else if (Notification.permission !== "denied") {
                    Notification.requestPermission().then(permission => {
                        if (permission === "granted") sendBrowserNotification();
                    });
                }
            }
        }

        // Uji Coba Notifikasi dengan Countdown 5 Detik
        function startCountdownTest(seconds = 5) {
            const btn = document.getElementById('btn-countdown-test');
            let remaining = seconds;
            if (btn) {
                btn.disabled = true;
                btn.textContent = `⏳ Menunggu (${remaining}s)...`;
            }

            const interval = setInterval(() => {
                remaining--;
                if (remaining > 0) {
                    if (btn) btn.textContent = `⏳ Menunggu (${remaining}s)...`;
                } else {
                    clearInterval(interval);
                    if (btn) {
                        btn.disabled = false;
                        btn.textContent = "⏱️ Uji (5 Detik)";
                    }
                    triggerTestNotificationNow();
                }
            }, 1000);
        }

        function sendBrowserNotification() {
            const label = localStorage.getItem('emushaf_reminder_label') || "Ba'da Maghrib";
            const notification = new Notification("Waktunya Muroja’ah Al-Qur'an! 📖🤲", {
                body: `Mari istiqamah menjaga hafalan Anda. Waktu muroja’ah ${label} telah tiba!`,
                icon: "/favicon.ico",
                badge: "/favicon.ico",
                tag: "murojaah-reminder"
            });

            notification.onclick = function() {
                window.focus();
                window.location.href = "{{ route('murojaah.index') }}";
            };
        }

        // Modal Handler Khusus Tamu saat Ingin Memulai Muroja'ah
        function openGuestMurojaahModal(targetUrl = '{{ route("murojaah.index") }}') {
            const modal = document.getElementById('guest-murojaah-modal');
            const continueBtn = document.getElementById('guest-murojaah-continue-btn');
            if (modal) {
                if (continueBtn && targetUrl) {
                    continueBtn.href = targetUrl;
                }
                modal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }
        }

        function closeGuestMurojaahModal() {
            const modal = document.getElementById('guest-murojaah-modal');
            if (modal) {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        }

        // Modal Handler Khusus Tamu saat Klik Menu Progres
        function openGuestProgresModal() {
            const modal = document.getElementById('guest-progres-modal');
            if (modal) {
                modal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }
        }

        function closeGuestProgresModal() {
            const modal = document.getElementById('guest-progres-modal');
            if (modal) {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        }
    </script>

    {{-- MODAL REKOMENDASI LOGIN UNTUK TAMU SAAT MULAI MUROJA'AH --}}
    <div id="guest-murojaah-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs hidden" role="dialog" aria-modal="true">
        <div class="relative w-full max-w-md rounded-3xl bg-white p-6 sm:p-7 shadow-2xl border border-gray-200 text-left">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-800 flex items-center justify-center text-2xl font-serif shadow-xs">
                        📖
                    </div>
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Mode Tamu</span>
                        <h3 class="text-lg font-black text-gray-900 leading-tight">
                            Mulai Muroja’ah Hafalan
                        </h3>
                    </div>
                </div>
                <button type="button" onclick="closeGuestMurojaahModal()" class="w-8 h-8 rounded-full hover:bg-gray-100 text-gray-400 hover:text-gray-700 flex items-center justify-center text-base font-bold transition cursor-pointer">
                    ✕
                </button>
            </div>

            <div class="mt-4 p-4 rounded-2xl bg-emerald-50/80 border border-emerald-100">
                <h4 class="text-xs font-bold text-emerald-950 flex items-center gap-1.5">
                    <span>💡</span> Ingin Riwayat Muroja’ah Anda Disimpan?
                </h4>
                <p class="text-xs text-emerald-900/80 mt-1.5 leading-relaxed">
                    Kami menyarankan untuk <strong>masuk menggunakan akun</strong> agar progres hafalan, tanda lancar per ayat, dan riwayat muroja’ah tersimpan rapi dan dapat diakses dari perangkat mana pun.
                </p>
            </div>

            <p class="text-xs text-gray-500 mt-3 leading-relaxed">
                Anda tetap dapat memuraja'ah dan mencoba metode isyarat hijaiyah sebagai tamu, namun capaian hafalan <strong>tidak akan disimpan</strong>.
            </p>

            <div class="mt-6 flex flex-col sm:flex-row gap-2.5">
                <a href="{{ route('login') }}" class="flex-1 py-2.5 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs text-center shadow-xs transition flex items-center justify-center gap-1.5">
                    <span>Masuk Menggunakan Akun</span>
                    <span>→</span>
                </a>
                <a id="guest-murojaah-continue-btn" href="{{ route('murojaah.index') }}" class="py-2.5 px-4 rounded-xl border border-gray-300 hover:bg-gray-100 text-gray-700 font-semibold text-xs text-center transition">
                    Lanjut Sebagai Tamu
                </a>
            </div>
        </div>
    </div>

    {{-- MODAL FITUR PROGRES UNTUK TAMU --}}
    <div id="guest-progres-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs hidden" role="dialog" aria-modal="true">
        <div class="relative w-full max-w-md rounded-3xl bg-white p-6 sm:p-7 shadow-2xl border border-gray-200 text-left">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-gray-100 text-gray-700 flex items-center justify-center text-2xl">
                        ▥
                    </div>
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500">Fitur Akun</span>
                        <h3 class="text-lg font-black text-gray-900 leading-tight">
                            Progres & Riwayat Hafalan
                        </h3>
                    </div>
                </div>
                <button type="button" onclick="closeGuestProgresModal()" class="w-8 h-8 rounded-full hover:bg-gray-100 text-gray-400 hover:text-gray-700 flex items-center justify-center text-base font-bold transition cursor-pointer">
                    ✕
                </button>
            </div>

            <p class="text-xs text-gray-600 mt-4 leading-relaxed">
                Fitur grafik progres, statistik kelancaran ayat, dan pencatatan riwayat muroja’ah hanya tersedia untuk pengguna yang telah masuk ke akun. Masuk sekarang untuk mulai memantau hafalan Anda.
            </p>

            <div class="mt-6 flex flex-col sm:flex-row gap-2.5">
                <a href="{{ route('login') }}" class="flex-1 py-2.5 px-4 rounded-xl bg-gray-900 hover:bg-emerald-800 text-white font-bold text-xs text-center transition">
                    Masuk ke Akun
                </a>
                <a href="{{ route('progres.index') }}" onclick="closeGuestProgresModal()" class="py-2.5 px-4 rounded-xl border border-gray-300 hover:bg-gray-100 text-gray-700 font-semibold text-xs text-center transition">
                    Lihat Sebagai Tamu
                </a>
            </div>
        </div>
    {{-- TOAST NOTIFIKASI INTERAKTIF DI LAYAR --}}
    <div id="reminder-toast" class="fixed top-5 right-5 z-50 max-w-sm w-full rounded-2xl bg-white/95 backdrop-blur-md border-2 border-emerald-500 shadow-2xl p-4 transition-all duration-300 transform translate-y-[-150%] opacity-0 pointer-events-none flex items-start gap-3.5">
        <div class="w-10 h-10 rounded-xl bg-emerald-700 text-white flex items-center justify-center text-xl shrink-0 shadow-sm animate-bounce">
            🔔
        </div>
        <div class="flex-1 min-w-0">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-800">Pengingat Muroja’ah</span>
                <button type="button" onclick="hideReminderToast()" class="text-gray-400 hover:text-gray-600 text-xs font-bold p-1 cursor-pointer">
                    ✕
                </button>
            </div>
            <p class="text-xs font-extrabold text-gray-900 mt-0.5" id="toast-title">
                Waktunya Muroja’ah Al-Qur'an! 📖
            </p>
            <p class="text-[11px] text-gray-600 mt-1 leading-snug" id="toast-body">
                Mari istiqamah menjaga hafalan Anda. Waktu muroja’ah telah tiba!
            </p>
            <div class="mt-3 flex items-center gap-2">
                <a href="{{ route('murojaah.index') }}" class="px-3.5 py-1.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs transition shadow-xs">
                    Mulai Muroja'ah →
                </a>
                <button type="button" onclick="hideReminderToast()" class="px-3 py-1.5 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-100 text-xs font-semibold transition cursor-pointer">
                    Nanti Saja
                </button>
            </div>
        </div>
    </div>

    {{-- Registrasi Service Worker agar aplikasi bisa dipasang & dipakai offline (PWA) --}}
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch((err) => {
                    console.log('Gagal mendaftarkan service worker:', err);
                });
            });
        }
    </script>

    @stack('scripts')
</body>
</html>
