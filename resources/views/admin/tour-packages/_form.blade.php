@php
    $inputClass = 'w-full bg-surface-container-lowest border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-sm px-gutter-md py-2.5 font-body text-body-md text-on-surface';
    $labelClass = 'block font-label text-label-lg text-on-surface mb-gutter-xs';
    $preview = $package->cover_image ? \App\Support\ImageStorage::url($package->cover_image, 'images/paket_loksado.jpg') : null;
    $existingGalleries = $package->exists ? $package->galleries : collect();
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="lg:col-span-8 flex flex-col gap-gutter-lg bg-surface-container-lowest border border-outline-variant rounded-sm p-gutter-lg">
        <div>
            <label for="title" class="{{ $labelClass }}">Judul Paket</label>
            <input id="title" name="title" type="text" value="{{ old('title', $package->title) }}" required class="{{ $inputClass }}">
            @error('title')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
            <div>
                <label for="slug" class="{{ $labelClass }}">Slug</label>
                <input id="slug" name="slug" type="text" value="{{ old('slug', $package->slug) }}" placeholder="Kosongkan untuk dibuat otomatis" class="{{ $inputClass }}">
                <p class="mt-gutter-xs font-label text-label-sm text-on-surface-variant">Slug selalu unik.</p>
                @error('slug')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="destination" class="{{ $labelClass }}">Destinasi</label>
                <input id="destination" name="destination" type="text" value="{{ old('destination', $package->destination) }}" required class="{{ $inputClass }}">
                @error('destination')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
            <div>
                <label for="duration_days" class="{{ $labelClass }}">Durasi (hari)</label>
                <input id="duration_days" name="duration_days" type="number" min="1" value="{{ old('duration_days', $package->duration_days ?? 1) }}" required class="{{ $inputClass }}">
                @error('duration_days')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="price" class="{{ $labelClass }}">Harga (Rp)</label>
                <input id="price" name="price" type="number" min="0" step="1000" value="{{ old('price', $package->price) }}" required class="{{ $inputClass }}">
                @error('price')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="academic_companion" class="{{ $labelClass }}">Pendamping Akademik</label>
                <input id="academic_companion" name="academic_companion" type="text" value="{{ old('academic_companion', $package->academic_companion) }}" class="{{ $inputClass }}">
                @error('academic_companion')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="summary" class="{{ $labelClass }}">Ringkasan</label>
            <textarea id="summary" name="summary" rows="3" class="{{ $inputClass }}">{{ old('summary', $package->summary) }}</textarea>
            @error('summary')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="description" class="{{ $labelClass }}">Deskripsi</label>
            <textarea id="description" name="description" rows="10" required class="{{ $inputClass }}">{{ old('description', $package->description) }}</textarea>
            <p class="mt-gutter-xs font-label text-label-sm text-on-surface-variant">Pisahkan paragraf dengan satu baris kosong.</p>
            @error('description')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
        </div>

        <div x-data="{ count: 0 }" class="border-t border-outline-variant pt-gutter-lg flex flex-col gap-gutter-md">
            <div>
                <label for="gallery_images" class="{{ $labelClass }}">Tambah Foto Galeri</label>
                <input
                    id="gallery_images"
                    name="gallery_images[]"
                    type="file"
                    accept=".jpg,.jpeg,.png,.webp"
                    multiple
                    class="{{ $inputClass }}"
                    @change="count = $event.target.files.length"
                >
                <p class="mt-gutter-xs font-label text-label-sm text-on-surface-variant">Bisa pilih beberapa foto sekaligus. JPG, PNG, WEBP — Maksimal 2 MB per foto.</p>
                @error('gallery_images')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
                @error('gallery_images.*')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
            </div>

            <div x-show="count > 0" class="flex flex-col gap-gutter-sm">
                <template x-for="index in count" :key="index">
                    <div>
                        <label :for="'gallery_caption_' + index" class="block font-label text-label-sm text-on-surface-variant mb-gutter-xs" x-text="'Keterangan foto baru #' + index"></label>
                        <input :id="'gallery_caption_' + index" :name="'gallery_captions[' + (index - 1) + ']'" type="text" class="{{ $inputClass }}" placeholder="Opsional">
                    </div>
                </template>
            </div>
            @error('gallery_captions.*')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
        </div>

        @if ($existingGalleries->isNotEmpty())
            <div class="border-t border-outline-variant pt-gutter-lg flex flex-col gap-gutter-md">
                <div>
                    <h2 class="font-headline text-title-lg text-on-surface">Galeri Saat Ini</h2>
                    <p class="font-body text-body-md text-on-surface-variant">Ubah keterangan atau hapus foto melalui tombol di samping.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    @foreach ($existingGalleries as $gallery)
                        <div class="border border-outline-variant rounded-sm overflow-hidden bg-surface-container-lowest">
                            <img src="{{ \App\Support\ImageStorage::url($gallery->image, 'images/paket_loksado.jpg') }}" alt="{{ $gallery->caption }}" class="w-full h-36 object-cover">
                            <div class="p-gutter-sm flex flex-col gap-gutter-sm">
                                <label for="existing_caption_{{ $gallery->id }}" class="sr-only">Keterangan foto</label>
                                <input id="existing_caption_{{ $gallery->id }}" name="existing_captions[{{ $gallery->id }}]" type="text" value="{{ old('existing_captions.'.$gallery->id, $gallery->caption) }}" class="{{ $inputClass }}">
                                <button
                                    type="submit"
                                    form="delete-gallery-{{ $gallery->id }}"
                                    class="self-start font-label text-label-sm text-error hover:opacity-70"
                                    onclick="return confirm('Hapus foto galeri ini?')"
                                >Hapus Foto</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <aside class="lg:col-span-4 flex flex-col gap-gutter-lg">
        <div class="bg-surface-container-lowest border border-outline-variant rounded-sm p-gutter-lg flex flex-col gap-gutter-md">
            <div>
                <label for="cover_image" class="{{ $labelClass }}">Gambar Sampul</label>
                <input id="cover_image" name="cover_image" type="file" accept=".jpg,.jpeg,.png,.webp" class="{{ $inputClass }}">
                <p class="mt-gutter-xs font-label text-label-sm text-on-surface-variant">JPG, PNG, WEBP — Maksimal 2 MB</p>
                @error('cover_image')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
                @if ($preview)
                    <img src="{{ $preview }}" alt="Pratinjau sampul" class="mt-gutter-sm w-full h-40 object-cover rounded-sm border border-outline-variant">
                @endif
            </div>

            <div>
                <label for="cover_alt" class="{{ $labelClass }}">Teks Alternatif Sampul</label>
                <input id="cover_alt" name="cover_alt" type="text" value="{{ old('cover_alt', $package->cover_alt) }}" class="{{ $inputClass }}">
                @error('cover_alt')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
            </div>

            <label class="inline-flex items-center gap-gutter-sm font-body text-body-md text-on-surface">
                <input type="hidden" name="is_published" value="0">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $package->is_published ?? true)) class="rounded-sm border-outline-variant text-primary focus:ring-primary">
                Terbitkan paket wisata
            </label>
            @error('is_published')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
        </div>

        <div class="flex flex-wrap gap-gutter-sm">
            <button type="submit" class="inline-flex items-center gap-gutter-sm bg-primary text-on-primary hover:bg-primary-hover px-gutter-lg py-2.5 rounded-sm font-label text-label-lg transition-colors duration-state-change ease-state-change">
                <span>{{ $submitLabel }}</span>
            </button>
            <a href="{{ route('admin.paket-wisata.index') }}" class="inline-flex items-center gap-gutter-sm bg-surface-container-lowest text-primary border border-primary hover:bg-surface-container-low px-gutter-lg py-2.5 rounded-sm font-label text-label-lg transition-colors duration-state-change ease-state-change">
                Batal
            </a>
        </div>
    </aside>
</form>

@if ($existingGalleries->isNotEmpty())
    @foreach ($existingGalleries as $gallery)
        <form id="delete-gallery-{{ $gallery->id }}" method="POST" action="{{ route('admin.paket-wisata.galeri.destroy', [$package, $gallery]) }}" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    @endforeach
@endif
