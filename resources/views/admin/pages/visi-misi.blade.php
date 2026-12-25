@extends('layouts.admin')

@section('title', 'Visi & Misi')

@php
    $meta = is_array($page->meta) ? $page->meta : [];
    $missions = $meta['missions'] ?? [];
    if (is_array($missions)) {
        $missions = implode("\n", $missions);
    }
    $inputClass = 'w-full bg-surface-container-lowest border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-sm px-gutter-md py-2.5 font-body text-body-md text-on-surface';
    $labelClass = 'block font-label text-label-lg text-on-surface mb-gutter-xs';
@endphp

@section('content')
    <div class="mb-gutter-lg">
        <span class="font-label text-label-sm uppercase text-primary">Halaman</span>
        <h1 class="mt-gutter-xs font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Visi &amp; Misi</h1>
        <p class="mt-gutter-xs font-body text-body-md text-on-surface-variant">Kelola konten halaman visi dan misi kampus.</p>
    </div>

    <form action="{{ route('admin.visi-misi.update') }}" method="POST" enctype="multipart/form-data" class="max-w-4xl flex flex-col gap-gutter-lg">
        @csrf
        @method('PUT')

        <div class="bg-surface-container-lowest border border-outline-variant rounded-sm p-gutter-lg flex flex-col gap-gutter-md">
            <div>
                <label for="title" class="{{ $labelClass }}">Judul Halaman</label>
                <input id="title" name="title" type="text" value="{{ old('title', $page->title) }}" required class="{{ $inputClass }}">
                @error('title')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="eyebrow" class="{{ $labelClass }}">Eyebrow</label>
                <input id="eyebrow" name="eyebrow" type="text" value="{{ old('eyebrow', $meta['eyebrow'] ?? '') }}" class="{{ $inputClass }}">
                @error('eyebrow')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="intro" class="{{ $labelClass }}">Pengantar</label>
                <textarea id="intro" name="intro" rows="3" required class="{{ $inputClass }}">{{ old('intro', $meta['intro'] ?? $page->body) }}</textarea>
                @error('intro')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="vision" class="{{ $labelClass }}">Visi</label>
                <textarea id="vision" name="vision" rows="4" required class="{{ $inputClass }}">{{ old('vision', $meta['vision'] ?? '') }}</textarea>
                @error('vision')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="missions" class="{{ $labelClass }}">Misi</label>
                <textarea id="missions" name="missions" rows="8" required class="{{ $inputClass }}">{{ old('missions', $missions) }}</textarea>
                <p class="mt-gutter-xs font-label text-label-sm text-on-surface-variant">Satu misi per baris.</p>
                @error('missions')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="image" class="{{ $labelClass }}">Gambar (opsional)</label>
                <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp" class="{{ $inputClass }}">
                <p class="mt-gutter-xs font-label text-label-sm text-on-surface-variant">JPG, PNG, WEBP — Maksimal 2 MB</p>
                @error('image')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="flex flex-wrap gap-gutter-sm">
            <button type="submit" class="inline-flex items-center gap-gutter-sm bg-primary text-on-primary hover:bg-primary-hover px-gutter-lg py-2.5 rounded-sm font-label text-label-lg transition-colors duration-state-change ease-state-change">Simpan Perubahan</button>
            <a href="{{ route('portal.visi-misi') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-gutter-sm bg-surface-container-lowest text-primary border border-primary hover:bg-surface-container-low px-gutter-lg py-2.5 rounded-sm font-label text-label-lg transition-colors duration-state-change ease-state-change">Lihat Halaman</a>
        </div>
    </form>
@endsection
