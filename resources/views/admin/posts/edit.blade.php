@extends('layouts.admin')

@section('title', $type === 'berita' ? 'Edit Berita' : 'Edit Pengumuman')

@section('content')
    <div class="mb-gutter-lg">
        <span class="font-label text-label-sm uppercase text-primary">Manajemen Konten</span>
        <h1 class="mt-gutter-xs font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">{{ $type === 'berita' ? 'Edit Berita' : 'Edit Pengumuman' }}</h1>
    </div>

    @include('admin.posts._form', [
        'action' => route($routePrefix.'.update', $post),
        'method' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
@endsection
