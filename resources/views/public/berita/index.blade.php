@extends('layouts.public')

@section('title', 'Berita')

@section('content')
    <section class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl pt-section-md pb-gutter-xl">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-end border-b border-outline-variant pb-gutter-lg md:pb-gutter-xl">
            <div class="lg:col-span-7 flex flex-col gap-gutter-sm">
                <span class="font-label text-label-sm uppercase text-primary">Warta &amp; Jurnal Kampus</span>
                <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface text-balance">Berita Terkini</h1>
            </div>
            <div class="lg:col-span-5 flex justify-start lg:justify-end">
                <form action="{{ route('portal.berita.index') }}" method="GET" role="search" class="w-full max-w-xs relative flex items-center">
                    <label for="berita-search" class="sr-only">Cari berita kampus</label>
                    <x-icon name="search" class="absolute left-3 text-on-surface-variant text-title-md pointer-events-none" />
                    <input id="berita-search" type="search" name="q" value="{{ $search }}" placeholder="Cari berita kampus..." class="w-full bg-surface-container-lowest border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-sm pl-10 pr-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant">
                    <button type="submit" class="sr-only">Cari</button>
                </form>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl pb-section-lg flex flex-col gap-gutter-lg md:gap-gutter-xl">
        @if ($berita->total() === 0)
            <div class="bg-surface-container-lowest border border-outline-variant rounded-sm p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-sm items-start">
                <h2 class="font-headline text-headline-md text-on-surface">Berita tidak ditemukan</h2>
                <p class="font-body text-body-md text-on-surface-variant">Tidak ada berita yang cocok dengan kata kunci "{{ $search }}". Coba gunakan kata kunci lain atau lihat semua berita.</p>
                <a href="{{ route('portal.berita.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:text-primary-hover transition-colors duration-state-change ease-state-change">
                    <span>Lihat Semua Berita</span>
                    <x-icon name="arrow_forward" class="text-title-md" />
                </a>
            </div>
        @else
            @php
                $items = $berita->getCollection();
                $featured = $items->first();
                $others = $items->slice(1);
            @endphp

            <x-news-card :post="$featured" variant="horizontal" />

            @if ($others->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
                    @foreach ($others as $post)
                        <x-news-card :post="$post" variant="grid" />
                    @endforeach
                </div>
            @endif

            {{ $berita->links('pagination.portal', ['entity' => 'berita']) }}
        @endif
    </section>
@endsection
