@extends('layouts.app')

@section('title', 'Beranda - E-Mushaf Isyarat Hijaiyah')

@section('content')

@php
    $user = auth()->user();

    // Data Surah & Ayat untuk Hero Banner
    $surahAktif = null;
    $nomorAyatAktif = 1;
    $totalAyatAktif = 7;
    $persenProgress = 0;
    $tanggalRiwayatFormatted = 'Hari ini';
    $sudahPernahMurojaah = (bool) ($user && $riwayatTerakhir && $riwayatTerakhir->surah);

    if ($sudahPernahMurojaah) {
        $surahAktif = $riwayatTerakhir->surah;
        $nomorAyatAktif = $riwayatTerakhir->last_ayat_number ?: 1;
        $totalAyatAktif = $surahAktif->jumlah_ayat ?: 1;
        $persenProgress = min(100, round(($nomorAyatAktif / $totalAyatAktif) * 100));

        if ($riwayatTerakhir->last_read_at) {
            $hariList = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            $hari = $hariList[$riwayatTerakhir->last_read_at->dayOfWeek] ?? 'Hari ini';
            $tanggalRiwayatFormatted = $hari . ', ' . $riwayatTerakhir->last_read_at->format('d M Y');
        }
    } elseif ($surahDefault) {
        $surahAktif = $surahDefault;
        $totalAyatAktif = $surahAktif->jumlah_ayat ?: 7;
        $nomorAyatAktif = 1;
        $persenProgress = 0;
    }
@endphp

