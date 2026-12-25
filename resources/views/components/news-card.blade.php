@props(['post', 'variant' => 'grid'])

@php
    $url = route('portal.berita.show', $post['slug']);
    $imageUrl = $post['image_url'];
    $imageAlt = $post['image_alt'] ?? $post['title'];
@endphp

@if ($variant === 'featured')
    <article class="bg-surface-container-lowest border border-outline-variant rounded-sm overflow-hidden flex flex-col">
        <img src="{{ $imageUrl }}" alt="{{ $imageAlt }}" class="w-full h-56 md:h-64 object-cover" loading="lazy">
        <div class="p-gutter-lg flex flex-col gap-gutter-sm">
            <div class="flex flex-wrap items-center gap-gutter-sm">
                <span class="font-label text-label-sm uppercase text-primary">{{ $post['category'] }}</span>
                <span class="text-outline-variant" aria-hidden="true">•</span>
                <span class="font-label text-label-sm text-on-surface-variant tabular-nums">{{ $post['published_date'] }}</span>
            </div>
            <h3 class="font-headline text-headline-md text-on-surface text-balance">
                <a href="{{ $url }}" class="hover:text-primary transition-colors duration-state-change ease-state-change">{{ $post['title'] }}</a>
            </h3>
            <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $post['excerpt'] }}</p>
            <a href="{{ $url }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:text-primary-hover transition-colors duration-state-change ease-state-change pt-gutter-xs">
                <span>Baca Artikel</span>
                <x-icon name="arrow_forward" class="text-title-md" />
            </a>
        </div>
    </article>
@elseif ($variant === 'horizontal')
    <article class="grid grid-cols-1 lg:grid-cols-12 bg-surface-container-lowest border border-outline-variant rounded-sm overflow-hidden items-center">
        <img src="{{ $imageUrl }}" alt="{{ $imageAlt }}" class="lg:col-span-7 w-full h-64 lg:h-96 object-cover" loading="lazy">
        <div class="lg:col-span-5 p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
            <span class="font-label text-label-sm uppercase text-primary">{{ $post['published_date'] }} • {{ $post['category'] }}</span>
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface text-balance">
                <a href="{{ $url }}" class="hover:text-primary transition-colors duration-state-change ease-state-change">{{ $post['title'] }}</a>
            </h2>
            <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $post['excerpt'] }}</p>
            <a href="{{ $url }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:text-primary-hover transition-colors duration-state-change ease-state-change pt-gutter-sm">
                <span>Baca Artikel Lengkap</span>
                <x-icon name="arrow_forward" class="text-title-md" />
            </a>
        </div>
    </article>
@elseif ($variant === 'compact')
    <article class="border-b border-outline-variant last:border-b-0">
        <a href="{{ $url }}" class="group flex items-start gap-gutter-md py-gutter-md">
            <img src="{{ $imageUrl }}" alt="{{ $imageAlt }}" class="w-24 h-20 md:w-28 md:h-24 object-cover rounded-sm border border-outline-variant shrink-0" loading="lazy">
            <div class="flex flex-col gap-gutter-xs min-w-0">
                <span class="font-label text-label-sm text-primary tabular-nums">{{ $post['published_date'] }}</span>
                <h3 class="font-headline text-title-md text-on-surface group-hover:text-primary transition-colors duration-state-change ease-state-change">{{ $post['title'] }}</h3>
            </div>
        </a>
    </article>
@else
    <a href="{{ $url }}" class="group bg-surface-container-lowest border border-outline-variant hover:border-primary rounded-sm overflow-hidden flex flex-col justify-between h-full transition-colors duration-state-change ease-state-change">
        <div>
            <img src="{{ $imageUrl }}" alt="{{ $imageAlt }}" class="w-full h-56 md:h-60 object-cover" loading="lazy">
            <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    <span class="font-label text-label-sm text-primary tabular-nums">{{ $post['published_date'] }}</span>
                    <span class="font-label text-label-sm uppercase text-on-surface-variant">{{ $post['category'] }}</span>
                </div>
                <h3 class="font-headline text-headline-md text-on-surface group-hover:text-primary transition-colors duration-state-change ease-state-change">{{ $post['title'] }}</h3>
                <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $post['excerpt'] }}</p>
            </div>
        </div>
        <div class="px-gutter-lg py-gutter-md border-t border-outline-variant flex items-center justify-between gap-gutter-md">
            <span class="font-label text-label-lg text-primary inline-flex items-center gap-gutter-xs">
                Baca Selengkapnya
                <x-icon name="arrow_forward" class="text-title-md" />
            </span>
            <span class="font-label text-label-sm text-on-surface-variant">{{ $post['author'] }}</span>
        </div>
    </a>
@endif
