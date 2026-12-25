@extends('layouts.admin')

@section('title', 'Edit Hero Slide')

@section('content')
    <div class="mb-gutter-lg">
        <span class="font-label text-label-sm uppercase text-primary">Beranda</span>
        <h1 class="mt-gutter-xs font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Edit Hero Slide</h1>
    </div>

    @include('admin.hero-slides._form', [
        'action' => route('admin.hero-slides.update', $slide),
        'method' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
@endsection
