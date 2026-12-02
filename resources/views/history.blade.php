@extends('layouts.app')

@section('title', 'Riwayat Bacaan & Muroja’ah - E-Mushaf')

@section('content')

<div class="max-w-4xl mx-auto space-y-6 pb-12">

    {{-- HEADER RIWAYAT --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold mb-2">
                <span>◷</span> Riwayat Aktivitas Al-Qur'an
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">
                Riwayat Membaca & Muroja’ah
            </h1>
            <p class="text-xs sm:text-sm text-gray-600 mt-1">
                Lacak jejak bacaan Anda, kapan terakhir membaca, dan ayat berapa terakhir kali dibaca.
            </p>
        </div>

        <a href="{{ route('surah.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-xs shadow-sm transition">
            <span>Buka Daftar Surah</span>
            <span>→</span>
        </a>
    </div>

    {{-- DAFTAR RIWAYAT BACAAN --}}
    @if(isset($history) && $history->isNotEmpty())
        <div class="space-y-4">
            @foreach($history as $item)
                @if ($item->surah)
                    <article class="rounded-3xl border border-gray-200 bg-white p-5 sm:p-6 shadow-xs hover:border-emerald-300 transition duration-200">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-800 border border-emerald-100 flex items-center justify-center font-extrabold text-sm shrink-0">
                                    {{ $item->surah->nomor }}
                                </div>

                                <div>
                                    <h2 class="text-base sm:text-lg font-bold text-gray-900">
                                        {{ $item->surah->nama_latin }}
                                    </h2>

                                    <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-gray-600">
                                        <span class="font-semibold text-emerald-800">
                                            @if($item->last_ayat_number)
                                                Ayat terakhir dibaca: <strong>Ayat {{ $item->last_ayat_number }}</strong> dari {{ $item->surah->jumlah_ayat }}
                                            @else
                                                Ayat 1 (Belum ada posisi tersimpan)
                                            @endif
                                        </span>
                                        <span>•</span>
                                        <span class="text-gray-400">
                                            Kapan: {{ $item->last_read_at ? $item->last_read_at->format('d M Y, H:i') : '-' }} ({{ $item->last_read_at ? $item->last_read_at->diffForHumans() : '' }})
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <a href="{{ route('surah.show', $item->surah->id) }}{{ $item->last_ayat_number ? '#ayat-' . $item->last_ayat_number : '' }}"
                                   class="px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-xs shadow-sm transition flex items-center gap-1.5">
                                    <span>Lanjut Baca</span>
                                    <span>→</span>
                                </a>

                                <a href="{{ route('murojaah.practice', $item->surah->id) }}"
                                   class="px-3 py-2.5 rounded-xl border border-gray-200 hover:bg-gray-50 text-gray-700 font-semibold text-xs transition">
                                    🧠 Muroja’ah
                                </a>
                            </div>

                        </div>
                    </article>
                @endif
            @endforeach
        </div>
    @else
        <div class="rounded-3xl border border-dashed border-gray-300 bg-white p-8 sm:p-12 text-center">
            <div class="w-16 h-16 rounded-full bg-emerald-50 text-emerald-700 text-3xl flex items-center justify-center mx-auto mb-4">
                📖
            </div>
            <h2 class="text-base font-bold text-gray-900">Belum Ada Riwayat Bacaan</h2>
            <p class="text-xs sm:text-sm text-gray-500 mt-1 max-w-sm mx-auto">
                Setiap kali Anda membuka dan membaca surah, posisi ayat dan waktu bacaan akan otomatis tercatat di sini.
            </p>
            <a href="{{ route('surah.index') }}"
               class="mt-5 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-xs shadow-sm transition">
                <span>Mulai Membaca Surah Pertama</span>
                <span>→</span>
            </a>
        </div>
    @endif

</div>

@endsection
