@props([
    'eyebrow' => null,
    'title',
    'actionText' => null,
    'actionUrl' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-gutter-md sm:flex-row sm:items-end sm:justify-between border-b border-outline-variant pb-gutter-md md:pb-gutter-lg']) }}>
    <div class="flex flex-col gap-gutter-xs">
        @if ($eyebrow)
            <span class="font-label text-label-sm uppercase text-primary">{{ $eyebrow }}</span>
        @endif
        <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface text-balance">{{ $title }}</h2>
    </div>

    @if ($actionText && $actionUrl)
        <a href="{{ $actionUrl }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:text-primary-hover transition-colors duration-state-change ease-state-change shrink-0">
            <span>{{ $actionText }}</span>
            <x-icon name="arrow_forward" class="text-title-md" />
        </a>
    @endif
</div>
