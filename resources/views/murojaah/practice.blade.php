@extends('layouts.app')

@section('title', 'Muroja’ah Surah ' . $surah->nama_latin . ' - E-Mushaf')

@section('content')

@php
    $user = auth()->user();
@endphp

<div class="max-w-4xl mx-auto space-y-6 pb-16">

    {{-- BAR NAVIGASI ATAS --}}
    <div class="flex items-center justify-between gap-4">
        <a href="{{ route('murojaah.index') }}"
           class="inline-flex items-center gap-2 text-xs font-bold text-emerald-800 hover:text-emerald-900 transition">
            <span>←</span>
            <span>Kembali ke Pusat Muroja’ah</span>
        </a>

        <div class="flex items-center gap-2">
            <a href="{{ route('surah.show', $surah) }}"
               class="px-3 py-1.5 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-xs font-semibold text-gray-700 transition">
                📖 Pindah ke Mode Baca (Type 1)
            </a>
        </div>
    </div>

    @guest
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-950 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-xs">
            <div class="flex items-center gap-2.5">
                <span class="text-lg">💡</span>
                <div>
                    <strong class="font-bold">Mode Tamu:</strong>
                    <span>Riwayat dan progres muroja’ah Anda tidak akan tersimpan. Masuk dengan akun jika ingin riwayat tersimpan.</span>
                </div>
            </div>
            <a href="{{ route('login') }}" class="px-3.5 py-1.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs text-center transition shrink-0">
                Masuk Akun
            </a>
        </div>
    @endguest

    {{-- KARTU KEPALA SURAH --}}
    <section class="rounded-3xl bg-gradient-to-r from-emerald-800 to-teal-900 text-white p-6 sm:p-8 shadow-xl relative overflow-hidden">
        <div class="relative z-10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-emerald-200 text-xs font-bold mb-2">
                    <span>🧠</span> Fitur Type 2: Muroja’ah Hafalan Isyarat
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                    {{ $surah->nama_latin }}
                </h1>
                <p class="text-xs sm:text-sm text-emerald-100/90 mt-1">
                    Surah ke-{{ $surah->nomor }} · {{ $surah->arti }} · {{ $surah->jumlah_ayat }} Ayat
                </p>
            </div>

            <div class="text-right sm:text-right">
                <p dir="rtl" class="text-3xl sm:text-4xl font-serif text-white mb-1">
                    {{ $surah->nama_arab }}
                </p>
                <div class="text-xs text-emerald-200">
                    <span id="memorized-count-display">{{ $memorizedCount }}</span> dari {{ $totalAyat }} ayat hafal (<span id="memorized-percentage-display">{{ $progressPercentage }}%</span>)
                </div>
            </div>
        </div>

        {{-- Progress Bar Surah --}}
        <div class="mt-5 h-2 w-full rounded-full bg-white/20 overflow-hidden relative z-10">
            <div id="murojaah-progress-bar"
                 class="h-full bg-emerald-400 rounded-full transition-all duration-500"
                 style="width: {{ $progressPercentage }}%">
            </div>
        </div>
    </section>

    {{-- KONTROL MODE UJI HAFALAN --}}
    <section class="rounded-2xl bg-white border border-gray-200 p-4 shadow-xs flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-2">
            <span class="text-xs font-bold uppercase tracking-wider text-gray-500">Mode Uji:</span>
            <button
                type="button"
                id="btn-toggle-all-blur"
                onclick="toggleAllAyatBlur()"
                class="px-3 py-1.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-xs font-semibold text-gray-700 transition cursor-pointer"
            >
                👁️ Sembunyikan Semua Teks (Uji Hafalan)
            </button>
        </div>

        <div class="flex items-center gap-2 text-xs text-gray-500">
            <span>Petunjuk: Tekan tombol <strong>Buka Teks</strong> untuk mengecek ketepatan hafalan.</span>
        </div>
    </section>

    {{-- LAFAL BISMILLAH DI PALING ATAS SEBELUM MEMULAI AYAT --}}
    @if ($surah->nomor !== 9 && $surah->nomor !== 1)
        <div class="my-6 text-center">
            <div class="inline-block px-8 py-3.5 rounded-3xl bg-white border border-gray-200/90 shadow-xs">
                <p dir="rtl" lang="ar" class="text-2xl sm:text-3xl font-serif text-emerald-950 leading-relaxed tracking-wide">
                    بِسْمِ ٱللَّهِ ٱلرَّحْمَٰنِ ٱلرَّحِيمِ
                </p>
                <p class="text-[11px] text-gray-400 font-sans mt-0.5">
                    Dengan nama Allah Yang Maha Pengasih, Maha Penyayang
                </p>
            </div>
        </div>
    @endif

    {{-- DAFTAR AYAT MUROJA'AH DENGAN ISYARAT --}}
    <section class="space-y-5">
        @foreach ($surah->ayats as $ayat)
            @php
                $isMemorized = in_array((int) $ayat->id, $progressAyatIds, true);
            @endphp

            <article
                id="ayat-{{ $ayat->nomor_ayat }}"
                data-ayat-id="{{ $ayat->id }}"
                data-ayat-number="{{ $ayat->nomor_ayat }}"
                class="rounded-3xl border border-gray-200 bg-white p-5 sm:p-7 shadow-xs transition hover:border-emerald-300 {{ $isMemorized ? 'ring-2 ring-emerald-500/20' : '' }}"
            >
                {{-- Header Ayat --}}
                <div class="flex items-center justify-between gap-4 mb-4 pb-3 border-b border-gray-100">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-700 text-white font-extrabold text-sm shadow-xs">
                            {{ $ayat->nomor_ayat }}
                        </span>
                        <span class="text-xs font-semibold text-gray-500">
                            {{ $surah->nama_latin }} : {{ $ayat->nomor_ayat }}
                        </span>
                    </div>

                    <div class="flex items-center gap-2">
                        {{-- Tombol Buka/Tutup Teks --}}
                        <button
                            type="button"
                            onclick="toggleSingleAyatBlur({{ $ayat->nomor_ayat }})"
                            class="px-3 py-1.5 rounded-xl border border-gray-200 hover:bg-gray-100 text-xs font-semibold text-gray-700 transition cursor-pointer"
                            id="btn-eye-{{ $ayat->nomor_ayat }}"
                        >
                            👁️ Buka / Cek Teks
                        </button>

                        {{-- Status Badge --}}
                        <span id="badge-status-{{ $ayat->id }}" class="text-[11px] font-bold px-2.5 py-1 rounded-full {{ $isMemorized ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-500' }}">
                            {{ $isMemorized ? '✓ Sudah Lancar' : 'Belum Ditandai' }}
                        </span>
                    </div>
                </div>

                {{-- Area Teks Arab (Bisa di-blur untuk uji hafalan) --}}
                <div class="my-6 relative min-h-[60px] flex items-center justify-end">
                    <p
                        id="arabic-text-{{ $ayat->nomor_ayat }}"
                        dir="rtl"
                        lang="ar"
                        class="arabic-memorize-target text-right text-3xl sm:text-4xl leading-[2.2] sm:leading-[2.4] text-gray-900 transition-all duration-300 select-none"
                        style="font-family: 'Amiri', 'Traditional Arabic', serif;"
                    >
                        {{ $ayat->teks_arab_murni }}
                    </p>

                    <div
                        id="blur-overlay-{{ $ayat->nomor_ayat }}"
                        onclick="toggleSingleAyatBlur({{ $ayat->nomor_ayat }})"
                        class="hidden absolute inset-0 bg-gray-100/90 backdrop-blur-md rounded-2xl flex flex-col items-center justify-center cursor-pointer transition hover:bg-gray-100/80 p-4 border border-dashed border-gray-300"
                    >
                        <p class="text-xs font-bold text-gray-700 mb-1">
                            🔒 Teks Arab Ditutup untuk Uji Hafalan
                        </p>
                        <span class="text-[11px] text-emerald-700 font-semibold underline">
                            Klik di sini untuk melihat teks
                        </span>
                    </div>
                </div>

                {{-- BANTUAN AL-QUR'AN ISYARAT VISUAL (TYPE 2 PENGUATAN HAFALAN DENGAN KOMPONEN ASLI) --}}
                <x-isyarat-viewer :arabic-text="$ayat->teks_arab_murni" />

                {{-- Terjemahan Ayat --}}
                @if ($ayat->terjemahan)
                    <div class="mt-4 text-xs text-gray-500 leading-relaxed border-t border-gray-100 pt-3">
                        <strong class="text-gray-700">Arti:</strong> {{ $ayat->terjemahan }}
                    </div>
                @endif

                {{-- Action Checklist Muroja'ah --}}
                <div class="mt-5 pt-4 border-t border-gray-100 flex items-center justify-between gap-3">
                    <span class="text-xs text-gray-400">
                        Ulangi hafalan ayat ini hingga mutqin.
                    </span>

                    @auth
                        <button
                            type="button"
                            onclick="toggleAyatProgress({{ $ayat->id }}, this)"
                            class="px-5 py-2.5 rounded-xl font-bold text-xs transition duration-200 flex items-center gap-2 cursor-pointer
                            {{ $isMemorized
                                ? 'bg-emerald-50 border border-emerald-300 text-emerald-800 hover:bg-rose-50 hover:border-rose-300 hover:text-rose-700'
                                : 'bg-emerald-700 text-white hover:bg-emerald-800 shadow-sm' }}"
                        >
                            <span>{{ $isMemorized ? '✓ Sudah Lancar (Batalkan)' : 'Tandai Sudah Hafal' }}</span>
                        </button>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl bg-gray-100 text-gray-700 font-semibold text-xs hover:bg-emerald-50 hover:text-emerald-800 transition">
                            Login untuk menyimpan tanda
                        </a>
                    @endauth
                </div>

            </article>
        @endforeach
    </section>

    {{-- NAVIGASI ANTAR SURAH --}}
    <nav class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-6">
        @if ($surahSebelumnya)
            <a href="{{ route('murojaah.practice', $surahSebelumnya) }}"
               class="p-4 rounded-2xl bg-white border border-gray-200 hover:border-emerald-300 shadow-xs transition flex items-center gap-3">
                <span class="text-emerald-700 font-bold text-lg">←</span>
                <div>
                    <span class="text-xs text-gray-400">Surah Sebelumnya</span>
                    <p class="text-sm font-bold text-gray-900">{{ $surahSebelumnya->nama_latin }}</p>
                </div>
            </a>
        @else
            <div></div>
        @endif

        @if ($surahBerikutnya)
            <a href="{{ route('murojaah.practice', $surahBerikutnya) }}"
               class="p-4 rounded-2xl bg-white border border-gray-200 hover:border-emerald-300 shadow-xs transition flex items-center justify-between text-right">
                <div class="flex-1">
                    <span class="text-xs text-gray-400">Surah Berikutnya</span>
                    <p class="text-sm font-bold text-gray-900">{{ $surahBerikutnya->nama_latin }}</p>
                </div>
                <span class="text-emerald-700 font-bold text-lg ml-3">→</span>
            </a>
        @endif
    </nav>

</div>

@push('scripts')
<script>
    let isAllBlurred = false;

    // Toggle Sembunyikan Semua Teks Arab untuk Uji Hafalan
    function toggleAllAyatBlur() {
        isAllBlurred = !isAllBlurred;
        const overlays = document.querySelectorAll('[id^="blur-overlay-"]');
        const btnAll = document.getElementById('btn-toggle-all-blur');

        overlays.forEach(overlay => {
            if (isAllBlurred) {
                overlay.classList.remove('hidden');
            } else {
                overlay.classList.add('hidden');
            }
        });

        if (btnAll) {
            btnAll.textContent = isAllBlurred
                ? '👁️ Tampilkan Semua Teks'
                : '👁️ Sembunyikan Semua Teks (Uji Hafalan)';
        }
    }

    // Toggle Blur Single Ayat
    function toggleSingleAyatBlur(nomorAyat) {
        const overlay = document.getElementById(`blur-overlay-${nomorAyat}`);
        if (overlay) {
            overlay.classList.toggle('hidden');
        }
    }

    // Toggle Ayat Hafal via AJAX tanpa reload halaman
    async function toggleAyatProgress(ayatId, buttonEl) {
        try {
            buttonEl.disabled = true;
            buttonEl.classList.add('opacity-70');

            const response = await fetch(`/murojaah/ayat/${ayatId}/toggle`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });

            const data = await response.json();
            buttonEl.disabled = false;
            buttonEl.classList.remove('opacity-70');

            if (data.success) {
                const badge = document.getElementById(`badge-status-${ayatId}`);

                if (data.is_memorized) {
                    buttonEl.className = 'px-5 py-2.5 rounded-xl font-bold text-xs transition duration-200 flex items-center gap-2 cursor-pointer bg-emerald-50 border border-emerald-300 text-emerald-800 hover:bg-rose-50 hover:border-rose-300 hover:text-rose-700';
                    buttonEl.innerHTML = '<span>✓ Sudah Lancar (Batalkan)</span>';
                    if (badge) {
                        badge.className = 'text-[11px] font-bold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800';
                        badge.textContent = '✓ Sudah Lancar';
                    }
                } else {
                    buttonEl.className = 'px-5 py-2.5 rounded-xl font-bold text-xs transition duration-200 flex items-center gap-2 cursor-pointer bg-emerald-700 text-white hover:bg-emerald-800 shadow-sm';
                    buttonEl.innerHTML = '<span>Tandai Sudah Hafal</span>';
                    if (badge) {
                        badge.className = 'text-[11px] font-bold px-2.5 py-1 rounded-full bg-gray-100 text-gray-500';
                        badge.textContent = 'Belum Ditandai';
                    }
                }

                // Update count and progress bar
                updateProgressHeader();
            }
        } catch (err) {
            console.error('Gagal memperbarui status hafalan:', err);
            buttonEl.disabled = false;
            buttonEl.classList.remove('opacity-70');
        }
    }

    function updateProgressHeader() {
        const memorizedBadges = document.querySelectorAll('[id^="badge-status-"]');
        let count = 0;
        memorizedBadges.forEach(b => {
            if (b.textContent.includes('Sudah Lancar')) count++;
        });

        const total = {{ $totalAyat }};
        const percent = total > 0 ? Math.round((count / total) * 100) : 0;

        const countEl = document.getElementById('memorized-count-display');
        const percentEl = document.getElementById('memorized-percentage-display');
        const barEl = document.getElementById('murojaah-progress-bar');

        if (countEl) countEl.textContent = count;
        if (percentEl) percentEl.textContent = `${percent}%`;
        if (barEl) barEl.style.width = `${percent}%`;
    }
</script>
@endpush

@endsection
