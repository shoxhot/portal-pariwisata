@extends('layouts.public')

@section('title', $paket['title'])
@section('meta_description', $paket['summary'])

@section('content')
    <section class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl pt-section-md pb-section-lg flex flex-col gap-gutter-lg md:gap-gutter-xl">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-sm text-on-surface-variant">
            <a href="{{ route('portal.paket.index') }}" class="font-label text-label-sm hover:text-primary transition-colors duration-state-change ease-state-change">Paket Wisata</a>
            <x-icon name="chevron_right" class="text-body-md" />
            <span class="font-label text-label-sm text-on-surface">{{ $paket['title'] }}</span>
        </nav>

        <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
            <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
                <img src="{{ $paket['cover_image_url'] }}" alt="{{ $paket['cover_alt'] }}" class="w-full h-64 sm:h-80 lg:h-[460px] object-cover rounded-sm border border-outline-variant">

                <div class="flex flex-col gap-gutter-md pt-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm uppercase text-primary">{{ $paket['destination'] }}</span>
                        <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface text-balance">{{ $paket['title'] }}</h1>
                    </div>
                    @foreach ($paket['paragraphs'] as $paragraph)
                        <p class="font-body text-body-lg {{ $loop->first ? 'text-on-surface' : 'text-on-surface-variant' }} text-pretty max-w-prose">{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>

            <aside class="lg:col-span-4 bg-surface-container-lowest border border-outline-variant rounded-sm p-gutter-lg flex flex-col gap-gutter-lg">
                <div class="border-b border-outline-variant pb-gutter-md">
                    <span class="font-label text-label-sm uppercase text-primary">Informasi Paket Edukasi</span>
                    <p class="font-headline text-headline-lg text-on-surface tabular-nums mt-gutter-xs">{{ $paket['price_formatted'] }}</p>
                    <span class="font-body text-body-md text-on-surface-variant">Estimasi kontribusi per peserta</span>
                </div>

                <dl class="flex flex-col gap-gutter-md">
                    <div class="flex items-start gap-gutter-md">
                        <x-icon name="location_on" class="text-primary text-title-lg" />
                        <div>
                            <dt class="font-label text-label-sm uppercase text-on-surface-variant">Destinasi</dt>
                            <dd class="font-body text-title-md text-on-surface">{{ $paket['destination'] }}</dd>
                        </div>
                    </div>
                    <div class="flex items-start gap-gutter-md">
                        <x-icon name="schedule" class="text-primary text-title-lg" />
                        <div>
                            <dt class="font-label text-label-sm uppercase text-on-surface-variant">Durasi</dt>
                            <dd class="font-body text-title-md text-on-surface tabular-nums">{{ $paket['duration_label'] }}</dd>
                        </div>
                    </div>
                    <div class="flex items-start gap-gutter-md">
                        <x-icon name="school" class="text-primary text-title-lg" />
                        <div>
                            <dt class="font-label text-label-sm uppercase text-on-surface-variant">Pendamping Akademik</dt>
                            <dd class="font-body text-title-md text-on-surface">{{ $paket['academic_companion'] }}</dd>
                        </div>
                    </div>
                </dl>

                <div class="bg-surface-container-low border border-outline-variant rounded-sm p-gutter-md flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-lg text-on-surface">Informasi Kunjungan Mitra</span>
                    <p class="font-body text-body-md text-on-surface-variant">Untuk jadwal kunjungan sekolah atau instansi, hubungi Humas Politeknik Pariwisata Banua di <a href="tel:+625114705512" class="text-primary hover:text-primary-hover tabular-nums">(0511) 470-5512</a>.</p>
                </div>
            </aside>
        </section>

        @if (! empty($paket['galleries']))
            <section class="border-t border-outline-variant pt-section-md flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm uppercase text-primary">Dokumentasi Lapangan</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Galeri Foto</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
                    @foreach ($paket['galleries'] as $gallery)
                        <figure class="flex flex-col gap-gutter-xs">
                            <img src="{{ $gallery['image_url'] }}" alt="{{ $gallery['alt'] }}" class="w-full h-56 object-cover rounded-sm border border-outline-variant" loading="lazy">
                            <figcaption class="font-body text-body-md text-on-surface-variant">{{ $gallery['caption'] }}</figcaption>
                        </figure>
                    @endforeach
                </div>
            </section>
        @endif
    </section>
@endsection
