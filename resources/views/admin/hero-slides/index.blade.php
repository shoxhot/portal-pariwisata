@extends('layouts.admin')

@section('title', 'Hero Slide')

@section('content')
    <div class="flex flex-col gap-gutter-md md:flex-row md:items-end md:justify-between mb-gutter-lg">
        <div>
            <span class="font-label text-label-sm uppercase text-primary">Beranda</span>
            <h1 class="mt-gutter-xs font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Hero Slide</h1>
            <p class="mt-gutter-xs font-body text-body-md text-on-surface-variant">Atur slide sorotan utama di halaman beranda.</p>
        </div>
        <a href="{{ route('admin.hero-slides.create') }}" class="inline-flex items-center gap-gutter-sm bg-primary text-on-primary hover:bg-primary-hover px-gutter-lg py-2.5 rounded-sm font-label text-label-lg transition-colors duration-state-change ease-state-change">
            <x-icon name="add" class="text-title-md" />
            <span>Tambah Slide</span>
        </a>
    </div>

    <form action="{{ route('admin.hero-slides.index') }}" method="GET" role="search" class="mb-gutter-md flex flex-col sm:flex-row gap-gutter-sm">
        <label for="hero-search" class="sr-only">Cari slide</label>
        <input id="hero-search" type="search" name="q" value="{{ $search }}" placeholder="Cari judul atau subjudul..." class="w-full max-w-md bg-surface-container-lowest border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-sm px-gutter-md py-2.5 font-body text-body-md text-on-surface">
        <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm bg-surface-container-lowest text-primary border border-primary hover:bg-surface-container-low px-gutter-lg py-2.5 rounded-sm font-label text-label-lg">Cari</button>
    </form>

    <div class="bg-surface-container-lowest border border-outline-variant rounded-sm overflow-x-auto">
        <table class="min-w-full text-left">
            <thead class="bg-surface-container-low border-b border-outline-variant">
                <tr>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Urutan</th>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Gambar</th>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Judul</th>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($slides as $slide)
                    <tr class="hover:bg-surface-container-low transition-colors duration-state-change ease-state-change">
                        <td class="px-gutter-md py-gutter-sm font-body text-body-md text-on-surface tabular-nums">{{ $slide->order }}</td>
                        <td class="px-gutter-md py-gutter-sm">
                            <img src="{{ \App\Support\ImageStorage::url($slide->image) }}" alt="{{ $slide->title }}" class="w-28 h-16 object-cover rounded-sm border border-outline-variant">
                        </td>
                        <td class="px-gutter-md py-gutter-sm">
                            <p class="font-body text-title-md text-on-surface">{{ $slide->title }}</p>
                            <p class="font-body text-body-md text-on-surface-variant line-clamp-2">{{ $slide->subtitle }}</p>
                        </td>
                        <td class="px-gutter-md py-gutter-sm">
                            <div class="flex items-center justify-end gap-gutter-sm">
                                <a href="{{ route('admin.hero-slides.edit', $slide) }}" class="font-label text-label-lg text-primary hover:text-primary-hover">Edit</a>
                                <form method="POST" action="{{ route('admin.hero-slides.destroy', $slide) }}" onsubmit="return confirm('Hapus slide ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-label text-label-lg text-error hover:opacity-70">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-gutter-md py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada slide.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $slides->links('pagination.portal', ['entity' => 'slide']) }}
@endsection
