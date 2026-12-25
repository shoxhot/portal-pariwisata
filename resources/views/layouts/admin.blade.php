<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — Politeknik Pariwisata Banua</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface text-on-surface font-body antialiased">
    @php
        $user = auth()->user();
        $navItems = [
            ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'dashboard', 'admin' => false],
            ['label' => 'Hero', 'route' => 'admin.hero-slides.index', 'pattern' => 'admin.hero-slides.*', 'icon' => 'image', 'admin' => true],
            ['label' => 'Sambutan', 'route' => 'admin.sambutan.edit', 'pattern' => 'admin.sambutan.*', 'icon' => 'article', 'admin' => true],
            ['label' => 'Visi & Misi', 'route' => 'admin.visi-misi.edit', 'pattern' => 'admin.visi-misi.*', 'icon' => 'explore', 'admin' => true],
            ['label' => 'Berita', 'route' => 'admin.berita.index', 'pattern' => 'admin.berita.*', 'icon' => 'article', 'admin' => false],
            ['label' => 'Pengumuman', 'route' => 'admin.pengumuman.index', 'pattern' => 'admin.pengumuman.*', 'icon' => 'mail', 'admin' => false],
            ['label' => 'Program Studi', 'route' => 'admin.program-studi.index', 'pattern' => 'admin.program-studi.*', 'icon' => 'school', 'admin' => true],
            ['label' => 'Fasilitas', 'route' => 'admin.fasilitas.index', 'pattern' => 'admin.fasilitas.*', 'icon' => 'hotel', 'admin' => true],
            ['label' => 'Paket Wisata', 'route' => 'admin.paket-wisata.index', 'pattern' => 'admin.paket-wisata.*', 'icon' => 'luggage', 'admin' => true],
            ['label' => 'Pengguna', 'route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'icon' => 'group', 'admin' => true],
        ];
    @endphp

    <div class="min-h-screen flex flex-col lg:flex-row">
        <aside class="w-full lg:w-64 lg:shrink-0 lg:min-h-screen bg-on-surface text-surface border-b lg:border-b-0 lg:border-r border-outline-variant flex flex-col">
            <div class="px-gutter-lg py-gutter-lg border-b border-on-surface-variant/50">
                <a href="{{ route('admin.dashboard') }}" class="block font-headline text-title-lg text-surface">Portal Admin</a>
                <p class="mt-gutter-xs font-label text-label-sm text-secondary">Politeknik Pariwisata Banua</p>
            </div>

            <nav aria-label="Navigasi admin" class="flex-1 p-gutter-sm flex flex-wrap lg:flex-col gap-gutter-xs">
                @foreach ($navItems as $item)
                    @if (! $item['admin'] || $user->isAdmin())
                        <a
                            href="{{ route($item['route']) }}"
                            @if (request()->routeIs($item['pattern'])) aria-current="page" @endif
                            class="flex items-center gap-gutter-sm rounded-sm px-gutter-md py-gutter-sm font-label text-label-lg transition-colors duration-state-change ease-state-change {{ request()->routeIs($item['pattern']) ? 'bg-primary text-on-primary' : 'text-surface hover:bg-on-surface-variant/40' }}"
                        >
                            <x-icon :name="$item['icon']" class="text-title-md" />
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endif
                @endforeach
            </nav>

            <div class="p-gutter-md border-t border-on-surface-variant/50 flex items-center justify-between gap-gutter-sm">
                <div class="min-w-0">
                    <p class="font-body text-body-md text-surface truncate">{{ $user->name }}</p>
                    <p class="font-label text-label-sm text-secondary">{{ ucfirst($user->role) }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-gutter-xs rounded-sm border border-secondary px-gutter-sm py-gutter-xs font-label text-label-sm text-surface hover:bg-primary hover:text-on-primary transition-colors duration-state-change ease-state-change">
                        <x-icon name="logout" class="text-body-md" />
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            <header class="hidden lg:flex items-center justify-between gap-gutter-md px-gutter-xl py-gutter-md border-b border-outline-variant bg-surface-container-lowest">
                <div class="flex items-center gap-gutter-sm text-on-surface-variant">
                    <span class="font-label text-label-sm uppercase">Ruang Kerja Editorial</span>
                </div>
                <a href="{{ route('portal.home') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:text-primary-hover transition-colors duration-state-change ease-state-change">
                    <span>Lihat Situs</span>
                    <x-icon name="open_in_new" class="text-title-md" />
                </a>
            </header>

            <main class="flex-1 p-gutter-md md:p-gutter-xl">
                @if (session('status'))
                    <div class="mb-gutter-md rounded-sm border border-success/30 bg-surface-container-lowest px-gutter-md py-gutter-sm font-body text-body-md text-success" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-gutter-md rounded-sm border border-error/30 bg-surface-container-lowest px-gutter-md py-gutter-sm font-body text-body-md text-error" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
