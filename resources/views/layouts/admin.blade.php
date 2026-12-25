<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — Politeknik Pariwisata Banua</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface text-on-surface font-body antialiased">
    <div class="min-h-screen flex flex-col">
        <header class="bg-primary text-on-primary">
            <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl py-gutter-md flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between gap-gutter-md">
                    <a href="{{ route('admin.dashboard') }}" class="font-headline text-title-md md:text-title-lg">Portal Admin</a>

                    <div class="flex items-center gap-gutter-md">
                        <div class="text-right">
                            <p class="font-label text-label-lg leading-tight">{{ auth()->user()->name }}</p>
                            <p class="font-body text-label-sm text-secondary">{{ ucfirst(auth()->user()->role) }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-sm bg-surface-container-lowest px-gutter-md py-gutter-xs font-label text-label-sm text-primary hover:bg-secondary hover:text-on-secondary transition-colors duration-state-change ease-state-change">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>

                <nav aria-label="Navigasi admin" class="flex flex-wrap items-center gap-gutter-sm md:gap-gutter-lg">
                    <a href="{{ route('admin.dashboard') }}" class="font-label text-label-lg border-b-2 pb-1 {{ request()->routeIs('admin.dashboard') ? 'border-secondary' : 'border-transparent hover:border-secondary' }}">Dashboard</a>
                    <a href="{{ route('admin.posts.index', ['type' => 'berita']) }}" class="font-label text-label-lg border-b-2 pb-1 {{ request()->routeIs('admin.posts.*') && request('type') === 'berita' ? 'border-secondary' : 'border-transparent hover:border-secondary' }}">Berita</a>
                    <a href="{{ route('admin.posts.index', ['type' => 'pengumuman']) }}" class="font-label text-label-lg border-b-2 pb-1 {{ request()->routeIs('admin.posts.*') && request('type') === 'pengumuman' ? 'border-secondary' : 'border-transparent hover:border-secondary' }}">Pengumuman</a>
                    @can('viewAny', App\Models\User::class)
                        <a href="{{ route('admin.users.index') }}" class="font-label text-label-lg border-b-2 pb-1 {{ request()->routeIs('admin.users.*') ? 'border-secondary' : 'border-transparent hover:border-secondary' }}">Pengguna</a>
                    @endcan
                    <a href="{{ route('portal.home') }}" class="font-label text-label-lg text-secondary hover:text-on-primary">Lihat Situs</a>
                </nav>
            </div>
        </header>

        <main class="flex-1">
            <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl py-section-md">
                @if (session('status'))
                    <div class="mb-gutter-md rounded-sm border border-success/30 bg-surface-container-lowest px-gutter-md py-gutter-sm text-body-md text-success" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
