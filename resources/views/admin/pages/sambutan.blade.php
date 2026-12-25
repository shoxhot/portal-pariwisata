@extends('layouts.admin')

@section('title', 'Sambutan Direktur')

@php
    $meta = is_array($page->meta) ? $page->meta : [];
    $inputClass = 'w-full bg-surface-container-lowest border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-sm px-gutter-md py-2.5 font-body text-body-md text-on-surface';
    $labelClass = 'block font-label text-label-lg text-on-surface mb-gutter-xs';
    $preview = $page->image ? \App\Support\ImageStorage::url($page->image, 'images/director_portrait.jpg') : null;
@endphp

@section('content')
    <div class="mb-gutter-lg">
        <span class="font-label text-label-sm uppercase text-primary">Halaman</span>
        <h1 class="mt-gutter-xs font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Sambutan Direktur</h1>
        <p class="mt-gutter-xs font-body text-body-md text-on-surface-variant">Kelola konten sambutan yang tampil di beranda.</p>
    </div>

    <form action="{{ route('admin.sambutan.update') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg">
        @csrf
        @method('PUT')

        <div class="lg:col-span-8 flex flex-col gap-gutter-lg bg-surface-container-lowest border border-outline-variant rounded-sm p-gutter-lg">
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
                <label for="quote" class="{{ $labelClass }}">Kutipan</label>
                <textarea id="quote" name="quote" rows="3" required class="{{ $inputClass }}">{{ old('quote', $meta['quote'] ?? '') }}</textarea>
                @error('quote')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="body" class="{{ $labelClass }}">Isi Sambutan</label>
                <textarea id="body" name="body" rows="8" required class="{{ $inputClass }}">{{ old('body', $page->body) }}</textarea>
                @error('body')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                <div>
                    <label for="person_name" class="{{ $labelClass }}">Nama</label>
                    <input id="person_name" name="person_name" type="text" value="{{ old('person_name', $meta['person_name'] ?? '') }}" class="{{ $inputClass }}">
                    @error('person_name')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="person_role" class="{{ $labelClass }}">Jabatan</label>
                    <input id="person_role" name="person_role" type="text" value="{{ old('person_role', $meta['person_role'] ?? '') }}" class="{{ $inputClass }}">
                    @error('person_role')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <aside class="lg:col-span-4 flex flex-col gap-gutter-lg">
            <div class="bg-surface-container-lowest border border-outline-variant rounded-sm p-gutter-lg flex flex-col gap-gutter-md">
                <div>
                    <label for="image" class="{{ $labelClass }}">Foto</label>
                    <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp" class="{{ $inputClass }}">
                    <p class="mt-gutter-xs font-label text-label-sm text-on-surface-variant">JPG, PNG, WEBP — Maksimal 2 MB</p>
                    @error('image')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
                    @if ($preview)
                        <img src="{{ $preview }}" alt="Pratinjau foto direktur" class="mt-gutter-sm w-full h-56 object-cover rounded-sm border border-outline-variant">
                    @endif
                </div>

                <div>
                    <label for="image_alt" class="{{ $labelClass }}">Teks Alternatif Gambar</label>
                    <input id="image_alt" name="image_alt" type="text" value="{{ old('image_alt', $meta['image_alt'] ?? '') }}" class="{{ $inputClass }}">
                    @error('image_alt')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex flex-wrap gap-gutter-sm">
                <button type="submit" class="inline-flex items-center gap-gutter-sm bg-primary text-on-primary hover:bg-primary-hover px-gutter-lg py-2.5 rounded-sm font-label text-label-lg transition-colors duration-state-change ease-state-change">Simpan Perubahan</button>
                <a href="{{ route('portal.home') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-gutter-sm bg-surface-container-lowest text-primary border border-primary hover:bg-surface-container-low px-gutter-lg py-2.5 rounded-sm font-label text-label-lg transition-colors duration-state-change ease-state-change">Lihat Halaman</a>
            </div>
        </aside>
    </form>
@endsection
