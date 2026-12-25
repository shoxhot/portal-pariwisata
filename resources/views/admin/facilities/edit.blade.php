@extends('layouts.admin')

@section('title', 'Edit Fasilitas')

@section('content')
    <div class="mb-gutter-lg">
        <span class="font-label text-label-sm uppercase text-primary">Kampus</span>
        <h1 class="mt-gutter-xs font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Edit Fasilitas</h1>
    </div>

    @include('admin.facilities._form', [
        'action' => route('admin.fasilitas.update', $facility),
        'method' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
@endsection
