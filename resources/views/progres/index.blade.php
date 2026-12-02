@extends('layouts.app')

@section('title', 'Laporan & Progres Hafalan Al-Qur’an Isyarat - E-Mushaf')

@section('content')

@php
    $user = auth()->user();
@endphp

<div class="max-w-6xl mx-auto space-y-8 pb-16">

    {{-- HEADER HALAMAN PROGRES --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold mb-2">
                <svg class="w-4 h-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="20" x2="18" y2="10"></line>
                    <line x1="12" y1="20" x2="12" y2="4"></line>
                    <line x1="6" y1="20" x2="6" y2="14"></line>
                </svg>
                <span>Pemantauan & Statistik Capaian Hafalan</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">
                Laporan & Progres Hafalan
            </h1>
            <p class="text-xs sm:text-sm text-gray-600 mt-1 max-w-2xl leading-relaxed">
                Pantau perkembangan capaian hafalan Al-Qur’an Juz 30 Anda, statistik ketuntasan per surah, dan kelancaran ayat secara menyeluruh.
            </p>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('murojaah.index') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs sm:text-sm shadow-xs transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <span>Mulai Sesi Muraja’ah</span>
                <span>→</span>
            </a>
        </div>
    </div>

    @guest
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-950 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-xs">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-emerald-200 text-emerald-800 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>
                </div>
                <div>
                    <strong class="font-bold text-emerald-900">Mode Tamu:</strong>
                    <span class="text-emerald-800">Progres hafalan dan riwayat Anda tersimpan sementara di peramban ini. Masuk dengan akun agar progres tidak hilang dan dapat disinkronkan ke seluruh perangkat.</span>
                </div>
            </div>
            <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs text-center transition shrink-0 shadow-xs">
                Masuk ke Akun
            </a>
        </div>
    @endguest

    {{-- 4 KARTU STATISTIK METRIK PROGRES (DENGAN ICON SVG VEKTOR RESIK) --}}
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        {{-- Card 1: Total Ayat Hafal --}}
        <div class="rounded-3xl border border-gray-200/90 bg-white p-5 sm:p-6 shadow-xs flex flex-col justify-between hover:border-emerald-300 transition">
            <div>
                <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-700 border border-emerald-100 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"></path>
                        <path d="M6 6h10"></path>
                        <path d="M6 10h10"></path>
                    </svg>
                </div>
                <p class="text-xs font-bold uppercase tracking-wider text-gray-500">
                    Ayat Dihafal
                </p>
            </div>
            <div class="mt-3">
                <div class="flex items-baseline gap-1.5">
                    <span class="text-2xl sm:text-3xl font-black text-gray-900">{{ $totalHafal }}</span>
                    <span class="text-xs text-gray-400 font-semibold">/ {{ $totalAyat }}</span>
                </div>
                <p class="text-[11px] text-emerald-700 font-bold mt-1">
                    {{ $persentaseTotal }}% dari total Juz 30
                </p>
            </div>
        </div>

        {{-- Card 2: Surah Selesai --}}
        <div class="rounded-3xl border border-gray-200/90 bg-white p-5 sm:p-6 shadow-xs flex flex-col justify-between hover:border-teal-300 transition">
            <div>
                <div class="w-11 h-11 rounded-2xl bg-teal-50 text-teal-700 border border-teal-100 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <p class="text-xs font-bold uppercase tracking-wider text-gray-500">
                    Surah Tuntas
                </p>
            </div>
            <div class="mt-3">
                <div class="flex items-baseline gap-1.5">
                    <span class="text-2xl sm:text-3xl font-black text-teal-800">{{ $totalSelesai }}</span>
                    <span class="text-xs text-gray-400 font-semibold">/ 37 Surah</span>
                </div>
                <p class="text-[11px] text-teal-700 font-bold mt-1">
                    100% hafal sempurna
                </p>
            </div>
        </div>

        {{-- Card 3: Sedang Dipelajari --}}
        <div class="rounded-3xl border border-gray-200/90 bg-white p-5 sm:p-6 shadow-xs flex flex-col justify-between hover:border-amber-300 transition">
            <div>
                <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-700 border border-amber-100 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                </div>
                <p class="text-xs font-bold uppercase tracking-wider text-gray-500">
                    Sedang Berjalan
                </p>
            </div>
            <div class="mt-3">
                <div class="flex items-baseline gap-1.5">
                    <span class="text-2xl sm:text-3xl font-black text-amber-700">{{ $totalSedang }}</span>
                    <span class="text-xs text-gray-400 font-semibold">Surah</span>
                </div>
                <p class="text-[11px] text-amber-700 font-bold mt-1">
                    Sebagian ayat dihafal
                </p>
            </div>
        </div>

        {{-- Card 4: Belum Dimulai --}}
        <div class="rounded-3xl border border-gray-200/90 bg-white p-5 sm:p-6 shadow-xs flex flex-col justify-between hover:border-gray-300 transition">
            <div>
                <div class="w-11 h-11 rounded-2xl bg-gray-100 text-gray-600 border border-gray-200 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                    </svg>
                </div>
                <p class="text-xs font-bold uppercase tracking-wider text-gray-500">
                    Belum Dimulai
                </p>
            </div>
            <div class="mt-3">
                <div class="flex items-baseline gap-1.5">
                    <span class="text-2xl sm:text-3xl font-black text-gray-700">{{ $totalBelum }}</span>
                    <span class="text-xs text-gray-400 font-semibold">Surah</span>
                </div>
                <p class="text-[11px] text-gray-500 font-bold mt-1">
                    Target berikutnya
                </p>
            </div>
        </div>
    </section>

    {{-- BANNER PROGRESS UTAMA DENGAN TAMPILAN RESIK, SEIMBANG & TIDAK BERANTAKAN --}}
    <section class="rounded-3xl bg-gradient-to-br from-[#064e3b] via-[#043e2e] to-[#022c22] text-white p-6 sm:p-8 shadow-xl border border-emerald-700/40 relative overflow-hidden">
        {{-- Cahaya Ambient Lembut --}}
        <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-emerald-400/10 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-80 h-80 rounded-full bg-teal-400/10 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 space-y-6">
            {{-- Baris Atas: Badge Level & Tombol Tindakan --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-white/10">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-200 text-xs font-bold tracking-wide">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Tingkat Capaian: {{ $levelHafalan }}
                    </span>
                    @if ($riwayatTerakhir && $riwayatTerakhir->surah)
                        <span class="text-xs text-emerald-200/80 font-medium bg-white/5 px-3 py-1 rounded-full border border-white/10">
                            Aktivitas Terakhir: Surah {{ $riwayatTerakhir->surah->nama_latin }}
                        </span>
                    @endif
                </div>

                {{-- Action Buttons --}}
                <div class="flex items-center gap-2.5 shrink-0">
                    <a href="{{ route('murojaah.index') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white hover:bg-emerald-50 text-emerald-950 font-extrabold text-xs sm:text-sm shadow-md transition transform hover:-translate-y-0.5">
                        <svg class="w-4 h-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <span>Mulai Sesi Muraja’ah</span>
                        <span>→</span>
                    </a>

                    <a href="{{ route('history') }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/15 border border-white/20 text-white font-semibold text-xs transition">
                        <svg class="w-4 h-4 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                        <span>Riwayat Bacaan</span>
                    </a>
                </div>
            </div>

            {{-- Baris Tengah: Judul & Angka Persentase Besar --}}
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                <div class="md:col-span-8">
                    <h2 class="text-2xl sm:text-3xl font-black text-white tracking-tight leading-snug">
                        Progres Keseluruhan Hafalan Juz 30
                    </h2>
                    <p class="text-xs sm:text-sm text-emerald-100/90 mt-1.5 max-w-2xl leading-relaxed">
                        Setiap ayat yang Anda tandai hafal saat sesi latihan Muraja’ah akan otomatis dihitung dan dicatat dalam laporan capaian ini.
                    </p>
                </div>

                <div class="md:col-span-4 flex items-center justify-start md:justify-end gap-3">
                    <div class="text-left md:text-right">
                        <div class="flex items-baseline md:justify-end gap-2">
                            <span class="text-4xl sm:text-5xl font-black text-white tracking-tight leading-none">{{ $persentaseTotal }}%</span>
                        </div>
                        <p class="text-xs text-emerald-200 font-semibold mt-1">
                            {{ $totalHafal }} dari {{ $totalAyat }} Ayat Selesai
                        </p>
                    </div>
                </div>
            </div>

            {{-- Baris Bawah: Bilah Progres Lebar Penuh dengan Milestone Markers --}}
            <div class="pt-2">
                {{-- Track Progress Bar --}}
                <div class="h-4 w-full rounded-full bg-black/40 overflow-hidden p-0.5 border border-white/20 shadow-inner">
                    <div class="h-full rounded-full bg-gradient-to-r from-emerald-400 via-teal-300 to-emerald-200 transition-all duration-700 shadow-sm"
                         style="width: {{ max(2, $persentaseTotal) }}%"></div>
                </div>

                {{-- Milestone Markers --}}
                <div class="mt-2.5 flex items-center justify-between text-[11px] text-emerald-200/80 font-medium">
                    <span>0 Ayat (Mulai)</span>
                    <span class="hidden sm:inline">141 Ayat (25%)</span>
                    <span>282 Ayat (50% Separuh)</span>
                    <span class="hidden sm:inline">423 Ayat (75%)</span>
                    <span class="font-bold text-white">564 Ayat (100% Khatam)</span>
                </div>
            </div>
        </div>
    </section>

    {{-- BAGIAN RINCIAN STATUS PER SURAH DENGAN TOOLBAR FILTER & SEARCH TERPADU --}}
    <section class="space-y-4">
        {{-- Header Judul Mandiri (Lebar Penuh, Bebas Terpotong) --}}
        <div>
            <h2 class="text-xl font-black text-gray-900 tracking-tight">
                Rincian Status Hafalan Per Surah
            </h2>
            <p class="text-xs text-gray-500 mt-0.5">
                Gunakan filter atau pencarian cepat untuk memilah surah Juz 30.
            </p>
        </div>

        {{-- Baris Toolbar Ringkas: Filter Pills di Kiri & Search Box Kompak di Kanan (Sesuai Referensi Daftar Surah) --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            {{-- Tabs Filter Status Mendatar --}}
            <div class="flex items-center gap-1.5 overflow-x-auto pb-1" style="scrollbar-width: thin;">
                <button
                    type="button"
                    onclick="setStatusFilter('semua', this)"
                    class="tab-filter-btn whitespace-nowrap inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer bg-gray-900 text-white shadow-xs"
                    data-status="semua"
                >
                    Semua Surah (37)
                </button>

                <button
                    type="button"
                    onclick="setStatusFilter('selesai', this)"
                    class="tab-filter-btn whitespace-nowrap inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer bg-white text-gray-700 hover:text-emerald-800 hover:bg-emerald-50 border border-gray-200 shadow-2xs"
                    data-status="selesai"
                >
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    ✓ Selesai ({{ $totalSelesai }})
                </button>

                <button
                    type="button"
                    onclick="setStatusFilter('sedang', this)"
                    class="tab-filter-btn whitespace-nowrap inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer bg-white text-gray-700 hover:text-amber-800 hover:bg-amber-50 border border-gray-200 shadow-2xs"
                    data-status="sedang"
                >
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    ⏳ Sedang Berjalan ({{ $totalSedang }})
                </button>

                <button
                    type="button"
                    onclick="setStatusFilter('belum', this)"
                    class="tab-filter-btn whitespace-nowrap inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer bg-white text-gray-700 hover:text-gray-900 hover:bg-gray-100 border border-gray-200 shadow-2xs"
                    data-status="belum"
                >
                    <span class="w-2 h-2 rounded-full bg-gray-300"></span>
                    ⚪ Belum Dimulai ({{ $totalBelum }})
                </button>
            </div>

            {{-- Kolom Pencarian Simple, Efisien & Ringkas (Persis Referensi Navbar Daftar Surah) --}}
            <!-- Search box removed per user request -->
        </div>

        {{-- GRID KARTU PROGRES SETIAP SURAH --}}
        <div id="surah-grid-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($surahsWithStats as $surah)
                @php
                    $isSelesai = $surah->status === 'selesai';
                    $isSedang = $surah->status === 'sedang';
                @endphp

                <div class="surah-progress-card group flex flex-col justify-between rounded-3xl border border-gray-200 bg-white p-5 shadow-xs transition duration-200 hover:-translate-y-0.5 hover:shadow-md
                    {{ $isSelesai ? 'hover:border-emerald-300' : ($isSedang ? 'hover:border-amber-300' : 'hover:border-gray-300') }}"
                    data-status="{{ $surah->status }}"
                    data-nama="{{ strtolower($surah->nama_latin) }}"
                    data-arti="{{ strtolower($surah->arti) }}"
                    data-nomor="{{ $surah->nomor }}">

                    <div>
                        {{-- Baris Atas: Nomor, Nama & Badge Status --}}
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl text-xs font-black
                                    {{ $isSelesai
                                        ? 'bg-emerald-600 text-white'
                                        : ($isSedang ? 'bg-amber-100 text-amber-800' : 'bg-gray-100 text-gray-600') }}">
                                    {{ $surah->nomor }}
                                </div>
                                <div>
                                    <h3 class="font-bold text-sm sm:text-base text-gray-900 group-hover:text-emerald-700 transition">
                                        {{ $surah->nama_latin }}
                                    </h3>
                                    <p class="text-xs text-gray-400">
                                        {{ $surah->arti }} · {{ $surah->jumlah_ayat }} Ayat
                                    </p>
                                </div>
                            </div>

                            <p dir="rtl" class="font-serif text-lg text-gray-700 shrink-0">
                                {{ $surah->nama_arab }}
                            </p>
                        </div>

                        {{-- Status Badge & Persentase --}}
                        <div class="mt-4 flex items-center justify-between text-xs">
                            @if ($isSelesai)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 font-bold border border-emerald-200 text-[11px]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Tuntas 100%
                                </span>
                            @elseif ($isSedang)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 text-amber-800 font-bold border border-amber-200 text-[11px]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    Sedang Dihafal
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-gray-50 text-gray-600 font-bold border border-gray-200 text-[11px]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                    Belum Dimulai
                                </span>
                            @endif

                            <span class="font-extrabold {{ $isSelesai ? 'text-emerald-700' : ($isSedang ? 'text-amber-700' : 'text-gray-500') }}">
                                {{ $surah->total_hafal }} / {{ $surah->jumlah_ayat }} Ayat ({{ $surah->persentase }}%)
                            </span>
                        </div>

                        {{-- Progress Bar Surah --}}
                        <div class="mt-2.5 h-2 w-full rounded-full bg-gray-100 overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-500
                                {{ $isSelesai ? 'bg-emerald-600' : ($isSedang ? 'bg-amber-500' : 'bg-gray-300') }}"
                                 style="width: {{ $surah->persentase }}%"></div>
                        </div>
                    </div>

                    {{-- Tombol Tindakan Cepat ke Muraja'ah --}}
                    <div class="mt-4 pt-3 border-t border-gray-100 flex items-center gap-2">
                        @if ($isSelesai)
                            <a href="{{ route('murojaah.practice', $surah) }}"
                               class="flex-1 py-2 px-3 rounded-xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-900 font-bold text-xs text-center transition flex items-center justify-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                <span>Ulangi Muraja’ah</span>
                            </a>
                        @elseif ($isSedang)
                            <a href="{{ route('murojaah.practice', $surah) }}"
                               class="flex-1 py-2 px-3 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs text-center transition flex items-center justify-center gap-1.5 shadow-2xs">
                                <span>Lanjutkan Hafalan</span>
                                <span>→</span>
                            </a>
                        @else
                            <a href="{{ route('murojaah.practice', $surah) }}"
                               class="flex-1 py-2 px-3 rounded-xl bg-gray-900 hover:bg-emerald-700 text-white font-bold text-xs text-center transition flex items-center justify-center gap-1.5 shadow-2xs">
                                <span>Mulai Menghafal</span>
                                <span>→</span>
                            </a>
                        @endif

                        <a href="{{ route('surah.show', $surah) }}"
                           title="Baca Mushaf & Isyarat (Type 1)"
                           class="py-2 px-3 rounded-xl bg-gray-50 hover:bg-gray-100 border border-gray-200 text-gray-700 font-semibold text-xs transition">
                            Baca
                        </a>
                    </div>

                </div>
            @endforeach
        </div>

        {{-- Pesan Jika Pencarian / Filter Kosong --}}
        <div id="empty-state-message" class="hidden rounded-3xl border border-dashed border-gray-300 bg-white p-8 sm:p-12 text-center">
            <div class="w-12 h-12 rounded-2xl bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </div>
            <h3 class="text-base font-bold text-gray-800">Tidak ada surah yang cocok</h3>
            <p class="text-xs text-gray-500 mt-1">Coba sesuaikan kata kunci pencarian atau ubah filter status di atas.</p>
        </div>
    </section>

</div>

{{-- SCRIPT FILTER INTERAKTIF STATUS DAN PENCARIAN --}}
<script>
    let currentStatusFilter = 'semua';

    function setStatusFilter(status, btnEl) {
        currentStatusFilter = status;

        // Update style tombol tab
        document.querySelectorAll('.tab-filter-btn').forEach(btn => {
            btn.classList.remove('bg-gray-900', 'text-white', 'shadow-xs');
            btn.classList.add('bg-white', 'text-gray-700', 'border', 'border-gray-200', 'shadow-2xs');
        });

        if (btnEl) {
            btnEl.classList.remove('bg-white', 'text-gray-700', 'border', 'border-gray-200', 'shadow-2xs');
            btnEl.classList.add('bg-gray-900', 'text-white', 'shadow-xs');
        }

        filterSurahList();
    }

    function filterSurahList() {
        const inputEl = document.getElementById('search-surah-input');
        const clearBtn = document.getElementById('search-surah-clear');
        const query = inputEl ? inputEl.value.trim().toLowerCase() : '';

        if (clearBtn) {
            clearBtn.classList.toggle('hidden', query.length === 0);
        }

        const cards = document.querySelectorAll('.surah-progress-card');
        let visibleCount = 0;

        cards.forEach(card => {
            const cardStatus = card.getAttribute('data-status');
            const nama = card.getAttribute('data-nama') || '';
            const arti = card.getAttribute('data-arti') || '';
            const nomor = card.getAttribute('data-nomor') || '';

            const matchesStatus = (currentStatusFilter === 'semua') || (cardStatus === currentStatusFilter);
            const matchesQuery = query === '' || nama.includes(query) || arti.includes(query) || nomor === query;

            if (matchesStatus && matchesQuery) {
                card.style.display = 'flex';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        const emptyEl = document.getElementById('empty-state-message');
        if (emptyEl) {
            emptyEl.classList.toggle('hidden', visibleCount > 0);
        }
    }

    function clearSearchInput(inputId, callback) {
        const el = document.getElementById(inputId);
        if (el) {
            el.value = '';
            el.focus();
            if (callback) callback();
        }
    }
</script>

@endsection
