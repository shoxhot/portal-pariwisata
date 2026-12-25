@extends('layouts.public')

@section('title', 'Pengumuman')

@section('content')
    <section class="max-w-5xl mx-auto px-gutter-md md:px-gutter-xl pt-section-md pb-gutter-xl">
        <div class="border-b border-outline-variant pb-gutter-lg md:pb-gutter-xl flex flex-col gap-gutter-sm">
            <span class="font-label text-label-sm uppercase text-primary">Papan Informasi</span>
            <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface text-balance">Pengumuman</h1>
            <p class="font-body text-body-lg text-on-surface-variant text-pretty max-w-2xl">Informasi akademik, kemahasiswaan, dan layanan kampus terbaru untuk sivitas akademika dan mitra.</p>
        </div>
    </section>

    <section class="max-w-5xl mx-auto px-gutter-md md:px-gutter-xl pb-section-lg flex flex-col gap-gutter-lg">
        @if ($pengumuman->total() === 0)
            <div class="bg-surface-container-lowest border border-outline-variant rounded-sm p-gutter-lg md:p-gutter-xl">
                <h2 class="font-headline text-headline-md text-on-surface">Belum ada pengumuman</h2>
                <p class="font-body text-body-md text-on-surface-variant mt-gutter-xs">Pengumuman terbaru akan tampil di halaman ini.</p>
            </div>
        @else
            <ul class="bg-surface-container-lowest border border-outline-variant rounded-sm divide-y divide-outline-variant">
                @foreach ($pengumuman as $item)
                    <x-announcement-item :announcement="$item" />
                @endforeach
            </ul>

            {{ $pengumuman->links('pagination.portal', ['entity' => 'pengumuman']) }}
        @endif
    </section>
@endsection
