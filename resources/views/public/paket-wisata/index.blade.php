@extends('layouts.public')

@section('title', 'Paket Wisata')

@section('content')
    <section class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl pt-section-md pb-gutter-xl">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-end border-b border-outline-variant pb-gutter-lg md:pb-gutter-xl">
            <div class="lg:col-span-7 flex flex-col gap-gutter-sm">
                <span class="font-label text-label-sm uppercase text-primary">Etalase Wisata Edukasi</span>
                <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface text-balance">Paket Wisata Banua</h1>
                <p class="font-body text-body-lg text-on-surface-variant text-pretty max-w-prose">Rangkaian perjalanan edukatif untuk sekolah, perguruan tinggi, dan mitra institusi yang dikurasi langsung oleh dosen dan mahasiswa.</p>
            </div>
            <div class="lg:col-span-5 flex justify-start lg:justify-end">
                <form action="{{ route('portal.paket.index') }}" method="GET" role="search" class="w-full max-w-xs relative flex items-center">
                    <label for="paket-search" class="sr-only">Cari destinasi atau paket</label>
                    <x-icon name="search" class="absolute left-3 text-on-surface-variant text-title-md pointer-events-none" />
                    <input id="paket-search" type="search" name="q" value="{{ $search }}" placeholder="Cari destinasi atau paket..." class="w-full bg-surface-container-lowest border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-sm pl-10 pr-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant">
                    <button type="submit" class="sr-only">Cari</button>
                </form>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl pb-section-lg flex flex-col gap-gutter-xl">
        @if ($paket->total() === 0)
            <div class="bg-surface-container-lowest border border-outline-variant rounded-sm p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-sm items-start">
                <h2 class="font-headline text-headline-md text-on-surface">Paket wisata tidak ditemukan</h2>
                <p class="font-body text-body-md text-on-surface-variant">Tidak ada paket wisata yang cocok dengan kata kunci "{{ $search }}". Coba gunakan kata kunci lain atau lihat semua paket wisata.</p>
                <a href="{{ route('portal.paket.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:text-primary-hover transition-colors duration-state-change ease-state-change">
                    <span>Lihat Semua Paket Wisata</span>
                    <x-icon name="arrow_forward" class="text-title-md" />
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
                @foreach ($paket as $package)
                    <x-tour-package-card :package="$package" variant="grid" />
                @endforeach
            </div>

            {{ $paket->links('pagination.portal', ['entity' => 'paket wisata']) }}
        @endif
    </section>
@endsection
