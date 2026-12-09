<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RuangTemu — Booking Ruang Meeting & Coworking Bandung')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-stone-50 font-sans text-stone-900 antialiased">
    <header class="sticky top-0 z-40 border-b border-stone-200 bg-white/90 backdrop-blur-md">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-rose-600 font-extrabold text-white">R</span>
                <span class="text-lg font-extrabold tracking-tight">RuangTemu<span class="text-rose-600">.id</span></span>
            </a>

            <nav class="hidden items-center gap-7 text-sm font-semibold text-stone-600 md:flex">
                <a href="#ruangan" class="transition hover:text-rose-600">Daftar Ruangan</a>
                <a href="#booking" class="transition hover:text-rose-600">Reservasi</a>
                <a href="#riwayat" class="transition hover:text-rose-600">Jadwal Masuk</a>
            </nav>

            <a href="#booking" class="rounded-xl bg-stone-900 px-4 py-2 text-sm font-bold text-white transition hover:bg-rose-600">
                Pesan Ruang
            </a>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="border-t border-stone-200 bg-white py-8 text-center text-sm text-stone-500">
        <p>© {{ date('Y') }} RuangTemu Bandung · Dibangun dengan PHP &amp; Laravel 11.</p>
    </footer>
</body>
</html>
