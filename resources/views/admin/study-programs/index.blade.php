@extends('layouts.admin')

@section('title', 'Program Studi')

@section('content')
    <div class="flex flex-col gap-gutter-md md:flex-row md:items-end md:justify-between mb-gutter-lg">
        <div>
            <span class="font-label text-label-sm uppercase text-primary">Akademik</span>
            <h1 class="mt-gutter-xs font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Program Studi</h1>
            <p class="mt-gutter-xs font-body text-body-md text-on-surface-variant">Kelola daftar program studi vokasi.</p>
        </div>
        <a href="{{ route('admin.program-studi.create') }}" class="inline-flex items-center gap-gutter-sm bg-primary text-on-primary hover:bg-primary-hover px-gutter-lg py-2.5 rounded-sm font-label text-label-lg transition-colors duration-state-change ease-state-change">
            <x-icon name="add" class="text-title-md" />
            <span>Tambah Program Studi</span>
        </a>
    </div>

    <form action="{{ route('admin.program-studi.index') }}" method="GET" role="search" class="mb-gutter-md flex flex-col sm:flex-row gap-gutter-sm">
        <label for="program-search" class="sr-only">Cari program studi</label>
        <input id="program-search" type="search" name="q" value="{{ $search }}" placeholder="Cari nama, jenjang, deskripsi..." class="w-full max-w-md bg-surface-container-lowest border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-sm px-gutter-md py-2.5 font-body text-body-md text-on-surface">
        <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm bg-surface-container-lowest text-primary border border-primary hover:bg-surface-container-low px-gutter-lg py-2.5 rounded-sm font-label text-label-lg">Cari</button>
    </form>

    <div class="bg-surface-container-lowest border border-outline-variant rounded-sm overflow-x-auto">
        <table class="min-w-full text-left">
            <thead class="bg-surface-container-low border-b border-outline-variant">
                <tr>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Gambar</th>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Nama</th>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Jenjang</th>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Slug</th>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($programs as $program)
                    <tr class="hover:bg-surface-container-low transition-colors duration-state-change ease-state-change">
                        <td class="px-gutter-md py-gutter-sm">
                            <img src="{{ \App\Support\ImageStorage::url($program->image, 'images/paket_loksado.jpg') }}" alt="{{ $program->name }}" class="w-24 h-16 object-cover rounded-sm border border-outline-variant">
                        </td>
                        <td class="px-gutter-md py-gutter-sm">
                            <p class="font-body text-body-md text-on-surface">{{ $program->name }}</p>
                            <p class="font-label text-label-sm text-on-surface-variant line-clamp-2">{{ \Illuminate\Support\Str::limit($program->description, 90) }}</p>
                        </td>
                        <td class="px-gutter-md py-gutter-sm font-body text-body-md text-on-surface-variant">{{ $program->level }}</td>
                        <td class="px-gutter-md py-gutter-sm font-label text-label-sm text-on-surface-variant">{{ $program->slug }}</td>
                        <td class="px-gutter-md py-gutter-sm">
                            <div class="flex items-center justify-end gap-gutter-sm">
                                <a href="{{ route('admin.program-studi.edit', $program) }}" class="font-label text-label-lg text-primary hover:text-primary-hover">Edit</a>
                                <form method="POST" action="{{ route('admin.program-studi.destroy', $program) }}" onsubmit="return confirm('Hapus program studi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-label text-label-lg text-error hover:opacity-70">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-gutter-md py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada program studi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $programs->links('pagination.portal', ['entity' => 'program studi']) }}
@endsection
