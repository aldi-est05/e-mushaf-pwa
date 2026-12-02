
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>E-Mushaf</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800">

    {{-- HEADER --}}
    <header class="border-b bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">

            <a href="{{ route('home') }}" class="text-2xl font-bold text-emerald-700">
                E-Mushaf
            </a>

            <nav class="flex items-center gap-4">
                <a href="{{ route('home') }}"
                   class="text-sm font-medium text-emerald-700">
                    Beranda
                </a>

                @auth
                    <a href="{{ route('history') }}"
                       class="text-sm font-medium text-gray-600 hover:text-emerald-700">
                        Riwayat
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="rounded-lg bg-red-50 px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-100">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
                        Masuk
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    {{-- MAIN CONTENT --}}
    <main class="mx-auto max-w-6xl px-6 py-10">

        {{-- PESAN SUCCESS --}}
        @if (session('success'))
            <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- WELCOME SECTION --}}
        <section class="rounded-2xl bg-emerald-700 p-8 text-white shadow-sm">

            @auth
                <p class="mb-2 text-sm text-emerald-100">
                    Selamat datang kembali,
                </p>

                <h1 class="text-3xl font-bold">
                    {{ auth()->user()->name }}
                </h1>

                <p class="mt-3 max-w-2xl text-emerald-100">
                    Lanjutkan membaca Al-Qur'an dan lakukan muroja'ah
                    dengan E-Mushaf.
                </p>
            @else
                <p class="mb-2 text-sm text-emerald-100">
                    Selamat datang di
                </p>

                <h1 class="text-3xl font-bold">
                    E-Mushaf
                </h1>

                <p class="mt-3 max-w-2xl text-emerald-100">
                    Aplikasi E-Mushaf untuk membantu membaca dan
                    melakukan muroja'ah Al-Qur'an.
                </p>
            @endauth

        </section>

        {{-- MENU UTAMA --}}
        <section class="mt-8">

            <div class="mb-5">
                <h2 class="text-xl font-bold text-gray-800">
                    Menu Utama
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Pilih fitur yang ingin digunakan.
                </p>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">

                {{-- AL-QURAN --}}
                <a href="{{ route('surah.index') }}"
                   class="group rounded-2xl border bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-100 text-2xl">
                        📖
                    </div>

                    <h3 class="font-semibold text-gray-800 group-hover:text-emerald-700">
                        Al-Qur'an
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-gray-500">
                        Membaca surah dan ayat Al-Qur'an.
                    </p>
                </a>

                {{-- ISYARAT HIJAIYAH --}}
                <a href="#"
                   class="group rounded-2xl border bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-2xl">
                        🤟
                    </div>

                    <h3 class="font-semibold text-gray-800 group-hover:text-blue-700">
                        Isyarat Hijaiyah
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-gray-500">
                        Mempelajari isyarat huruf hijaiyah.
                    </p>
                </a>

                {{-- PENCARIAN --}}
                <a href="#"
                   class="group rounded-2xl border bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-amber-100 text-2xl">
                        🔎
                    </div>

                    <h3 class="font-semibold text-gray-800 group-hover:text-amber-700">
                        Pencarian
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-gray-500">
                        Mencari surah atau ayat Al-Qur'an.
                    </p>
                </a>

                {{-- RIWAYAT --}}
                @auth
                    <a href="{{ route('history') }}"
                       class="group rounded-2xl border bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                        <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-purple-100 text-2xl">
                            🕘
                        </div>

                        <h3 class="font-semibold text-gray-800 group-hover:text-purple-700">
                            Riwayat
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Melihat riwayat bacaan terakhir.
                        </p>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="group rounded-2xl border bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                        <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-purple-100 text-2xl">
                            🕘
                        </div>

                        <h3 class="font-semibold text-gray-800 group-hover:text-purple-700">
                            Riwayat
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Login untuk melihat riwayat bacaan.
                        </p>
                    </a>
                @endauth

            </div>
        </section>

        {{-- RINGKASAN MUROJAAH --}}
        <section class="mt-8 rounded-2xl border bg-white p-6 shadow-sm">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-medium text-emerald-600">
                        Muroja'ah
                    </p>

                    <h2 class="mt-1 text-xl font-bold text-gray-800">
                        Progres Hafalan Saya
                    </h2>

                    <p class="mt-2 text-sm text-gray-500">
                        Pantau perkembangan hafalan Al-Qur'an Juz 30.
                    </p>
                </div>

                @auth
                    <a href="{{ route('murojaah.index') }}"
                       class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-700">
                        Lihat Progres Lengkap
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-700">
                        Login untuk Mulai
                    </a>
                @endauth
            </div>

            @auth
                {{-- STATISTIK KESELURUHAN --}}
                <div class="mt-6 grid gap-4 sm:grid-cols-2">

                    <div class="rounded-xl bg-emerald-50 p-4">
                        <p class="text-sm text-gray-600">
                            Ayat sudah dihafal
                        </p>

                        <p class="mt-2 text-2xl font-bold text-emerald-700">
                            {{ $totalHafal }}
                            <span class="text-sm font-normal text-gray-500">
                                / {{ $totalAyat }} ayat
                            </span>
                        </p>
                    </div>

                    <div class="rounded-xl bg-gray-50 p-4">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-sm text-gray-600">
                                Progres keseluruhan
                            </p>

                            <span class="font-bold text-emerald-700">
                                {{ $persentaseTotal }}%
                            </span>
                        </div>

                        <div class="mt-3 h-2 overflow-hidden rounded-full bg-gray-200">
                            <div class="h-full rounded-full bg-emerald-600"
                                 style="width: {{ $persentaseTotal }}%">
                            </div>
                        </div>
                    </div>

                </div>

                {{-- PROGRES SETIAP SURAH --}}
                @php
                    $surahSudahDimulai = $progresSurah
                        ->filter(fn ($surah) => $surah->total_hafal > 0);
                @endphp

                @if ($surahSudahDimulai->isNotEmpty())
                    <div class="mt-6">

                        <div class="mb-4 flex items-center justify-between gap-3">
                            <h3 class="font-semibold text-gray-800">
                                Progres Setiap Surah
                            </h3>

                            <a href="{{ route('murojaah.index') }}"
                               class="text-sm font-medium text-emerald-700 hover:underline">
                                Lihat semua →
                            </a>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

                            @foreach ($surahSudahDimulai as $surah)
                                <div class="rounded-xl border p-4">

                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <h4 class="font-semibold text-gray-800">
                                                {{ $surah->nomor }}.
                                                {{ $surah->nama_latin }}
                                            </h4>

                                            <p class="mt-1 text-sm text-gray-500">
                                                {{ $surah->total_hafal }}
                                                dari {{ $surah->jumlah_ayat }} ayat
                                            </p>
                                        </div>

                                        <span class="font-semibold text-emerald-700">
                                            {{ $surah->persentase_hafal }}%
                                        </span>
                                    </div>

                                    <div class="mt-3 h-2 overflow-hidden rounded-full bg-gray-200">
                                        <div class="h-full rounded-full bg-emerald-600"
                                             style="width: {{ $surah->persentase_hafal }}%">
                                        </div>
                                    </div>

                                    <a href="{{ route('surah.show', $surah) }}"
                                       class="mt-3 inline-block text-sm text-emerald-700 hover:underline">
                                        Buka surah →
                                    </a>

                                </div>
                            @endforeach

                        </div>
                    </div>
                @else
                    <div class="mt-6 rounded-xl bg-gray-50 p-4">
                        <p class="text-sm text-gray-600">
                            Belum ada surah yang mulai dihafal.
                            Tandai ayat yang sudah hafal untuk melihat progres di sini.
                        </p>
                    </div>
                @endif

                {{-- LANJUTKAN MUROJAAH --}}
                @php
                    // Cari data progres dari surah yang terakhir dibuka.
                    $surahRiwayat = $surahTerakhirDibaca
                        ? $progresSurah->firstWhere('id', $surahTerakhirDibaca->id)
                        : null;

                    // Jika belum ada riwayat, pilih surah yang belum selesai.
                    $surahLanjut = $surahRiwayat
                        ?? $surahSudahDimulai
                            ->filter(fn ($surah) => $surah->persentase_hafal < 100)
                            ->sortBy('nomor')
                            ->first();
                @endphp

                <div class="mt-6 rounded-2xl border border-emerald-100 bg-emerald-50/50 p-5">

                    <div class="mb-4">
                        <h3 class="text-lg font-bold text-gray-800">
                            Lanjutkan Muroja'ah
                        </h3>

                        <p class="mt-1 text-sm text-gray-600">
                            Teruskan hafalan surah yang belum selesai.
                        </p>
                    </div>

                    @if ($totalHafal >= $totalAyat)
                        <div class="rounded-xl bg-white p-4">
                            <p class="font-semibold text-emerald-700">
                                Alhamdulillah, hafalan Juz 30 sudah lengkap!
                            </p>

                            <p class="mt-1 text-sm text-gray-600">
                                Lu bisa mengulang kembali surah-surah yang sudah dihafal.
                            </p>

                            <a href="{{ route('murojaah.index') }}"
                               class="mt-4 inline-flex rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                                Lihat Progres Hafalan
                            </a>
                        </div>

                    @elseif ($surahLanjut)
                        <div class="rounded-xl bg-white p-4">

                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-xs font-medium uppercase tracking-wide text-emerald-700">
                                        {{ $surahRiwayat ? 'Terakhir Dibuka' : 'Rekomendasi Surah' }}
                                    </p>

                                    <h4 class="mt-1 text-lg font-bold text-gray-800">
                                        {{ $surahLanjut->nomor }}.
                                        {{ $surahLanjut->nama_latin }}
                                    </h4>

                                    <p class="mt-1 text-sm text-gray-600">
                                        {{ $surahLanjut->total_hafal }}
                                        dari {{ $surahLanjut->jumlah_ayat }} ayat ditandai hafal
                                    </p>

                                    @if ($surahRiwayat && $surahRiwayat->persentase_hafal >= 100)
                                        <p class="mt-2 text-sm text-emerald-700">
                                            Surah ini sudah selesai dihafal. Lu bisa mengulanginya kembali.
                                        </p>
                                    @elseif ($surahRiwayat)
                                            <p class="mt-2 text-sm text-gray-500">
                                                Ini surah terakhir yang lu buka. Lanjutkan membaca atau muroja'ah dari sini.
                                            </p>
                                        @endif
                                </div>

                                <span class="font-bold text-emerald-700">
                                    {{ $surahLanjut->persentase_hafal }}%
                                </span>
                            </div>

                            <div class="mt-4 h-2 overflow-hidden rounded-full bg-gray-200">
                                <div class="h-full rounded-full bg-emerald-600"
                                     style="width: {{ $surahLanjut->persentase_hafal }}%">
                                </div>
                            </div>

                            <a href="{{ route('surah.show', $surahLanjut) }}"
                               class="mt-4 flex w-full items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-3 text-sm font-semibold text-white hover:bg-emerald-700">
                                {{ $surahRiwayat ? 'Buka Surah Terakhir →' : 'Mulai Muroja’ah →' }}
                            </a>

                        </div>

                    @else
                        <div class="rounded-xl bg-white p-4">
                            <p class="font-semibold text-gray-800">
                                Yuk, mulai muroja'ah pertamamu!
                            </p>

                            <p class="mt-1 text-sm text-gray-600">
                                Pilih surah dari Juz 30 untuk mulai menghafal dan mencatat progres.
                            </p>

                            <a href="{{ route('surah.show', ['surah' => 78]) }}"
                               class="mt-4 inline-flex rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                                Mulai dari An-Naba' →
                            </a>
                        </div>
                    @endif

                </div>

            @else
                <div class="mt-6 rounded-xl bg-gray-50 p-4 text-sm text-gray-600">
                    Masuk ke akun untuk menyimpan dan memantau progres hafalanmu.
                </div>
            @endauth

        </section>

        {{-- PANDUAN --}}
        <section class="mt-8 rounded-2xl border bg-white p-6 shadow-sm">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">

                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gray-100 text-xl">
                    💡
                </div>

                <div>
                    <h2 class="font-semibold text-gray-800">
                        Panduan Penggunaan
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Pelajari cara menggunakan fitur-fitur E-Mushaf.
                    </p>
                </div>

                <a href="#"
                   class="sm:ml-auto rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Lihat Panduan
                </a>

            </div>

        </section>

    </main>

    {{-- FOOTER --}}
    <footer class="mt-10 border-t bg-white">
        <div class="mx-auto max-w-6xl px-6 py-6 text-center text-sm text-gray-500">
            E-Mushaf — Progressive Web Application
        </div>
    </footer>

</body>
</html>
