@extends('layouts.public')

@section('title', $berita['title'])
@section('meta_description', $berita['excerpt'])

@section('content')
    <section class="max-w-5xl mx-auto px-gutter-md md:px-gutter-xl pt-section-md pb-section-lg flex flex-col gap-gutter-lg">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-sm text-on-surface-variant">
            <a href="{{ route('portal.berita.index') }}" class="font-label text-label-sm hover:text-primary transition-colors duration-state-change ease-state-change">Berita</a>
            <x-icon name="chevron_right" class="text-body-md" />
            <span class="font-label text-label-sm text-on-surface">Detail Artikel</span>
        </nav>

        <article class="flex flex-col gap-gutter-lg">
            <header class="flex flex-col gap-gutter-md">
                <div class="flex flex-wrap items-center gap-gutter-md">
                    <span class="font-label text-label-sm uppercase bg-secondary text-on-secondary px-gutter-sm py-gutter-xs rounded-sm">{{ $berita['category'] }}</span>
                    <span class="font-label text-label-sm text-on-surface-variant tabular-nums">{{ $berita['published_date'] }} • {{ $berita['author'] }}</span>
                </div>
                <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface text-balance">{{ $berita['title'] }}</h1>
            </header>

            <figure class="flex flex-col gap-gutter-xs">
                <img src="{{ $berita['image_url'] }}" alt="{{ $berita['image_alt'] }}" class="w-full h-64 sm:h-80 md:h-[440px] object-cover rounded-sm border border-outline-variant">
                <figcaption class="font-body text-body-md text-on-surface-variant">{{ $berita['image_caption'] }}</figcaption>
            </figure>

            <div class="max-w-prose flex flex-col gap-gutter-md pt-gutter-md">
                @foreach ($berita['paragraphs'] as $paragraph)
                    <p class="font-body text-body-lg {{ $loop->first ? 'text-on-surface' : 'text-on-surface-variant' }} text-pretty">{{ $paragraph }}</p>
                @endforeach
            </div>
        </article>
    </section>
@endsection
