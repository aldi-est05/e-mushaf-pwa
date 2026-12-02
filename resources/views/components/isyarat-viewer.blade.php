@props([
    'arabicText' => '',
    'limit' => 12,
    'size' => 'md', // sm, md, lg
])

@php
    $isyaratList = \App\Services\IsyaratService::extractUniqueIsyarat($arabicText, $limit);
@endphp

@if (!empty($isyaratList))
    <div class="isyarat-box my-4 p-4 sm:p-5 rounded-2xl bg-emerald-50/80 border border-emerald-200/90 shadow-2xs transition-all duration-300">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center justify-center w-6 h-6 rounded-lg bg-emerald-700 text-white text-xs font-bold shadow-2xs">
                    ✋
                </span>
                <h4 class="text-xs font-extrabold uppercase tracking-wider text-emerald-950">
                    Al-Qur’an Isyarat Hijaiyah (Fathah)
                </h4>
            </div>
            <span class="text-[11px] text-emerald-800/80 font-medium">
                {{ count($isyaratList) }} Panduan Gerakan Tangan Isyarat Ayat Ini
            </span>
        </div>

        {{-- Grid / Barisan Kartu Isyarat Visual Huruf Hijaiyah --}}
        <div class="flex flex-wrap gap-2.5 items-center justify-start sm:justify-end" dir="rtl">
            @foreach ($isyaratList as $isyarat)
                <div class="group flex flex-col items-center p-2 rounded-2xl bg-white border border-emerald-200/90 shadow-xs hover:shadow-md hover:border-emerald-400 hover:-translate-y-0.5 transition duration-200 min-w-[56px] text-center"
                     title="Huruf {{ $isyarat['nama'] }} ({{ $isyarat['latin'] }})">
                    {{-- Teks Arab Huruf --}}
                    <span class="text-sm font-serif text-emerald-950 font-extrabold leading-none mb-1">
                        {{ $isyarat['arab'] }}
                    </span>

                    {{-- Gambar Komponen Tangan Isyarat --}}
                    <div class="w-10 h-10 rounded-xl bg-gray-50 flex items-center justify-center p-1 border border-gray-100 group-hover:bg-emerald-50/50 transition">
                        <img
                            src="{{ $isyarat['image_url'] }}"
                            alt="Isyarat Huruf {{ $isyarat['nama'] }}"
                            class="w-full h-full object-contain filter drop-shadow-2xs"
                            loading="lazy"
                        >
                    </div>

                    {{-- Nama Latin Huruf --}}
                    <span class="text-[10px] font-sans font-bold text-gray-600 mt-1.5 leading-none">
                        {{ $isyarat['latin'] }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>
@endif
