@extends('layouts.admin')

@section('title', 'Tambah Program Studi')

@section('content')
    <div class="mb-gutter-lg">
        <span class="font-label text-label-sm uppercase text-primary">Akademik</span>
        <h1 class="mt-gutter-xs font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Tambah Program Studi</h1>
    </div>

    @include('admin.study-programs._form', [
        'action' => route('admin.program-studi.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan Program Studi',
    ])
@endsection
