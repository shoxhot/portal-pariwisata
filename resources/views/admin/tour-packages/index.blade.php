@extends('layouts.admin')

@section('title', 'Paket Wisata')

@section('content')
    <div class="flex flex-col gap-gutter-md md:flex-row md:items-end md:justify-between mb-gutter-lg">
        <div>
            <span class="font-label text-label-sm uppercase text-primary">Wisata Edukasi</span>
            <h1 class="mt-gutter-xs font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Paket Wisata</h1>
            <p class="mt-gutter-xs font-body text-body-md text-on-surface-variant">Kelola paket wisata edukasi beserta galeri fotonya.</p>
        </div>
        <a href="{{ route('admin.paket-wisata.create') }}" class="inline-flex items-center gap-gutter-sm bg-primary text-on-primary hover:bg-primary-hover px-gutter-lg py-2.5 rounded-sm font-label text-label-lg transition-colors duration-state-change ease-state-change">
            <x-icon name="add" class="text-title-md" />
            <span>Tambah Paket Wisata</span>
        </a>
    </div>

    <form action="{{ route('admin.paket-wisata.index') }}" method="GET" role="search" class="mb-gutter-md flex flex-col sm:flex-row gap-gutter-sm">
        <label for="package-search" class="sr-only">Cari paket wisata</label>
        <input id="package-search" type="search" name="q" value="{{ $search }}" placeholder="Cari judul, destinasi, deskripsi..." class="w-full max-w-md bg-surface-container-lowest border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-sm px-gutter-md py-2.5 font-body text-body-md text-on-surface">
        <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm bg-surface-container-lowest text-primary border border-primary hover:bg-surface-container-low px-gutter-lg py-2.5 rounded-sm font-label text-label-lg">Cari</button>
    </form>

    <div class="bg-surface-container-lowest border border-outline-variant rounded-sm overflow-x-auto">
        <table class="min-w-full text-left">
            <thead class="bg-surface-container-low border-b border-outline-variant">
                <tr>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Paket</th>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Destinasi</th>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Durasi</th>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Harga</th>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Galeri</th>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Status</th>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($packages as $package)
                    <tr class="hover:bg-surface-container-low transition-colors duration-state-change ease-state-change">
                        <td class="px-gutter-md py-gutter-sm">
                            <div class="flex items-center gap-gutter-sm">
                                <img src="{{ \App\Support\ImageStorage::url($package->cover_image, 'images/paket_loksado.jpg') }}" alt="{{ $package->title }}" class="w-20 h-14 object-cover rounded-sm border border-outline-variant shrink-0">
                                <div class="min-w-0">
                                    <p class="font-body text-body-md text-on-surface">{{ $package->title }}</p>
                                    <p class="font-label text-label-sm text-on-surface-variant">{{ $package->slug }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-gutter-md py-gutter-sm font-body text-body-md text-on-surface-variant">{{ $package->destination }}</td>
                        <td class="px-gutter-md py-gutter-sm font-body text-body-md text-on-surface-variant tabular-nums">{{ $package->duration_days }} hari</td>
                        <td class="px-gutter-md py-gutter-sm font-body text-body-md text-on-surface tabular-nums">Rp {{ number_format((float) $package->price, 0, ',', '.') }}</td>
                        <td class="px-gutter-md py-gutter-sm font-body text-body-md text-on-surface-variant tabular-nums">{{ $package->galleries_count }}</td>
                        <td class="px-gutter-md py-gutter-sm">
                            <span class="inline-flex rounded-sm px-gutter-sm py-gutter-xs font-label text-label-sm border {{ $package->is_published ? 'bg-surface-container-low text-success border-success/30' : 'bg-surface-container-low text-on-surface-variant border-outline-variant' }}">
                                {{ $package->is_published ? 'Terbit' : 'Draf' }}
                            </span>
                        </td>
                        <td class="px-gutter-md py-gutter-sm">
                            <div class="flex items-center justify-end gap-gutter-sm">
                                <a href="{{ route('admin.paket-wisata.edit', $package) }}" class="font-label text-label-lg text-primary hover:text-primary-hover">Edit</a>
                                <form method="POST" action="{{ route('admin.paket-wisata.destroy', $package) }}" onsubmit="return confirm('Hapus paket wisata beserta seluruh galerinya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-label text-label-lg text-error hover:opacity-70">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-gutter-md py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada paket wisata.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $packages->links('pagination.portal', ['entity' => 'paket wisata']) }}
@endsection
