@props(['package', 'variant' => 'grid'])

@php
    $url = route('portal.paket.show', $package['slug']);
@endphp

@if ($variant === 'featured')
    <article class="bg-surface-container-lowest border border-outline-variant rounded-sm overflow-hidden flex flex-col justify-between h-full">
        <div>
            <img src="{{ $package['cover_image_url'] }}" alt="{{ $package['cover_alt'] }}" class="w-full h-64 md:h-96 object-cover" loading="lazy">
            <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                    <span class="font-label text-label-sm uppercase text-primary">{{ $package['destination'] }}</span>
                    <span class="font-label text-label-sm text-on-surface-variant tabular-nums">{{ $package['duration_label'] }}</span>
                </div>
                <h3 class="font-headline text-headline-md text-on-surface text-balance">
                    <a href="{{ $url }}" class="hover:text-primary transition-colors duration-state-change ease-state-change">{{ $package['title'] }}</a>
                </h3>
                <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $package['summary'] }}</p>
            </div>
        </div>
        <footer class="px-gutter-lg py-gutter-md border-t border-outline-variant flex items-center justify-between gap-gutter-md">
            <span class="font-title text-title-lg text-on-surface tabular-nums">{{ $package['price_formatted'] }}</span>
            <a href="{{ $url }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:text-primary-hover transition-colors duration-state-change ease-state-change">
                <span>Baca Detail Paket</span>
                <x-icon name="arrow_forward" class="text-title-md" />
            </a>
        </footer>
    </article>
@elseif ($variant === 'horizontal')
    <article class="flex-1 bg-surface-container-lowest border border-outline-variant rounded-sm overflow-hidden flex">
        <img src="{{ $package['cover_image_url'] }}" alt="{{ $package['cover_alt'] }}" class="w-24 sm:w-32 lg:w-40 object-cover shrink-0" loading="lazy">
        <div class="p-gutter-sm sm:p-gutter-md flex flex-col justify-between gap-gutter-xs flex-1 min-w-0">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm uppercase text-primary">{{ $package['destination'] }} • {{ $package['duration_label'] }}</span>
                <h3 class="font-headline text-title-md text-on-surface">
                    <a href="{{ $url }}" class="hover:text-primary transition-colors duration-state-change ease-state-change">{{ $package['title'] }}</a>
                </h3>
                <p class="hidden sm:block font-body text-body-md text-on-surface-variant">{{ $package['summary'] }}</p>
            </div>
            <div class="pt-gutter-sm border-t border-outline-variant flex items-center justify-between gap-gutter-sm">
                <span class="font-body text-body-md sm:text-title-md text-on-surface tabular-nums">{{ $package['price_formatted'] }}</span>
                <a href="{{ $url }}" class="font-label text-label-sm sm:text-label-lg text-primary hover:text-primary-hover transition-colors duration-state-change ease-state-change">Detail</a>
            </div>
        </div>
    </article>
@else
    <article class="bg-surface-container-lowest border border-outline-variant rounded-sm overflow-hidden flex flex-col justify-between h-full">
        <div>
            <img src="{{ $package['cover_image_url'] }}" alt="{{ $package['cover_alt'] }}" class="w-full h-60 object-cover" loading="lazy">
            <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                    <span class="font-label text-label-sm uppercase text-primary">{{ $package['destination'] }}</span>
                    <span class="font-label text-label-sm text-on-surface-variant tabular-nums">{{ $package['duration_label'] }}</span>
                </div>
                <h2 class="font-headline text-headline-md text-on-surface text-balance">
                    <a href="{{ $url }}" class="hover:text-primary transition-colors duration-state-change ease-state-change">{{ $package['title'] }}</a>
                </h2>
                <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $package['summary'] }}</p>
            </div>
        </div>
        <footer class="px-gutter-lg py-gutter-md border-t border-outline-variant flex items-center justify-between gap-gutter-md">
            <span class="font-body text-title-md text-on-surface tabular-nums">{{ $package['price_formatted'] }}</span>
            <a href="{{ $url }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:text-primary-hover transition-colors duration-state-change ease-state-change">
                <span>Detail</span>
                <x-icon name="arrow_forward" class="text-title-md" />
            </a>
        </footer>
    </article>
@endif
