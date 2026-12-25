@extends('layouts.admin')

@php
    $title = match ($type) {
        'berita' => 'Kelola Berita',
        'pengumuman' => 'Kelola Pengumuman',
        default => 'Berita & Pengumuman',
    };
    $indexRoute = $routePrefix ? route($routePrefix.'.index') : route('admin.posts.index');
@endphp

@section('title', $title)

@section('content')
    <div class="flex flex-col gap-gutter-md md:flex-row md:items-end md:justify-between mb-gutter-lg">
        <div>
            <span class="font-label text-label-sm uppercase text-primary">Manajemen Konten</span>
            <h1 class="mt-gutter-xs font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">{{ $title }}</h1>
            <p class="mt-gutter-xs font-body text-body-md text-on-surface-variant">Kelola artikel berita dan pengumuman kampus.</p>
        </div>

        <div class="flex flex-wrap gap-gutter-sm">
            @if ($routePrefix)
                <a href="{{ route($routePrefix.'.create') }}" class="inline-flex items-center gap-gutter-sm bg-primary text-on-primary hover:bg-primary-hover px-gutter-lg py-2.5 rounded-sm font-label text-label-lg transition-colors duration-state-change ease-state-change">
                    <x-icon name="add" class="text-title-md" />
                    <span>Tambah {{ $type === 'berita' ? 'Berita' : 'Pengumuman' }}</span>
                </a>
            @else
                <a href="{{ route('admin.berita.create') }}" class="inline-flex items-center gap-gutter-sm bg-primary text-on-primary hover:bg-primary-hover px-gutter-lg py-2.5 rounded-sm font-label text-label-lg transition-colors duration-state-change ease-state-change">
                    <x-icon name="add" class="text-title-md" />
                    <span>Tambah Berita</span>
                </a>
                <a href="{{ route('admin.pengumuman.create') }}" class="inline-flex items-center gap-gutter-sm bg-surface-container-lowest text-primary border border-primary hover:bg-surface-container-low px-gutter-lg py-2.5 rounded-sm font-label text-label-lg transition-colors duration-state-change ease-state-change">
                    <x-icon name="add" class="text-title-md" />
                    <span>Tambah Pengumuman</span>
                </a>
            @endif
        </div>
    </div>

    <form action="{{ $indexRoute }}" method="GET" role="search" class="mb-gutter-md flex flex-col sm:flex-row gap-gutter-sm">
        @if ($type && ! $routePrefix)
            <input type="hidden" name="type" value="{{ $type }}">
        @endif
        <label for="post-search" class="sr-only">Cari konten</label>
        <input id="post-search" type="search" name="q" value="{{ $search }}" placeholder="Cari judul, kategori, penulis..." class="w-full max-w-md bg-surface-container-lowest border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-sm px-gutter-md py-2.5 font-body text-body-md text-on-surface">
        <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm bg-surface-container-lowest text-primary border border-primary hover:bg-surface-container-low px-gutter-lg py-2.5 rounded-sm font-label text-label-lg transition-colors duration-state-change ease-state-change">
            <x-icon name="search" class="text-title-md" />
            <span>Cari</span>
        </button>
    </form>

    <div class="bg-surface-container-lowest border border-outline-variant rounded-sm overflow-x-auto">
        <table class="min-w-full text-left">
            <thead class="bg-surface-container-low border-b border-outline-variant">
                <tr>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Judul</th>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Jenis</th>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Kategori</th>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Status</th>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Terbit</th>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($posts as $post)
                    @php $itemPrefix = $post->type === 'pengumuman' ? 'admin.pengumuman' : 'admin.berita'; @endphp
                    <tr class="hover:bg-surface-container-low transition-colors duration-state-change ease-state-change">
                        <td class="px-gutter-md py-gutter-sm">
                            <p class="font-body text-body-md text-on-surface">{{ $post->title }}</p>
                            <p class="font-label text-label-sm text-on-surface-variant">{{ $post->slug }}</p>
                        </td>
                        <td class="px-gutter-md py-gutter-sm">
                            <span class="inline-flex rounded-sm bg-surface-container-low px-gutter-sm py-gutter-xs font-label text-label-sm text-on-surface-variant border border-outline-variant">{{ ucfirst($post->type) }}</span>
                        </td>
                        <td class="px-gutter-md py-gutter-sm font-body text-body-md text-on-surface-variant">{{ $post->category ?? '—' }}</td>
                        <td class="px-gutter-md py-gutter-sm font-body text-body-md text-on-surface-variant">{{ $post->published_at && $post->published_at->lte(now()) ? 'Terbit' : 'Draf' }}</td>
                        <td class="px-gutter-md py-gutter-sm font-body text-body-md text-on-surface-variant tabular-nums">{{ $post->published_at?->format('j M Y') ?? '—' }}</td>
                        <td class="px-gutter-md py-gutter-sm">
                            <div class="flex items-center justify-end gap-gutter-sm">
                                <a href="{{ route($itemPrefix.'.edit', $post) }}" class="font-label text-label-lg text-primary hover:text-primary-hover">Edit</a>
                                <form method="POST" action="{{ route($itemPrefix.'.destroy', $post) }}" onsubmit="return confirm('Hapus konten ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-label text-label-lg text-error hover:opacity-70">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-gutter-md py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada konten.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $posts->links('pagination.portal', ['entity' => 'konten']) }}
    </div>
@endsection
