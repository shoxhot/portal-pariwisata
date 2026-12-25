@extends('layouts.public')

@section('title', 'Fasilitas')

@section('content')
    <section class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl pt-section-md pb-section-md md:pb-section-lg">
        <div class="border-b border-outline-variant pb-gutter-lg md:pb-gutter-xl flex flex-col gap-gutter-sm">
            <span class="font-label text-label-sm uppercase text-primary">Lingkungan Belajar</span>
            <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface text-balance">Fasilitas Kampus</h1>
            <p class="font-body text-body-lg text-on-surface-variant text-pretty max-w-3xl">Sarana praktik terapan yang dirancang menyerupai lingkungan kerja industri untuk memperkuat pengalaman belajar mahasiswa.</p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl pb-section-lg">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
            @foreach ($facilities as $facility)
                <article class="bg-surface-container-lowest border border-outline-variant rounded-sm overflow-hidden flex flex-col">
                    <img src="{{ $facility['image_url'] }}" alt="{{ $facility['alt'] }}" class="w-full h-60 object-cover" loading="lazy">
                    <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
                        <h2 class="font-headline text-headline-md text-on-surface">{{ $facility['name'] }}</h2>
                        <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $facility['description'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
