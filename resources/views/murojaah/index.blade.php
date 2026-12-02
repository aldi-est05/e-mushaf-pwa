@extends('layouts.app')

@section('title', 'Pusat Muraja’ah Hafalan Al-Qur’an Isyarat - E-Mushaf')

@section('content')

@php
    $user = auth()->user();
@endphp

<div class="max-w-6xl mx-auto space-y-8 pb-16">

    {{-- HEADER HALAMAN MURAJA'AH --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold mb-2">
                <svg class="w-4 h-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <span>Ruang Latihan & Uji Hafalan Mandiri</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">
                Pusat Muraja’ah Hafalan
            </h1>
            <p class="text-xs sm:text-sm text-gray-600 mt-1 max-w-2xl leading-relaxed">
                Pilih surah di bawah untuk memulai sesi latihan mandiri dan uji daya ingat hafalan Al-Qur’an Juz 30 dengan bantuan isyarat visual huruf hijaiyah.
            </p>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('progres.index') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-emerald-600 bg-emerald-50 hover:bg-emerald-100 text-emerald-900 font-bold text-xs sm:text-sm shadow-xs transition">
                <svg class="w-4 h-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="20" x2="18" y2="10"></line>
                    <line x1="12" y1="20" x2="12" y2="4"></line>
                    <line x1="6" y1="20" x2="6" y2="14"></line>
                </svg>
                <span>Lihat Laporan Progres</span>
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
                    <span class="text-emerald-800">Riwayat dan progres muroja’ah Anda tidak akan disimpan secara permanen. Masuk dengan akun jika ingin riwayat tersimpan permanen.</span>
                </div>
            </div>
            <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs text-center transition shrink-0 shadow-xs">
                Masuk Menggunakan Akun
            </a>
        </div>
    @endguest

    {{-- KARTU LANJUTKAN SESI TERAKHIR (JIKA ADA RIWAYAT) --}}
    @if ($riwayatTerakhir && $riwayatTerakhir->surah)
        <section class="rounded-3xl bg-gradient-to-r from-emerald-800 via-teal-900 to-emerald-900 text-white p-6 sm:p-7 shadow-lg flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5 border border-emerald-700/50">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-white/15 backdrop-blur-xs flex items-center justify-center text-white border border-white/20 shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                </div>
                <div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-400/20 text-emerald-200 text-[11px] font-bold mb-1">
                        Sesi Terakhir Anda
                    </span>
                    <h3 class="text-lg sm:text-xl font-extrabold text-white">
                        Surah {{ $riwayatTerakhir->surah->nama_latin }}
                    </h3>
                    <p class="text-xs text-emerald-100/90 mt-0.5">
                        Ayat {{ $riwayatTerakhir->last_ayat_number ?: 1 }} dari {{ $riwayatTerakhir->surah->jumlah_ayat }} ayat · {{ $riwayatTerakhir->last_read_at ? $riwayatTerakhir->last_read_at->diffForHumans() : 'Baru saja' }}
                    </p>
                </div>
            </div>

            <a href="{{ route('murojaah.practice', $riwayatTerakhir->surah) }}#ayat-{{ $riwayatTerakhir->last_ayat_number ?: 1 }}"
               class="px-6 py-3 rounded-xl bg-white hover:bg-emerald-50 text-emerald-900 font-extrabold text-xs sm:text-sm text-center transition shadow-xs shrink-0 flex items-center gap-2">
                <span>Lanjutkan Muraja’ah</span>
                <span>→</span>
            </a>
        </section>
    @endif

    {{-- BANNER PINTASAN KE FITUR PROGRES --}}
    <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-700 text-white flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-emerald-100" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="20" x2="18" y2="10"></line>
                    <line x1="12" y1="20" x2="12" y2="4"></line>
                    <line x1="6" y1="20" x2="6" y2="14"></line>
                </svg>
            </div>
            <div>
                <h4 class="text-xs sm:text-sm font-bold text-emerald-950">
                    Ingin Memantau Grafik Statistik & Ketuntasan Hafalan?
                </h4>
                <p class="text-xs text-emerald-800/80 mt-0.5">
                    Gunakan fitur <strong>Progres</strong> untuk melihat grafik persentase keseluruhan Juz 30, daftar surah tuntas, dan target capaian Anda.
                </p>
            </div>
        </div>

        <a href="{{ route('progres.index') }}"
           class="px-4 py-2 rounded-xl bg-white hover:bg-emerald-100 border border-emerald-300 text-emerald-900 font-bold text-xs text-center shrink-0 transition shadow-2xs">
            Buka Halaman Progres →
        </a>
    </div>

    {{-- DAFTAR SURAH UNTUK MEMULAI SESI MURAJA'AH --}}
    <section class="space-y-4">
        {{-- Header Section Mandiri (Lebar Penuh, Bebas Terpotong) --}}
        <div>
            <h2 class="text-xl font-black text-gray-900 tracking-tight">
                Pilih Surah untuk Memulai Muraja’ah
            </h2>
            <p class="text-xs text-gray-500 mt-0.5">
                Pilih surah dari Juz 30 di bawah untuk menguji daya ingat dan kelancaran isyarat huruf hijaiyah.
            </p>
        </div>

        {{-- Baris Toolbar Ringkas: Filter Pills di Kiri & Search Box Kompak di Kanan (Sesuai Referensi Daftar Surah) --}}
        
            {{-- Tabs Filter Status Mendatar --}}
            <div class="flex items-center gap-1.5 overflow-x-auto pb-1" style="scrollbar-width: thin;">
                <button
                    type="button"
                    onclick="setMurojaahFilter('semua', this)"
                    class="murojaah-tab-btn whitespace-nowrap inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer bg-gray-900 text-white shadow-xs"
                    data-status="semua"
                >
                    Semua ({{ $surahs->count() }})
                </button>

                <button
                    type="button"
                    onclick="setMurojaahFilter('sedang', this)"
                    class="murojaah-tab-btn whitespace-nowrap inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer bg-white text-gray-700 hover:text-amber-800 hover:bg-amber-50 border border-gray-200 shadow-2xs"
                    data-status="sedang"
                >
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    Sedang Dilatih
                </button>

                <button
                    type="button"
                    onclick="setMurojaahFilter('selesai', this)"
                    class="murojaah-tab-btn whitespace-nowrap inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer bg-white text-gray-700 hover:text-emerald-800 hover:bg-emerald-50 border border-gray-200 shadow-2xs"
                    data-status="selesai"
                >
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    ✓ Tuntas (100%)
                </button>

                <button
                    type="button"
                    onclick="setMurojaahFilter('belum', this)"
                    class="murojaah-tab-btn whitespace-nowrap inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer bg-white text-gray-700 hover:text-gray-900 hover:bg-gray-100 border border-gray-200 shadow-2xs"
                    data-status="belum"
                >
                    <span class="w-2 h-2 rounded-full bg-gray-300"></span>
                    Belum Dimulai
                </button>
            </div>

            {{-- Kolom Pencarian Simple, Efisien & Ringkas (Persis Referensi Navbar Daftar S<!-- Search box removed per user request -->                </button>
            </div>
        </div>

        {{-- Grid Kartu Surah Muraja'ah --}}
        <div id="murojaah-grid-container" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
            @foreach ($surahs as $surah)
                @php
                    $hafal = (int) ($progresPerSurah[$surah->id] ?? 0);
                    $jumlah = (int) $surah->jumlah_ayat;
                    $persentase = $jumlah > 0 ? (int) round(($hafal / $jumlah) * 100) : 0;
                    $isSelesai = $persentase === 100;
                    $isSedang = $hafal > 0 && !$isSelesai;
                    $status = $isSelesai ? 'selesai' : ($isSedang ? 'sedang' : 'belum');
                @endphp

                <div class="murojaah-surah-card group flex flex-col justify-between rounded-3xl border border-gray-200 bg-white p-5 shadow-xs transition duration-200 hover:-translate-y-1 hover:border-emerald-300 hover:shadow-md"
                    data-status="{{ $status }}"
                    data-nama="{{ strtolower($surah->nama_latin) }}"
                    data-arti="{{ strtolower($surah->arti) }}"
                    data-nomor="{{ $surah->nomor }}">

                    <div>
                        <div class="flex items-start gap-3.5">
                            {{-- NOMOR SURAH --}}
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border text-sm font-extrabold transition
                                {{ $isSelesai
                                    ? 'bg-emerald-600 text-white border-emerald-600'
                                    : ($isSedang ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-emerald-50 text-emerald-800 border-emerald-100 group-hover:bg-emerald-700 group-hover:text-white') }}">
                                {{ $surah->nomor }}
                            </div>

                            {{-- INFORMASI SURAH --}}
                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <h3 class="break-words font-extrabold text-sm sm:text-base text-gray-900 group-hover:text-emerald-700 transition">
                                            {{ $surah->nama_latin }}
                                        </h3>
                                        <p class="text-xs text-gray-500 truncate mt-0.5">
                                            {{ $surah->arti }}
                                        </p>
                                    </div>

                                    <p dir="rtl" lang="ar" class="shrink-0 text-xl font-serif text-gray-800">
                                        {{ $surah->nama_arab }}
                                    </p>
                                </div>

                                <div class="mt-2.5 flex items-center justify-between text-[11px] text-gray-400 font-medium">
                                    <span>{{ $surah->jumlah_ayat }} ayat · {{ $surah->tempat_turun }}</span>
                                    <span class="font-bold {{ $isSelesai ? 'text-emerald-700' : ($isSedang ? 'text-amber-700' : 'text-gray-500') }}">
                                        {{ $hafal }}/{{ $jumlah }} hafal ({{ $persentase }}%)
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Progress Bar Surah --}}
                        <div class="mt-3.5 h-1.5 w-full rounded-full bg-gray-100 overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-500 {{ $isSelesai ? 'bg-emerald-600' : ($isSedang ? 'bg-amber-500' : 'bg-gray-300') }}" style="width: {{ $persentase }}%"></div>
                        </div>
                    </div>

                    {{-- PILIHAN TOMBOL AKSI FOKUS MURAJA'AH --}}
                    <div class="mt-4 pt-3 border-t border-gray-100 flex items-center gap-2">
                        <a href="{{ route('murojaah.practice', $surah) }}"
                           class="flex-1 py-2.5 px-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs text-center transition flex items-center justify-center gap-2 shadow-xs group-btn">
                            <svg class="w-3.5 h-3.5 text-emerald-200" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                            <span>Mulai Muraja’ah</span>
                            <span>→</span>
                        </a>

                        <a href="{{ route('surah.show', $surah) }}"
                           title="Baca Teks & Isyarat (Type 1)"
                           class="py-2.5 px-3 rounded-xl bg-gray-50 hover:bg-gray-100 border border-gray-200 text-gray-700 font-semibold text-xs transition flex items-center gap-1.5 shrink-0">
                            <svg class="w-3.5 h-3.5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"></path>
                                <path d="M6 6h10"></path>
                                <path d="M6 10h10"></path>
                            </svg>
                            <span>Baca</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pesan Jika Pencarian Kosong --}}
        <div id="murojaah-empty-state" class="hidden rounded-3xl border border-dashed border-gray-300 bg-white p-8 sm:p-12 text-center">
            <div class="w-12 h-12 rounded-2xl bg-gray-100 text-gray-400 mx-auto flex items-center justify-center mb-3">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </div>
            <h3 class="text-base font-bold text-gray-800">Tidak ada surah yang cocok</h3>
            <p class="text-xs text-gray-500 mt-1">Coba sesuaikan kata kunci pencarian atau ubah filter status.</p>
            <button type="button" onclick="resetMurojaahFilters()" class="mt-4 px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs transition shadow-xs">
                Reset Filter & Pencarian
            </button>
        </div>
    </section>

</div>

{{-- SCRIPT PENCARIAN & FILTER SURAH MURAJA'AH --}}
<script>
    let currentMurojaahStatus = 'semua';

    function setMurojaahFilter(status, buttonElement) {
        currentMurojaahStatus = status;

        document.querySelectorAll('.murojaah-tab-btn').forEach(btn => {
            btn.classList.remove('bg-gray-900', 'text-white', 'shadow-xs');
            btn.classList.add('bg-white', 'text-gray-700', 'border', 'border-gray-200', 'shadow-2xs');
        });

        if (buttonElement) {
            buttonElement.classList.remove('bg-white', 'text-gray-700', 'border', 'border-gray-200', 'shadow-2xs');
            buttonElement.classList.add('bg-gray-900', 'text-white', 'shadow-xs');
        }

        filterMurojaahSurah();
    }

    function filterMurojaahSurah() {
        const input = document.getElementById('search-murojaah-input');
        const clearBtn = document.getElementById('search-murojaah-clear');
        const query = (input ? input.value : '').trim().toLowerCase();

        if (clearBtn) {
            clearBtn.classList.toggle('hidden', query.length === 0);
        }

        const cards = document.querySelectorAll('.murojaah-surah-card');
        let visibleCount = 0;

        cards.forEach(card => {
            const status = card.getAttribute('data-status') || '';
            const nama = card.getAttribute('data-nama') || '';
            const arti = card.getAttribute('data-arti') || '';
            const nomor = card.getAttribute('data-nomor') || '';

            const matchesStatus = currentMurojaahStatus === 'semua' || status === currentMurojaahStatus;
            const matchesQuery = query === '' || nama.includes(query) || arti.includes(query) || nomor === query;

            if (matchesStatus && matchesQuery) {
                card.style.display = 'flex';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        const emptyEl = document.getElementById('murojaah-empty-state');
        if (emptyEl) {
            emptyEl.classList.toggle('hidden', visibleCount > 0);
        }
    }

    function clearMurojaahSearch() {
        const input = document.getElementById('search-murojaah-input');
        if (input) {
            input.value = '';
            input.focus();
        }
        filterMurojaahSurah();
    }

    function resetMurojaahFilters() {
        const input = document.getElementById('search-murojaah-input');
        if (input) input.value = '';

        const defaultBtn = document.querySelector('.murojaah-tab-btn[data-status="semua"]');
        setMurojaahFilter('semua', defaultBtn);
    }
</script>

@endsection
