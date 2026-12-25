@extends('layouts.admin')

@section('title', 'Tambah Pengguna')

@section('content')
    <div class="mb-gutter-lg">
        <span class="font-label text-label-sm uppercase text-primary">Akses</span>
        <h1 class="mt-gutter-xs font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Tambah Pengguna</h1>
    </div>

    @include('admin.users._form', [
        'action' => route('admin.users.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan Pengguna',
    ])
@endsection
