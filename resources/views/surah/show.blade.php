<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#047857">

    <title>{{ $surah->nama_latin }} (Type 1: Baca & Isyarat) - E-Mushaf</title>

    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="icon" href="{{ asset('icons/icon-192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Amiri:wght@400;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50 text-gray-800 antialiased font-sans">

    {{-- HEADER STICKY --}}
    <header class="sticky top-0 z-30 border-b border-gray-200/80 bg-white/95 backdrop-blur-md">
        <div class="mx-auto flex max-w-5xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}"
                   class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-700 text-white font-extrabold text-sm shadow-xs">
                    E
                </a>
                <div>
                    <h1 class="font-extrabold text-sm sm:text-base text-gray-900 leading-tight">
                        {{ $surah->nomor }}. {{ $surah->nama_latin }}
                    </h1>
                    <p class="text-[11px] text-emerald-700 font-semibold">
                        Type 1: Baca, Arti & Isyarat
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('murojaah.practice', $surah) }}"
                   class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-800 text-xs font-bold transition">
                    <span>🧠</span>
                    <span>Mode Muroja’ah (Type 2)</span>
                </a>

                <a href="{{ route('surah.index') }}"
                   class="rounded-xl border border-gray-200 px-3 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-50 transition">
                    ← Daftar Surah
                </a>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-4xl px-4 py-6 pb-24 sm:px-6 sm:py-8 lg:pb-8 space-y-6">

        {{-- INFORMASI KEPALA SURAH --}}
        <section class="rounded-3xl bg-gradient-to-br from-emerald-800 via-emerald-700 to-teal-800 p-6 text-center text-white shadow-lg sm:p-8 relative overflow-hidden">
            <div class="relative z-10">
                <span class="inline-block px-3 py-1 rounded-full bg-white/10 text-emerald-200 text-xs font-semibold mb-2">
                    Surah ke-{{ $surah->nomor }} · {{ $surah->tempat_turun }}
                </span>

                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                    {{ $surah->nama_latin }}
                </h2>

                <p dir="rtl"
                   lang="ar"
                   class="mt-4 text-4xl sm:text-5xl leading-relaxed font-serif">
                    {{ $surah->nama_arab }}
                </p>

                <p class="mt-2 text-sm text-emerald-100/90 font-medium">
                    "{{ $surah->arti }}" · {{ $surah->jumlah_ayat }} Ayat
                </p>
            </div>
        </section>

        {{-- KONTROL BACA & TOGGLE ISYARAT --}}
        <section class="rounded-2xl border border-gray-200 bg-white p-4 shadow-xs">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-gray-500">
                        Pengaturan Tampilan
                    </h3>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    {{-- Ukuran Font --}}
                    <div class="inline-flex rounded-xl border border-gray-200 bg-gray-50 p-0.5">
                        <button id="decrease-font"
                                type="button"
                                aria-label="Perkecil teks Arab"
                                class="rounded-lg px-3 py-1.5 text-xs font-bold text-gray-700 hover:bg-white hover:shadow-xs transition">
                            A−
                        </button>
                        <button id="increase-font"
                                type="button"
                                aria-label="Perbesar teks Arab"
                                class="rounded-lg px-3 py-1.5 text-xs font-bold text-gray-700 hover:bg-white hover:shadow-xs transition">
                            A+
                        </button>
                    </div>

                    {{-- Toggle Terjemahan --}}
                    <button id="toggle-translation"
                            type="button"
                            aria-pressed="true"
                            class="rounded-xl border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition cursor-pointer">
                        Terjemahan
                    </button>
                </div>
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

        {{-- DAFTAR AYAT (TYPE 1: BACA, ARTI & ISYARAT) --}}
        <section class="space-y-4">
            @forelse ($surah->ayats as $ayat)
                <article
                    id="ayat-{{ $ayat->nomor_ayat }}"
                    data-ayat-number="{{ $ayat->nomor_ayat }}"
                    class="rounded-3xl border border-gray-200 bg-white p-5 sm:p-7 shadow-xs transition hover:border-emerald-300"
                >
                    {{-- Header Nomor Ayat --}}
                    <div class="flex items-center justify-between gap-4 mb-4 pb-3 border-b border-gray-100">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-800 font-extrabold text-sm border border-emerald-100">
                            {{ $ayat->nomor_ayat }}
                        </span>

                        <span class="text-xs text-gray-400 font-medium">
                            {{ $surah->nama_latin }} : {{ $ayat->nomor_ayat }}
                        </span>
                    </div>

                    {{-- TEKS ARAB (Tanpa awalan Bismillah karena sudah ditaruh di paling atas) --}}
                    <p dir="rtl"
                       lang="ar"
                       class="arabic-text text-right text-3xl sm:text-4xl leading-[2.2] sm:leading-[2.4] text-gray-900 my-4"
                       style="font-family: 'Amiri', 'Traditional Arabic', serif;">
                        {{ $ayat->teks_arab_murni }}
                    </p>

                    {{-- LATIN JIKA TERSEDIA --}}
                    @if ($ayat->teks_latin)
                        <p class="text-xs italic leading-relaxed text-gray-500 mb-3">
                            {{ $ayat->teks_latin }}
                        </p>
                    @endif

                    {{-- FITUR AL-QUR'AN ISYARAT (TYPE 1 DENGAN KOMPONEN ISYARAT FATHAH ASLI) --}}
                    <x-isyarat-viewer :arabic-text="$ayat->teks_arab_murni" />

                    {{-- TERJEMAHAN BAHASA INDONESIA --}}
                    @if ($ayat->terjemahan)
                        <div class="translation-text border-t border-gray-100 pt-3 mt-3">
                            <p class="text-xs font-bold uppercase tracking-wide text-emerald-700 mb-1">
                                Terjemahan
                            </p>
                            <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                                {{ $ayat->terjemahan }}
                            </p>
                        </div>
                    @endif

                    {{-- TOMBOL TANDAI SUDAH HAFAL --}}
                    <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                        <span class="text-[11px] text-gray-400">
                            Tandai ayat ini jika sudah dihafal
                        </span>

                        @auth
                            @php
                                $sudahHafal = in_array((int) $ayat->id, $progressAyatIds, true);
                            @endphp
                            <button type="button"
                                    id="btn-hafal-{{ $ayat->id }}"
                                    onclick="toggleAyatHafal({{ $ayat->id }}, this)"
                                    class="px-4 py-2 rounded-xl text-xs font-bold transition duration-200 cursor-pointer
                                    {{ $sudahHafal
                                        ? 'bg-emerald-50 text-emerald-800 border border-emerald-300 hover:bg-rose-50 hover:border-rose-300 hover:text-rose-700'
                                        : 'bg-gray-100 text-gray-700 hover:bg-emerald-700 hover:text-white' }}">
                                {{ $sudahHafal ? '✓ Sudah Hafal (Batalkan)' : 'Tandai Hafal' }}
                            </button>
                        @else
                            <a href="{{ route('login') }}" class="text-xs font-semibold text-emerald-700 hover:underline">
                                Login untuk tandai hafalan
                            </a>
                        @endauth
                    </div>
                </article>
            @empty
                <div class="rounded-3xl border border-gray-200 bg-white p-8 text-center text-gray-500">
                    Data ayat belum tersedia.
                </div>
            @endforelse
        </section>

        {{-- NAVIGASI ANTARSURAH --}}
        <nav class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-6">
            @if ($surahSebelumnya)
                <a href="{{ route('surah.show', $surahSebelumnya) }}"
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
                <a href="{{ route('surah.show', $surahBerikutnya) }}"
                   class="p-4 rounded-2xl bg-white border border-gray-200 hover:border-emerald-300 shadow-xs transition flex items-center justify-between text-right">
                    <div class="flex-1">
                        <span class="text-xs text-gray-400">Surah Berikutnya</span>
                        <p class="text-sm font-bold text-gray-900">{{ $surahBerikutnya->nama_latin }}</p>
                    </div>
                    <span class="text-emerald-700 font-bold text-lg ml-3">→</span>
                </a>
            @endif
        </nav>

    </main>

    {{-- SCRIPT AUTO-SAVE POSISI BACAAN & KONTROL UI --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Kontrol Ukuran Font
            const btnDec = document.getElementById('decrease-font');
            const btnInc = document.getElementById('increase-font');
            const arabicTexts = document.querySelectorAll('.arabic-text');
            let currentSize = 36; // px

            btnDec?.addEventListener('click', () => {
                if (currentSize > 24) {
                    currentSize -= 4;
                    arabicTexts.forEach(el => el.style.fontSize = `${currentSize}px`);
                }
            });

            btnInc?.addEventListener('click', () => {
                if (currentSize < 60) {
                    currentSize += 4;
                    arabicTexts.forEach(el => el.style.fontSize = `${currentSize}px`);
                }
            });

            // Toggle Terjemahan
            const btnTrans = document.getElementById('toggle-translation');
            const translations = document.querySelectorAll('.translation-text');
            let transVisible = true;
            btnTrans?.addEventListener('click', () => {
                transVisible = !transVisible;
                translations.forEach(el => el.classList.toggle('hidden', !transVisible));
                btnTrans.classList.toggle('bg-emerald-50', transVisible);
                btnTrans.classList.toggle('text-emerald-800', transVisible);
            });

            // Auto-Save Posisi Bacaan saat Scroll (Untuk Riwayat Membaca)
            @if (auth()->check())
                const articles = [...document.querySelectorAll('[data-ayat-number]')];
                if (!articles.length) return;

                let lastSaved = null;
                let timer = null;

                async function saveLastAyat(nomorAyat) {
                    if (lastSaved === nomorAyat) return;

                    try {
                        const response = await fetch(
                            @json(route('surah.last-ayat', $surah->id)),
                            {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': @json(csrf_token())
                                },
                                body: JSON.stringify({
                                    nomor_ayat: nomorAyat
                                })
                            }
                        );

                        if (response.ok) {
                            lastSaved = nomorAyat;
                        }
                    } catch (error) {
                        console.error('Gagal menyimpan posisi bacaan.', error);
                    }
                }

                function detectCurrentAyat() {
                    const targetLine = window.innerHeight * 0.35;
                    let current = articles[0];

                    for (const article of articles) {
                        if (article.getBoundingClientRect().top <= targetLine) {
                            current = article;
                        } else {
                            break;
                        }
                    }

                    const nomorAyat = Number(current.dataset.ayatNumber);
                    if (Number.isInteger(nomorAyat)) {
                        saveLastAyat(nomorAyat);
                    }
                }

                window.addEventListener('scroll', () => {
                    clearTimeout(timer);
                    timer = setTimeout(detectCurrentAyat, 700);
                }, { passive: true });

                detectCurrentAyat();
            @endif
        });

        // Toggle status hafalan ayat secara instan via AJAX tanpa reload dan tanpa loncat posisi
        async function toggleAyatHafal(ayatId, buttonEl) {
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
                    if (data.is_memorized) {
                        buttonEl.className = 'px-4 py-2 rounded-xl text-xs font-bold transition duration-200 cursor-pointer bg-emerald-50 text-emerald-800 border border-emerald-300 hover:bg-rose-50 hover:border-rose-300 hover:text-rose-700';
                        buttonEl.textContent = '✓ Sudah Hafal (Batalkan)';
                    } else {
                        buttonEl.className = 'px-4 py-2 rounded-xl text-xs font-bold transition duration-200 cursor-pointer bg-gray-100 text-gray-700 hover:bg-emerald-700 hover:text-white';
                        buttonEl.textContent = 'Tandai Hafal';
                    }
                }
            } catch (err) {
                console.error('Gagal memperbarui status hafalan:', err);
                buttonEl.disabled = false;
                buttonEl.classList.remove('opacity-70');
            }
        }
    </script>

    {{-- NAVIGASI BAWAH (MOBILE) --}}
    <nav class="lg:hidden fixed inset-x-0 bottom-0 z-40 border-t border-gray-200 bg-white/95 backdrop-blur-md pb-[env(safe-area-inset-bottom)]" aria-label="Navigasi utama mobile">
        <div class="grid grid-cols-4">
            <a href="{{ route('home') }}" class="flex flex-col items-center gap-1 py-2.5 text-[11px] font-semibold text-gray-400">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                <span>Beranda</span>
            </a>
            <a href="{{ route('surah.index') }}" class="flex flex-col items-center gap-1 py-2.5 text-[11px] font-semibold text-emerald-700">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"></path><path d="M6 6h10"></path><path d="M6 10h10"></path></svg>
                <span>Baca Qur'an</span>
            </a>
            <a href="{{ route('murojaah.practice', $surah) }}" class="flex flex-col items-center gap-1 py-2.5 text-[11px] font-semibold text-gray-400">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path><path d="M3 3v5h5"></path><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"></path><path d="M16 16h5v5"></path></svg>
                <span>Muraja'ah</span>
            </a>
            <a href="{{ route('progres.index') }}" class="flex flex-col items-center gap-1 py-2.5 text-[11px] font-semibold text-gray-400">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                <span>Progres</span>
            </a>
        </div>
    </nav>

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(() => {});
            });
        }
    </script>

</body>
</html>
