
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#047857">

    <title>@yield('title', 'E-Mushaf')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="min-h-screen bg-gray-50 text-gray-800 antialiased">

    <header class="sticky top-0 z-30 border-b border-gray-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">

            <a href="{{ route('home') }}"
               class="text-xl font-bold tracking-tight text-emerald-800 sm:text-2xl">
                E-Mushaf
                <span class="block text-xs font-normal tracking-normal text-gray-500">
                    Teman membaca dan murojaah
                </span>
            </a>

            <nav class="flex items-center gap-2 sm:gap-4"
                 aria-label="Navigasi utama">

                <a href="{{ route('home') }}"
                   class="rounded-lg px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-emerald-50 hover:text-emerald-800">
                    Beranda
                </a>

                <a href="{{ route('surah.index') }}"
                   class="rounded-lg px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-emerald-50 hover:text-emerald-800">
                    Al-Qur'an
                </a>

                @auth
                    <a href="{{ route('history') }}"
                       class="hidden rounded-lg px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-emerald-50 hover:text-emerald-800 sm:inline-flex">
                        Riwayat
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit"
                                class="rounded-lg bg-gray-100 px-3 py-2 text-sm font-semibold text-gray-700 transition hover:bg-red-50 hover:text-red-700">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-800">
                        Masuk
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    @if (session('success'))
        <div class="mx-auto mt-5 max-w-7xl px-4 sm:px-6 lg:px-8">
            <div role="status"
                 class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        </div>
    @endif

    <main class="mx-auto min-h-[70vh] max-w-7xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        @yield('content')
    </main>

    <footer class="mt-10 border-t border-gray-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-6 text-center text-sm text-gray-500 sm:px-6 lg:px-8">
            E-Mushaf · Progressive Web Application
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
