@props(['announcement'])

<li class="p-gutter-md md:p-gutter-lg flex items-start gap-gutter-md hover:bg-surface-container-low transition-colors duration-state-change ease-state-change">
    <div class="bg-secondary text-on-secondary px-gutter-sm md:px-gutter-md py-gutter-sm rounded-sm text-center shrink-0 min-w-14 md:min-w-16">
        <span class="block font-headline text-title-md md:text-title-lg tabular-nums leading-none">{{ $announcement['published_day'] }}</span>
        <span class="block font-label text-label-sm uppercase mt-gutter-xs">
            <span class="md:hidden">{{ $announcement['published_month_short'] }}</span>
            <span class="hidden md:inline">{{ $announcement['published_month_year'] }}</span>
        </span>
    </div>

    <div class="flex flex-col gap-gutter-xs min-w-0">
        <span class="font-label text-label-sm text-primary tabular-nums">{{ $announcement['published_date'] }}</span>
        <a href="{{ route('portal.pengumuman.show', $announcement['slug']) }}" class="font-body text-title-md text-on-surface hover:text-primary transition-colors duration-state-change ease-state-change">{{ $announcement['title'] }}</a>
        @if (! empty($announcement['excerpt']))
            <p class="font-body text-body-md text-on-surface-variant">{{ $announcement['excerpt'] }}</p>
        @endif
    </div>
</li>
