@extends('layouts.admin')

@section('title', 'Tambah Fasilitas')

@section('content')
    <div class="mb-gutter-lg">
        <span class="font-label text-label-sm uppercase text-primary">Kampus</span>
        <h1 class="mt-gutter-xs font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Tambah Fasilitas</h1>
    </div>

    @include('admin.facilities._form', [
        'action' => route('admin.fasilitas.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan Fasilitas',
    ])
@endsection
