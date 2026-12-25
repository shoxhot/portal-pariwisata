@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
    <section
        class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl pt-gutter-lg md:pt-section-md pb-section-md md:pb-section-lg"
        aria-roledescription="carousel"
        aria-label="Sorotan utama Politeknik Pariwisata Banua"
        x-data="heroSlider(@js($slides))"
        @mouseenter="pause()"
        @mouseleave="resume()"
        @focusin="pause()"
        @focusout="resume()"
    >
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
            <div class="order-2 lg:order-1 lg:col-span-5 flex flex-col gap-gutter-lg">
                <span class="font-label text-label-sm uppercase text-primary">Edisi Kampus &amp; Wisata Edukasi</span>
                <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface text-balance" x-text="slides[active].title">{{ $slides[0]['title'] }}</h1>
                <p class="font-body text-body-lg text-on-surface-variant text-pretty max-w-prose" x-text="slides[active].subtitle">{{ $slides[0]['subtitle'] }}</p>
                <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-sm">
                    <a href="{{ route('portal.paket.index') }}" class="inline-flex items-center justify-center bg-primary text-on-primary hover:bg-primary-hover px-gutter-lg py-3 rounded-sm font-label text-label-lg transition-colors duration-state-change ease-state-change">Jelajahi Paket Wisata</a>
                    <a href="{{ route('portal.program-studi') }}" class="inline-flex items-center justify-center bg-surface-container-lowest text-primary border border-primary hover:bg-surface-container-low px-gutter-lg py-3 rounded-sm font-label text-label-lg transition-colors duration-state-change ease-state-change">Kenali Program Studi</a>
                </div>
            </div>

            <div class="order-1 lg:order-2 lg:col-span-7">
                <figure>
                    <div class="overflow-hidden rounded-sm border border-outline-variant bg-surface-container-low">
                        <img
                            :src="slides[active].image_url"
                            :alt="slides[active].alt"
                            src="{{ $slides[0]['image_url'] }}"
                            alt="{{ $slides[0]['alt'] }}"
                            class="w-full h-64 sm:h-80 lg:h-[520px] object-cover"
                        >
                    </div>
                    <figcaption class="mt-gutter-sm flex flex-wrap items-center justify-between gap-gutter-sm text-on-surface-variant">
                        <span class="font-label text-label-sm" x-text="slides[active].caption">{{ $slides[0]['caption'] }}</span>
                        <div class="flex items-center gap-gutter-sm shrink-0">
                            <span class="font-label text-label-sm tabular-nums" x-text="String(active + 1).padStart(2, '0') + ' / ' + String(count).padStart(2, '0')">01 / {{ str_pad((string) count($slides), 2, '0', STR_PAD_LEFT) }}</span>
                            <div class="flex items-center gap-gutter-xs">
                                <button type="button" @click="prev()" aria-label="Slide sebelumnya" class="inline-flex items-center justify-center w-8 h-8 bg-surface-container-lowest text-on-surface border border-outline-variant hover:border-primary rounded-sm transition-colors duration-state-change ease-state-change">
                                    <x-icon name="chevron_left" class="text-title-md" />
                                </button>
                                <button type="button" @click="next()" aria-label="Slide berikutnya" class="inline-flex items-center justify-center w-8 h-8 bg-surface-container-lowest text-on-surface border border-outline-variant hover:border-primary rounded-sm transition-colors duration-state-change ease-state-change">
                                    <x-icon name="chevron_right" class="text-title-md" />
                                </button>
                            </div>
                        </div>
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    <section class="bg-surface-container-low border-y border-outline-variant py-section-md md:py-section-lg">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
            <div class="lg:col-span-4">
                <img src="{{ $sambutan['image_url'] }}" alt="{{ $sambutan['alt'] }}" class="w-full h-64 sm:h-80 lg:h-[420px] object-cover rounded-sm border border-outline-variant" loading="lazy">
            </div>
            <div class="lg:col-span-7 lg:col-start-6 flex flex-col gap-gutter-lg">
                <span class="font-label text-label-sm uppercase text-primary">{{ $sambutan['eyebrow'] }}</span>
                <blockquote class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface text-balance">"{{ $sambutan['quote'] }}"</blockquote>
                <p class="font-body text-body-lg text-on-surface-variant text-pretty max-w-prose">{{ $sambutan['body'] }}</p>
                <div class="pt-gutter-sm border-t border-outline-variant flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md">
                    <div>
                        <p class="font-body text-title-md text-on-surface">{{ $sambutan['name'] }}</p>
                        <p class="font-body text-body-md text-on-surface-variant">{{ $sambutan['role'] }}</p>
                    </div>
                    <a href="{{ route('portal.visi-misi') }}" class="font-label text-label-lg text-primary hover:text-primary-hover inline-flex items-center gap-gutter-xs transition-colors duration-state-change ease-state-change">
                        <span>Visi &amp; Misi Kampus</span>
                        <x-icon name="arrow_forward" class="text-title-md" />
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl py-section-md md:py-section-lg">
        <x-section-heading
            eyebrow="Kurasi Perjalanan Edukasi"
            title="Paket Wisata Unggulan"
            action-text="Semua Paket Wisata"
            :action-url="route('portal.paket.index')"
            class="mb-gutter-lg md:mb-gutter-xl"
        />

        @if ($featuredPackage)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-stretch">
                <div class="lg:col-span-7">
                    <x-tour-package-card :package="$featuredPackage" variant="featured" />
                </div>
                <div class="lg:col-span-5 flex flex-col gap-gutter-lg">
                    @foreach ($otherPackages as $package)
                        <x-tour-package-card :package="$package" variant="horizontal" />
                    @endforeach
                </div>
            </div>
        @endif
    </section>

    <section class="bg-surface-container-low border-y border-outline-variant py-section-md md:py-section-lg">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl">
            <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-md sm:flex-row sm:items-end sm:justify-between border-b border-outline-variant pb-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm uppercase text-primary">Warta Kampus</span>
                        <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Berita Terbaru</h2>
                    </div>
                    <a href="{{ route('portal.berita.index') }}" class="font-label text-label-lg text-primary hover:text-primary-hover inline-flex items-center gap-gutter-xs shrink-0 transition-colors duration-state-change ease-state-change">
                        <span>Arsip Berita</span>
                        <x-icon name="arrow_forward" class="text-title-md" />
                    </a>
                </div>

                @if ($latestNews->isNotEmpty())
                    <x-news-card :post="$latestNews->first()" variant="featured" />
                    @if ($latestNews->count() > 1)
                        <div class="border-t border-outline-variant">
                            @foreach ($latestNews->slice(1) as $post)
                                <x-news-card :post="$post" variant="compact" />
                            @endforeach
                        </div>
                    @endif
                @endif
            </div>

            <div class="lg:col-span-5 flex flex-col gap-gutter-lg">
                <div class="flex items-end justify-between border-b border-outline-variant pb-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm uppercase text-primary">Papan Informasi</span>
                        <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Pengumuman</h2>
                    </div>
                    <a href="{{ route('portal.pengumuman.index') }}" class="font-label text-label-lg text-primary hover:text-primary-hover transition-colors duration-state-change ease-state-change">Semua</a>
                </div>

                <ul class="bg-surface-container-lowest border border-outline-variant rounded-sm divide-y divide-outline-variant">
                    @foreach ($latestAnnouncements as $announcement)
                        <x-announcement-item :announcement="$announcement" />
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl py-section-md md:py-section-lg">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
            <div class="lg:col-span-6 flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm uppercase text-primary">Akademik Vokasi</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Program Studi</h2>
                </div>

                <div class="grid grid-cols-1 gap-gutter-md">
                    @foreach ($programs as $program)
                        <article class="bg-surface-container-lowest border border-outline-variant rounded-sm p-gutter-lg flex items-start justify-between gap-gutter-md">
                            <div class="flex flex-col gap-gutter-xs">
                                <span class="font-label text-label-sm text-primary">{{ $program['level'] }}</span>
                                <h3 class="font-title text-title-lg text-on-surface">{{ $program['name'] }}</h3>
                                <p class="font-body text-body-md text-on-surface-variant">{{ $program['description'] }}</p>
                            </div>
                            <x-icon :name="$program['icon']" class="text-primary text-headline-md shrink-0" />
                        </article>
                    @endforeach
                </div>

                <a href="{{ route('portal.program-studi') }}" class="inline-flex items-center gap-gutter-xs self-start font-label text-label-lg text-primary hover:text-primary-hover transition-colors duration-state-change ease-state-change">
                    <span>Lihat Semua Program Studi</span>
                    <x-icon name="arrow_forward" class="text-title-md" />
                </a>
            </div>

            <div class="lg:col-span-6 flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm uppercase text-primary">Lingkungan Belajar</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Fasilitas Kampus</h2>
                </div>

                @if ($featuredFacility)
                    <article class="bg-surface-container-lowest border border-outline-variant rounded-sm overflow-hidden">
                        <img src="{{ $featuredFacility['image_url'] }}" alt="{{ $featuredFacility['alt'] }}" class="w-full h-56 md:h-72 object-cover" loading="lazy">
                        <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                            <h3 class="font-title text-title-lg text-on-surface">{{ $featuredFacility['name'] }}</h3>
                            <p class="font-body text-body-md text-on-surface-variant">{{ $featuredFacility['description'] }}</p>
                        </div>
                    </article>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    @foreach ($otherFacilities as $facility)
                        <article class="bg-surface-container-lowest border border-outline-variant rounded-sm p-gutter-md flex flex-col gap-gutter-xs">
                            <h3 class="font-title text-title-md text-on-surface">{{ $facility['name'] }}</h3>
                            <p class="font-body text-body-md text-on-surface-variant">{{ $facility['description'] }}</p>
                        </article>
                    @endforeach
                </div>

                <a href="{{ route('portal.fasilitas') }}" class="inline-flex items-center gap-gutter-xs self-start font-label text-label-lg text-primary hover:text-primary-hover transition-colors duration-state-change ease-state-change">
                    <span>Lihat Semua Fasilitas</span>
                    <x-icon name="arrow_forward" class="text-title-md" />
                </a>
            </div>
        </div>
    </section>
@endsection
