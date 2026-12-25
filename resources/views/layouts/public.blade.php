<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Portal resmi Politeknik Pariwisata Banua: informasi kampus, program studi, fasilitas, berita, pengumuman, dan paket wisata edukasi.')">
    <title>@yield('title', 'Beranda') — Politeknik Pariwisata Banua</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface text-on-surface font-body antialiased">
    <div class="min-h-screen flex flex-col">
        <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:left-gutter-md focus:top-gutter-md focus:z-50 focus:bg-surface-container-lowest focus:text-primary focus:border focus:border-primary focus:rounded-sm focus:px-gutter-md focus:py-gutter-sm focus:font-label focus:text-label-lg">
            Lewati ke konten utama
        </a>

        <x-navbar />

        <main id="konten" class="flex-1">
            @yield('content')
        </main>

        <x-footer />
    </div>

    @stack('scripts')
</body>
</html>
