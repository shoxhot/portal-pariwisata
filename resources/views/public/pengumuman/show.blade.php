@extends('layouts.public')

@section('title', $pengumuman['title'])
@section('meta_description', $pengumuman['excerpt'])

@section('content')
    <section class="max-w-3xl mx-auto px-gutter-md md:px-gutter-xl pt-section-md pb-section-lg flex flex-col gap-gutter-lg">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-sm text-on-surface-variant">
            <a href="{{ route('portal.pengumuman.index') }}" class="font-label text-label-sm hover:text-primary transition-colors duration-state-change ease-state-change">Pengumuman</a>
            <x-icon name="chevron_right" class="text-body-md" />
            <span class="font-label text-label-sm text-on-surface">Detail Pengumuman</span>
        </nav>

        <article class="flex flex-col gap-gutter-lg">
            <header class="flex flex-col gap-gutter-md">
                <div class="flex flex-wrap items-center gap-gutter-md">
                    <div class="bg-secondary text-on-secondary px-gutter-md py-gutter-sm rounded-sm text-center shrink-0 min-w-16">
                        <span class="block font-headline text-title-lg tabular-nums leading-none">{{ $pengumuman['published_day'] }}</span>
                        <span class="block font-label text-label-sm uppercase mt-gutter-xs">{{ $pengumuman['published_month_year'] }}</span>
                    </div>
                    <div class="flex flex-col items-start gap-gutter-xs">
                        <span class="font-label text-label-sm uppercase bg-secondary text-on-secondary px-gutter-sm py-gutter-xs rounded-sm">{{ $pengumuman['category'] }}</span>
                        <span class="font-label text-label-sm text-on-surface-variant tabular-nums">{{ $pengumuman['published_date'] }} • {{ $pengumuman['author'] }}</span>
                    </div>
                </div>
                <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface text-balance">{{ $pengumuman['title'] }}</h1>
            </header>

            <div class="max-w-prose flex flex-col gap-gutter-md">
                @foreach ($pengumuman['paragraphs'] as $paragraph)
                    <p class="font-body text-body-lg {{ $loop->first ? 'text-on-surface' : 'text-on-surface-variant' }} text-pretty">{{ $paragraph }}</p>
                @endforeach
            </div>

            <div class="border-t border-outline-variant pt-gutter-md">
                <a href="{{ route('portal.pengumuman.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:text-primary-hover transition-colors duration-state-change ease-state-change">
                    <x-icon name="arrow_back" class="text-title-md" />
                    <span>Kembali ke Daftar Pengumuman</span>
                </a>
            </div>
        </article>
    </section>
@endsection
