@extends('layouts.admin')

@section('title', 'Fasilitas')

@section('content')
    <div class="flex flex-col gap-gutter-md md:flex-row md:items-end md:justify-between mb-gutter-lg">
        <div>
            <span class="font-label text-label-sm uppercase text-primary">Kampus</span>
            <h1 class="mt-gutter-xs font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Fasilitas</h1>
            <p class="mt-gutter-xs font-body text-body-md text-on-surface-variant">Kelola daftar fasilitas kampus.</p>
        </div>
        <a href="{{ route('admin.fasilitas.create') }}" class="inline-flex items-center gap-gutter-sm bg-primary text-on-primary hover:bg-primary-hover px-gutter-lg py-2.5 rounded-sm font-label text-label-lg transition-colors duration-state-change ease-state-change">
            <x-icon name="add" class="text-title-md" />
            <span>Tambah Fasilitas</span>
        </a>
    </div>

    <form action="{{ route('admin.fasilitas.index') }}" method="GET" role="search" class="mb-gutter-md flex flex-col sm:flex-row gap-gutter-sm">
        <label for="facility-search" class="sr-only">Cari fasilitas</label>
        <input id="facility-search" type="search" name="q" value="{{ $search }}" placeholder="Cari nama atau deskripsi..." class="w-full max-w-md bg-surface-container-lowest border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-sm px-gutter-md py-2.5 font-body text-body-md text-on-surface">
        <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm bg-surface-container-lowest text-primary border border-primary hover:bg-surface-container-low px-gutter-lg py-2.5 rounded-sm font-label text-label-lg">Cari</button>
    </form>

    <div class="bg-surface-container-lowest border border-outline-variant rounded-sm overflow-x-auto">
        <table class="min-w-full text-left">
            <thead class="bg-surface-container-low border-b border-outline-variant">
                <tr>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Gambar</th>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Nama</th>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Deskripsi</th>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($facilities as $facility)
                    <tr class="hover:bg-surface-container-low transition-colors duration-state-change ease-state-change">
                        <td class="px-gutter-md py-gutter-sm">
                            <img src="{{ \App\Support\ImageStorage::url($facility->image, 'images/facility_hotel_lab.jpg') }}" alt="{{ $facility->name }}" class="w-24 h-16 object-cover rounded-sm border border-outline-variant">
                        </td>
                        <td class="px-gutter-md py-gutter-sm font-body text-body-md text-on-surface">{{ $facility->name }}</td>
                        <td class="px-gutter-md py-gutter-sm font-body text-body-md text-on-surface-variant">{{ \Illuminate\Support\Str::limit($facility->description, 100) }}</td>
                        <td class="px-gutter-md py-gutter-sm">
                            <div class="flex items-center justify-end gap-gutter-sm">
                                <a href="{{ route('admin.fasilitas.edit', $facility) }}" class="font-label text-label-lg text-primary hover:text-primary-hover">Edit</a>
                                <form method="POST" action="{{ route('admin.fasilitas.destroy', $facility) }}" onsubmit="return confirm('Hapus fasilitas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-label text-label-lg text-error hover:opacity-70">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-gutter-md py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada fasilitas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $facilities->links('pagination.portal', ['entity' => 'fasilitas']) }}
@endsection
