<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin — Politeknik Pariwisata Banua</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface text-on-surface font-body antialiased">
    <main class="min-h-screen grid grid-cols-1 lg:grid-cols-2">
        <section class="hidden lg:block relative bg-on-surface overflow-hidden">
            <img src="{{ asset('images/hero_banua_river.jpg') }}" alt="Pasar Terapung Lok Baintan" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-on-surface/65"></div>
            <div class="relative z-10 h-full p-gutter-xl flex flex-col justify-between text-surface">
                <span class="font-label text-label-sm uppercase text-secondary">Portal Resmi Kampus</span>
                <div class="max-w-lg">
                    <h2 class="font-headline text-headline-lg text-surface text-balance">Merawat pesona sungai dan budaya Banua melalui pendidikan vokasi pariwisata.</h2>
                    <p class="mt-gutter-md font-body text-body-lg text-surface/80">Politeknik Pariwisata Banua — ruang kelola informasi, berita, pengumuman, dan paket wisata edukasi.</p>
                </div>
            </div>
        </section>

        <section class="flex items-center justify-center px-gutter-md py-section-md">
            <div class="w-full max-w-md">
                <div class="mb-gutter-lg">
                    <span class="font-label text-label-sm uppercase text-primary">Portal Admin</span>
                    <h1 class="mt-gutter-xs font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Masuk ke Dashboard</h1>
                    <p class="mt-gutter-xs font-body text-body-md text-on-surface-variant">Kelola konten portal menggunakan akun admin atau editor.</p>
                </div>

                <div class="bg-surface-container-lowest border border-outline-variant rounded-sm p-gutter-lg md:p-gutter-xl">
                    @if (session('status'))
                        <div class="mb-gutter-md rounded-sm bg-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md text-success" role="status">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}" class="space-y-gutter-md">
                        @csrf

                        <div>
                            <label for="email" class="block font-label text-label-lg text-on-surface mb-gutter-xs">Email</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                class="w-full rounded-sm border border-outline-variant bg-surface-container-lowest px-gutter-md py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
                            >
                            @error('email')
                                <p class="mt-gutter-xs font-body text-body-md text-error" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block font-label text-label-lg text-on-surface mb-gutter-xs">Password</label>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="current-password"
                                class="w-full rounded-sm border border-outline-variant bg-surface-container-lowest px-gutter-md py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
                            >
                        </div>

                        <label class="inline-flex items-center gap-gutter-sm font-body text-body-md text-on-surface-variant">
                            <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="rounded-sm border-outline-variant text-primary focus:ring-primary">
                            Ingat saya
                        </label>

                        <button
                            type="submit"
                            class="inline-flex w-full items-center justify-center gap-gutter-sm bg-primary text-on-primary hover:bg-primary-hover px-gutter-lg py-3 rounded-sm font-label text-label-lg transition-colors duration-state-change ease-state-change"
                        >
                            <span>Masuk ke Dashboard</span>
                            <x-icon name="arrow_forward" class="text-title-md" />
                        </button>
                    </form>
                </div>

                <p class="mt-gutter-lg text-center">
                    <a href="{{ route('portal.home') }}" class="font-label text-label-lg text-primary hover:text-primary-hover">Kembali ke halaman publik</a>
                </p>
            </div>
        </section>
    </main>
</body>
</html>