<div class="space-y-8 pb-16">

    {{-- ========================================================================= --}}
    {{-- 1. HERO BANNER: ELEGAN, BERSIH, LEGA & TANPA OVERLAP                      --}}
    {{-- ========================================================================= --}}
    @if ($user)
        <section class="rounded-3xl bg-gradient-to-br from-emerald-50/80 via-white to-teal-50/40 border border-emerald-200/80 p-6 sm:p-8 shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            {{-- Kolom Kiri: Detail Informasi Hafalan --}}
            <div class="flex-1 w-full text-left">
                <p class="text-xs sm:text-sm font-bold text-emerald-800 mb-2">
                    Assalamualaikum, {{ $user->name }} 👋
                </p>

                <div class="flex items-center gap-2 mb-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold shadow-2xs">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        {{ $sudahPernahMurojaah ? 'Lanjutkan Muroja’ah Terakhir' : 'Mulai Muroja’ah Pertama Anda' }}
                    </span>
                    @if ($sudahPernahMurojaah)
                        <span class="text-xs text-gray-400 font-medium hidden sm:inline">
                            {{ $tanggalRiwayatFormatted }}
                        </span>
                    @endif
                </div>

                <p class="text-xs sm:text-sm text-gray-600 mt-1">
                    {{ $sudahPernahMurojaah ? 'Sempurnakan hafalan Anda dari titik terakhir:' : 'Yuk mulai dari surah pertama Juz 30:' }}
                </p>

                <div class="flex flex-wrap items-baseline gap-3 mt-2">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                        {{ $surahAktif ? $surahAktif->nama_latin : 'AL-FATIHAH' }}
                    </h2>
                    @if ($surahAktif && $surahAktif->nama_arab)
                        <span class="font-serif text-2xl sm:text-3xl text-emerald-700 font-bold" dir="rtl">
                            {{ $surahAktif->nama_arab }}
                        </span>
                    @endif
                </div>

                <p class="text-xs sm:text-sm text-gray-700 mt-1 font-medium">
                    Ayat {{ $nomorAyatAktif }} dari {{ $totalAyatAktif }}
                </p>

                {{-- Bilah Kemajuan (Progress Bar) --}}
                <div class="mt-4 max-w-md">
                    <div class="flex items-center justify-between text-xs font-bold text-gray-700 mb-1.5">
                        <span>Progres Surah Ini</span>
                        <a href="{{ route('progres.index') }}" class="text-emerald-700 font-extrabold hover:underline">
                            {{ $persenProgress }}% · Buka Laporan Progres →
                        </a>
                    </div>
                    <div class="h-2 w-full rounded-full bg-gray-200 overflow-hidden">
                        <div class="h-full bg-emerald-700 rounded-full transition-all duration-500"
                             style="width: {{ $persenProgress }}%">
                        </div>
                    </div>
                </div>

                {{-- Tombol Aksi --}}
                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <a href="{{ route('murojaah.practice', $surahAktif ?: 1) }}#ayat-{{ $nomorAyatAktif }}"
                       class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs sm:text-sm transition shadow-xs group cursor-pointer">
                        <span>{{ $sudahPernahMurojaah ? 'Lanjutkan Muroja’ah' : 'Mulai Muroja’ah' }}</span>
                        <span class="group-hover:translate-x-1 transition-transform">→</span>
                    </a>

                    <a href="{{ route('surah.show', $surahAktif ?: 1) }}#ayat-{{ $nomorAyatAktif }}"
                       class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 font-bold text-xs sm:text-sm transition shadow-2xs">
                        <span>Baca Mushaf</span>
                    </a>
                </div>
            </div>

            {{-- Kolom Kanan: Ilustrasi Mushaf Elegan Sesuai Desain Awal --}}
            <div class="hidden lg:flex shrink-0 items-center justify-center p-2">
                <div class="w-40 h-40 rounded-3xl bg-gradient-to-br from-emerald-800 via-emerald-700 to-teal-800 flex flex-col items-center justify-center text-white shadow-xl shadow-emerald-900/15 text-center p-4 border border-emerald-600/30">
                    <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-xs border border-white/25 flex items-center justify-center text-2xl mb-2.5 shadow-inner">
                        📖
                    </div>
                    <span class="text-xs font-black tracking-wider text-white">E-MUSHAF ISYARAT</span>
                    <span class="text-[11px] text-emerald-200 font-semibold mt-0.5">Juz 30 Visual</span>
                </div>
            </div>
        </section>
    @else
        <section class="rounded-3xl bg-gradient-to-br from-emerald-50/80 via-white to-teal-50/40 border border-emerald-200/80 p-6 sm:p-8 shadow-xs flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex-1 w-full text-left">
                <p class="text-xs sm:text-sm font-bold text-emerald-800 mb-2">
                    Assalamualaikum, Sahabat Hijaiyah 👋
                </p>

                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold mb-3 shadow-2xs">
                    ✨ Mode Tamu · Mulai Muroja'ah
                </span>

                <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight leading-tight">
                    Mulai Muroja’ah Hafalan
                </h2>

                <p class="text-xs sm:text-sm text-gray-600 mt-2 max-w-lg leading-relaxed">
                    Pilih surah dan mulai muroja’ah dengan bantuan isyarat visual hijaiyah untuk penguatan hafalan Anda.
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <button type="button"
                            onclick="openGuestMurojaahModal('{{ route('murojaah.index') }}')"
                            class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs sm:text-sm transition shadow-xs cursor-pointer group">
                        <span>Mulai Muraja'ah</span>
                        <span class="group-hover:translate-x-1 transition-transform">→</span>
                    </button>

                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-white hover:bg-gray-50 border border-emerald-200 text-emerald-800 font-bold text-xs sm:text-sm transition">
                        <span>Masuk Akun</span>
                    </a>
                </div>
            </div>

            <div class="hidden lg:flex shrink-0 items-center justify-center p-2">
                <div class="w-40 h-40 rounded-3xl bg-gradient-to-br from-emerald-800 via-emerald-700 to-teal-800 flex flex-col items-center justify-center text-white shadow-xl shadow-emerald-900/15 text-center p-4 border border-emerald-600/30">
                    <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-xs border border-white/25 flex items-center justify-center text-2xl mb-2.5 shadow-inner">
                        🤲
                    </div>
                    <span class="text-xs font-black tracking-wider text-white">E-MUSHAF ISYARAT</span>
                    <span class="text-[11px] text-emerald-200 font-semibold mt-0.5">Metode Isyarat Visual</span>
                </div>
            </div>
        </section>
    @endif

    {{-- ========================================================================= --}}
    {{-- 2. MENU UTAMA: 4 KARTU BERSIH, MINIMALIS & TERFOKUS PADA FITUR UTAMA       --}}
    {{-- ========================================================================= --}}
    <section>
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-xl font-extrabold text-gray-900 tracking-tight">
                Menu Utama
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">

            {{-- KARTU 1: DAFTAR SURAH --}}
            <a href="{{ route('surah.index') }}"
               class="group flex flex-col justify-between rounded-3xl bg-white border border-gray-200/90 p-5 sm:p-6 shadow-xs hover:border-emerald-400 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 text-left">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-2xl group-hover:scale-105 transition-transform">
                            📖
                        </div>
                        <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800">
                            Type 1 · Baca
                        </span>
                    </div>

                    <h3 class="text-base font-extrabold text-gray-900 group-hover:text-emerald-700 transition">
                        Daftar Surah
                    </h3>

                    <p class="text-xs text-gray-500 mt-2 leading-relaxed">
                        Pilih surah untuk mulai mengaji lengkap dengan terjemahan dan isyarat visual hijaiyah.
                    </p>
                </div>

                <div class="mt-5 pt-3 border-t border-gray-100 flex items-center justify-between text-xs font-bold text-emerald-700">
                    <span>Buka Al-Qur'an</span>
                    <span class="group-hover:translate-x-1 transition-transform">→</span>
                </div>
            </a>

            {{-- KARTU 2: MURAJA'AH (SESI LATIHAN) --}}
            @if ($user)
                <a href="{{ route('murojaah.index') }}"
                   class="group flex flex-col justify-between rounded-3xl bg-white border border-gray-200/90 p-5 sm:p-6 shadow-xs hover:border-teal-400 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 text-left">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-11 h-11 rounded-2xl bg-teal-50 text-teal-700 flex items-center justify-center text-2xl group-hover:scale-105 transition-transform">
                                🧠
                            </div>
                            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-teal-100 text-teal-800">
                                Type 2 · Latihan
                            </span>
                        </div>

                        <h3 class="text-base font-extrabold text-gray-900 group-hover:text-teal-700 transition">
                            Muraja’ah
                        </h3>

                        <p class="text-xs text-gray-500 mt-2 leading-relaxed">
                            Mulai sesi latihan dan uji hafalan mandiri tanpa teks Arab dengan bantuan isyarat visual.
                        </p>
                    </div>

                    <div class="mt-5 pt-3 border-t border-gray-100 flex items-center justify-between text-xs font-bold text-teal-700">
                        <span>Mulai Sesi Latihan</span>
                        <span class="group-hover:translate-x-1 transition-transform">→</span>
                    </div>
                </a>
            @else
                <button type="button"
                        onclick="openGuestMurojaahModal('{{ route('murojaah.index') }}')"
                        class="group flex flex-col justify-between rounded-3xl bg-white border border-gray-200/90 p-5 sm:p-6 shadow-xs hover:border-teal-400 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 text-left cursor-pointer w-full">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-11 h-11 rounded-2xl bg-teal-50 text-teal-700 flex items-center justify-center text-2xl group-hover:scale-105 transition-transform">
                                🧠
                            </div>
                            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-teal-100 text-teal-800">
                                Type 2 · Latihan
                            </span>
                        </div>

                        <h3 class="text-base font-extrabold text-gray-900 group-hover:text-teal-700 transition">
                            Muraja’ah
                        </h3>

                        <p class="text-xs text-gray-500 mt-2 leading-relaxed">
                            Mulai sesi latihan dan uji hafalan mandiri tanpa teks Arab dengan bantuan isyarat visual.
                        </p>
                    </div>

                    <div class="mt-5 pt-3 border-t border-gray-100 flex items-center justify-between text-xs font-bold text-teal-700">
                        <span>Mulai Sesi Latihan</span>
                        <span class="group-hover:translate-x-1 transition-transform">→</span>
                    </div>
                </button>
            @endif

            {{-- KARTU 3: PROGRES (PEMANTAUAN & STATISTIK) --}}
            @if ($user)
                <a href="{{ route('progres.index') }}"
                   class="group flex flex-col justify-between rounded-3xl bg-white border border-gray-200/90 p-5 sm:p-6 shadow-xs hover:border-emerald-400 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 text-left">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-800 flex items-center justify-center text-2xl group-hover:scale-105 transition-transform">
                                📊
                            </div>
                            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800">
                                Statistik
                            </span>
                        </div>

                        <h3 class="text-base font-extrabold text-gray-900 group-hover:text-emerald-700 transition">
                            Progres
                        </h3>

                        <p class="text-xs text-gray-500 mt-2 leading-relaxed">
                            Pantau statistik keseluruhan, grafik pencapaian surah tuntas, dan kelancaran hafalan Anda.
                        </p>
                    </div>

                    <div class="mt-5 pt-3 border-t border-gray-100 flex items-center justify-between text-xs font-bold text-emerald-700">
                        <span>Lihat Capaian</span>
                        <span class="group-hover:translate-x-1 transition-transform">→</span>
                    </div>
                </a>
            @else
                <button type="button"
                        onclick="openGuestProgresModal()"
                        class="group flex flex-col justify-between rounded-3xl bg-white border border-gray-200/90 p-5 sm:p-6 shadow-xs hover:border-emerald-400 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 text-left cursor-pointer w-full">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-800 flex items-center justify-center text-2xl group-hover:scale-105 transition-transform">
                                📊
                            </div>
                            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800">
                                Statistik
                            </span>
                        </div>

                        <h3 class="text-base font-extrabold text-gray-900 group-hover:text-emerald-700 transition">
                            Progres
                        </h3>

                        <p class="text-xs text-gray-500 mt-2 leading-relaxed">
                            Pantau statistik keseluruhan, grafik pencapaian surah tuntas, dan kelancaran hafalan Anda.
                        </p>
                    </div>

                    <div class="mt-5 pt-3 border-t border-gray-100 flex items-center justify-between text-xs font-bold text-emerald-700">
                        <span>Lihat Capaian</span>
                        <span class="group-hover:translate-x-1 transition-transform">→</span>
                    </div>
                </button>
            @endif

            {{-- KARTU 4: PANDUAN --}}
            <a href="#panduan"
               class="group flex flex-col justify-between rounded-3xl bg-white border border-gray-200/90 p-5 sm:p-6 shadow-xs hover:border-amber-400 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 text-left">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center text-2xl group-hover:scale-105 transition-transform">
                            💡
                        </div>
                        <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800">
                            Petunjuk
                        </span>
                    </div>

                    <h3 class="text-base font-extrabold text-gray-900 group-hover:text-amber-700 transition">
                        Panduan
                    </h3>

                    <p class="text-xs text-gray-500 mt-2 leading-relaxed">
                        Cara menggunakan E-Mushaf untuk pengalaman belajar yang optimal dan tips menghafal mandiri.
                    </p>
                </div>

                <div class="mt-5 pt-3 border-t border-gray-100 flex items-center justify-between text-xs font-bold text-amber-700">
                    <span>Lihat Petunjuk</span>
                    <span class="group-hover:translate-x-1 transition-transform">→</span>
                </div>
            </a>

        </div>
    </section>

    {{-- ========================================================================= --}}
    {{-- 3. RIWAYAT TERAKHIR: SECTION LEBAR DI BAWAH DENGAN DAFTAR AKTIVITAS RAPI   --}}
    {{-- ========================================================================= --}}
    @if ($user)
        <section class="rounded-3xl bg-white border border-gray-200/90 p-6 sm:p-7 shadow-xs text-left">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-gray-100 mb-4">
                <div>
                    <h2 class="text-base sm:text-lg font-extrabold text-gray-900">
                        Riwayat Terakhir
                    </h2>
                    <p class="text-xs text-gray-500 mt-0.5">
                        {{ $tanggalRiwayatFormatted }}
                    </p>
                </div>

                <a href="{{ route('history') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 flex items-center gap-1">
                    <span>Lihat Semua Riwayat</span>
                    <span>→</span>
                </a>
            </div>

            @if ($riwayatList && $riwayatList->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3.5">
                    @foreach ($riwayatList->take(3) as $item)
                        @if ($item->surah)
                            <div class="p-3.5 rounded-2xl border border-gray-100 bg-gray-50/70 hover:bg-white hover:border-emerald-300 hover:shadow-xs transition flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-xl bg-emerald-100/70 text-emerald-800 font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ $item->surah->nomor }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-xs sm:text-sm text-gray-900 truncate">
                                            {{ $item->surah->nama_latin }}
                                        </p>
                                        <p class="text-[11px] text-gray-500">
                                            Ayat {{ $item->last_ayat_number ?: 1 }} · {{ $item->last_read_at ? $item->last_read_at->diffForHumans() : 'Baru saja' }}
                                        </p>
                                    </div>
                                </div>

                                <a href="{{ route('surah.show', $item->surah) }}#ayat-{{ $item->last_ayat_number ?: 1 }}"
                                   class="px-3 py-1.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs shrink-0 shadow-2xs transition">
                                    Lanjut
                                </a>
                            </div>
                        @endif
                    @endforeach
                </div>
            @else
                <div class="py-4 text-xs text-gray-500 italic">
                    Belum ada riwayat terbaru. Pilih surah dari menu utama untuk mulai membaca atau muroja'ah.
                </div>
            @endif
        </section>
    @endif

    {{-- SECTION PANDUAN DETAIL --}}
    <section id="panduan" class="rounded-3xl bg-white border border-gray-200/90 p-6 sm:p-7 shadow-xs text-left">
        <h3 class="font-extrabold text-base text-gray-900 mb-2">
            Panduan E-Mushaf Isyarat Hijaiyah
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-3 text-xs text-gray-600">
            <div class="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-100">
                <p class="font-bold text-emerald-900 mb-1">📖 1. Mode Membaca & Isyarat</p>
                <p>Membaca teks mushaf lengkap dengan terjemahan dan isyarat visual per huruf hijaiyah. Titik baca otomatis tersimpan.</p>
            </div>
            <div class="p-4 rounded-2xl bg-teal-50/60 border border-teal-100">
                <p class="font-bold text-teal-900 mb-1">🧠 2. Muroja'ah Hafalan</p>
                <p>Uji ingatan mandiri tanpa melihat teks Arab dengan bantuan isyarat visual, dan tandai ayat yang telah hafal.</p>
            </div>
        </div>
    </section>

</div>

@endsection
