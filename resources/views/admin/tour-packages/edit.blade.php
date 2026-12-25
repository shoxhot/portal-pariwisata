@extends('layouts.admin')

@section('title', 'Edit Paket Wisata')

@section('content')
    <div class="mb-gutter-lg">
        <span class="font-label text-label-sm uppercase text-primary">Wisata Edukasi</span>
        <h1 class="mt-gutter-xs font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Edit Paket Wisata</h1>
    </div>

    @include('admin.tour-packages._form', [
        'action' => route('admin.paket-wisata.update', $package),
        'method' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
@endsection
