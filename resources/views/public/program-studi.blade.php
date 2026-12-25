@extends('layouts.public')

@section('title', 'Program Studi')

@section('content')
    <section class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl pt-section-md pb-section-md md:pb-section-lg">
        <div class="border-b border-outline-variant pb-gutter-lg md:pb-gutter-xl flex flex-col gap-gutter-sm">
            <span class="font-label text-label-sm uppercase text-primary">Akademik Vokasi</span>
            <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface text-balance">Program Studi</h1>
            <p class="font-body text-body-lg text-on-surface-variant text-pretty max-w-3xl">Pendidikan vokasi pariwisata yang memadukan keterampilan terapan, kearifan lokal, dan kesiapan kerja bersama industri.</p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl pb-section-lg">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
            @foreach ($programs as $program)
                <article class="bg-surface-container-lowest border border-outline-variant rounded-sm overflow-hidden flex flex-col">
                    <img src="{{ $program['image_url'] }}" alt="{{ $program['alt'] }}" class="w-full h-56 object-cover" loading="lazy">
                    <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
                        <div class="flex items-center justify-between gap-gutter-sm">
                            <span class="font-label text-label-sm uppercase text-primary">{{ $program['level'] }}</span>
                            <x-icon :name="$program['icon']" class="text-primary text-title-lg shrink-0" />
                        </div>
                        <h2 class="font-headline text-headline-md text-on-surface">{{ $program['name'] }}</h2>
                        <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $program['description'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
