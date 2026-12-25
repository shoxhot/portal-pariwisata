@if ($paginator->total() > 0)
    <nav aria-label="Paginasi {{ $entity ?? 'konten' }}" class="pt-gutter-lg border-t border-outline-variant flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md">
        <span class="font-body text-body-md text-on-surface-variant tabular-nums">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} {{ $entity ?? 'item' }}
        </span>

        @if ($paginator->hasPages())
            <div class="flex items-center gap-gutter-xs">
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" class="inline-flex items-center justify-center w-10 h-10 bg-surface-container-low text-on-surface-variant border border-outline-variant rounded-sm opacity-50 cursor-not-allowed">
                        <x-icon name="chevron_left" class="text-title-md" />
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya" class="inline-flex items-center justify-center w-10 h-10 bg-surface-container-lowest text-on-surface border border-outline-variant hover:border-primary rounded-sm transition-colors duration-state-change ease-state-change">
                        <x-icon name="chevron_left" class="text-title-md" />
                    </a>
                @endif

                @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="inline-flex items-center justify-center w-10 h-10 bg-primary text-on-primary rounded-sm font-label text-label-lg tabular-nums">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="inline-flex items-center justify-center w-10 h-10 bg-surface-container-lowest text-on-surface border border-outline-variant hover:border-primary rounded-sm font-label text-label-lg tabular-nums transition-colors duration-state-change ease-state-change">{{ $page }}</a>
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya" class="inline-flex items-center justify-center w-10 h-10 bg-surface-container-lowest text-on-surface border border-outline-variant hover:border-primary rounded-sm transition-colors duration-state-change ease-state-change">
                        <x-icon name="chevron_right" class="text-title-md" />
                    </a>
                @else
                    <span aria-disabled="true" class="inline-flex items-center justify-center w-10 h-10 bg-surface-container-low text-on-surface-variant border border-outline-variant rounded-sm opacity-50 cursor-not-allowed">
                        <x-icon name="chevron_right" class="text-title-md" />
                    </span>
                @endif
            </div>
        @endif
    </nav>
@endif
