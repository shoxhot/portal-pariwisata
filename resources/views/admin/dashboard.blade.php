@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-gutter-lg">
        <span class="font-label text-label-sm uppercase text-primary">Ringkasan</span>
        <h1 class="mt-gutter-xs font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Dashboard</h1>
        <p class="mt-gutter-xs font-body text-body-md text-on-surface-variant">Ringkasan konten Portal Politeknik Pariwisata Banua.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
        @foreach ($stats as $stat)
            <div class="rounded-sm border border-outline-variant bg-surface-container-lowest p-gutter-lg">
                <p class="font-label text-label-lg text-on-surface-variant">{{ $stat['label'] }}</p>
                <p class="mt-gutter-sm font-headline text-headline-lg text-primary tabular-nums">{{ $stat['total'] }}</p>
            </div>
        @endforeach
    </div>
@endsection
