@extends('layouts.admin')

@section('title', $type === 'berita' ? 'Tambah Berita' : 'Tambah Pengumuman')

@section('content')
    <div class="mb-gutter-lg">
        <span class="font-label text-label-sm uppercase text-primary">Manajemen Konten</span>
        <h1 class="mt-gutter-xs font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">{{ $type === 'berita' ? 'Tambah Berita' : 'Tambah Pengumuman' }}</h1>
    </div>

    @include('admin.posts._form', [
        'action' => route($routePrefix.'.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan Konten',
    ])
@endsection
