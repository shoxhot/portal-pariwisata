<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin — Politeknik Pariwisata Banua</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface text-on-surface font-body antialiased">
    <main class="min-h-screen flex items-center justify-center px-gutter-md py-section-md">
        <div class="w-full max-w-md">
            <a href="{{ route('portal.home') }}" class="flex items-center justify-center gap-gutter-sm text-primary mb-gutter-lg">
                <span class="font-headline text-headline-md">Politeknik Pariwisata Banua</span>
            </a>

            <div class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-lg md:p-gutter-xl shadow-sm">
                <h1 class="font-headline text-headline-md text-on-surface">Masuk Portal Admin</h1>
                <p class="font-body text-body-md text-on-surface-variant mt-gutter-xs">Kelola konten portal kampus menggunakan akun admin atau editor.</p>

                @if (session('status'))
                    <div class="mt-gutter-md rounded-sm bg-surface-container-low px-gutter-md py-gutter-sm text-body-md text-success" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="mt-gutter-lg space-y-gutter-md">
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
                            class="w-full rounded-sm border border-outline-variant bg-surface-container-lowest px-gutter-md py-gutter-sm font-body text-body-md text-on-surface focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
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
                            class="w-full rounded-sm border border-outline-variant bg-surface-container-lowest px-gutter-md py-gutter-sm font-body text-body-md text-on-surface focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
                        >
                    </div>

                    <label class="inline-flex items-center gap-gutter-sm font-body text-body-md text-on-surface-variant">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="rounded-sm border-outline-variant text-primary focus:ring-primary">
                        Ingat saya
                    </label>

                    <button
                        type="submit"
                        class="w-full rounded-sm bg-primary px-gutter-md py-gutter-sm font-label text-label-lg text-on-primary transition-colors duration-state-change ease-state-change hover:bg-primary-hover"
                    >
                        Masuk
                    </button>
                </form>
            </div>

            <p class="text-center mt-gutter-lg">
                <a href="{{ route('portal.home') }}" class="font-label text-label-lg text-primary hover:text-primary-hover">Kembali ke halaman publik</a>
            </p>
        </div>
    </main>
</body>
</html>
