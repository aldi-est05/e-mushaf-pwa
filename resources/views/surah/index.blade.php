@extends('layouts.app')

@section('title', 'Daftar Surah - E-Mushaf Isyarat Hijaiyah')

@section('content')

    {{-- JUDUL HALAMAN --}}
    <section class="mb-8">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold mb-2">
            <span>📖</span> Type 1: Al-Qur'an, Terjemahan & Isyarat
        </div>

        <div class="mt-2 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <h1 class="text-2xl font-black tracking-tight text-gray-900 sm:text-3xl">
                    Daftar Surah Al-Qur’an
                </h1>

                <p class="mt-1.5 max-w-2xl text-xs sm:text-sm leading-relaxed text-gray-600">
                    Pilih surah untuk mulai membaca Al-Qur'an lengkap dengan isyarat hijaiyah, atau beralih ke sesi muroja'ah.
                </p>

                @if(request('q'))
                    <div class="mt-3 inline-flex items-center gap-2 px-3 py-1 rounded-xl bg-gray-100 text-xs text-gray-700">
                        <span>Pencarian: <strong>"{{ request('q') }}"</strong> ({{ $surahs->count() }} ditemukan)</span>
                        <a href="{{ route('surah.index') }}" class="font-bold text-rose-600 hover:underline ml-1">✕ Hapus filter</a>
                    </div>
                @endif
            </div>

            <div class="inline-flex w-fit items-center rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-2 text-xs font-bold text-emerald-800">
                {{ $surahs->count() }} Surah
            </div>
        </div>

        {{-- PENCARIAN SURAH (satu-satunya fitur pencarian di aplikasi ini) --}}
        <form action="{{ route('surah.index') }}" method="GET" class="relative mt-4 max-w-md">
            <input
                type="search"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari nama surah atau arti..."
                class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm font-medium text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition"
            >
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </form>
    </section>

    {{-- DAFTAR SURAH --}}
    <section aria-label="Daftar surah Al-Qur'an">
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
            @forelse ($surahs as $surah)
                <div class="group flex flex-col justify-between rounded-3xl border border-gray-200 bg-white p-5 shadow-xs transition duration-200 hover:-translate-y-1 hover:border-emerald-300 hover:shadow-md">
                    <div>
                        <div class="flex items-start gap-3.5">
                            {{-- NOMOR SURAH --}}
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-emerald-100 bg-emerald-50 text-sm font-extrabold text-emerald-800 transition group-hover:bg-emerald-700 group-hover:text-white">
                                {{ $surah->nomor }}
                            </div>

                            {{-- INFORMASI SURAH --}}
                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <h2 class="break-words font-extrabold text-sm sm:text-base text-gray-900 group-hover:text-emerald-700 transition">
                                            {{ $surah->nama_latin }}
                                        </h2>
                                        <p class="text-xs text-gray-500 truncate mt-0.5">
                                            {{ $surah->arti }}
                                        </p>
                                    </div>

                                    <p dir="rtl" lang="ar" class="shrink-0 text-xl font-serif text-gray-800">
                                        {{ $surah->nama_arab }}
                                    </p>
                                </div>

                                <div class="mt-3 flex items-center gap-2 text-[11px] text-gray-400 font-medium">
                                    <span>{{ $surah->jumlah_ayat }} ayat</span>
                                    <span>•</span>
                                    <span>{{ $surah->tempat_turun }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- PILIHAN 2 TYPE AL-QUR'AN --}}
                    <div class="mt-5 pt-3 border-t border-gray-100 flex items-center gap-2">
                        <a href="{{ route('surah.show', $surah) }}"
                           class="flex-1 py-2 px-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-xs text-center transition flex items-center justify-center gap-1 shadow-xs">
                            <span>📖 Baca & Isyarat</span>
                        </a>

                        <a href="{{ route('murojaah.practice', $surah) }}"
                           title="Muroja'ah Hafalan Surah Ini (Type 2)"
                           class="py-2 px-3 rounded-xl bg-gray-50 hover:bg-emerald-50 border border-gray-200 hover:border-emerald-200 text-gray-700 hover:text-emerald-800 font-semibold text-xs transition">
                            🧠 Muroja’ah
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-3xl border border-dashed border-gray-300 bg-white p-12 text-center">
                    <p class="text-base font-bold text-gray-800">Surah tidak ditemukan</p>
                    <p class="text-xs text-gray-500 mt-1">Coba kata kunci pencarian yang lain.</p>
                    <a href="{{ route('surah.index') }}" class="mt-4 inline-block px-4 py-2 rounded-xl bg-emerald-700 text-white text-xs font-semibold">
                        Lihat Semua Surah
                    </a>
                </div>
            @endforelse
        </div>
    </section>

@endsection
