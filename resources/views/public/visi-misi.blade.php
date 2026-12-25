@extends('layouts.public')

@section('title', 'Visi & Misi')

@section('content')
    <section class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl pt-section-md pb-section-md md:pb-section-lg">
        <div class="border-b border-outline-variant pb-gutter-lg md:pb-gutter-xl flex flex-col gap-gutter-sm">
            <span class="font-label text-label-sm uppercase text-primary">{{ $page['eyebrow'] }}</span>
            <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface text-balance">{{ $page['title'] }}</h1>
            <p class="font-body text-body-lg text-on-surface-variant text-pretty max-w-3xl">{{ $page['intro'] }}</p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl pb-section-lg">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
            <aside class="lg:col-span-4 bg-surface-container-low border border-outline-variant rounded-sm p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-md">
                <div class="flex items-center gap-gutter-sm">
                    <span class="inline-flex items-center justify-center w-10 h-10 bg-primary text-on-primary rounded-sm">
                        <x-icon name="explore" class="text-title-lg" />
                    </span>
                    <span class="font-label text-label-sm uppercase text-primary">Visi</span>
                </div>
                <blockquote class="font-headline text-headline-md md:text-headline-lg text-on-surface text-balance">{{ $page['vision'] }}</blockquote>
            </aside>

            <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm uppercase text-primary">Misi</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Langkah Kampus</h2>
                </div>

                <ol class="flex flex-col gap-gutter-md">
                    @foreach ($page['missions'] as $index => $mission)
                        <li class="bg-surface-container-lowest border border-outline-variant rounded-sm p-gutter-lg flex items-start gap-gutter-md">
                            <span class="font-headline text-title-lg text-primary tabular-nums shrink-0 w-8">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            <p class="font-body text-body-lg text-on-surface text-pretty">{{ $mission }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>
@endsection
