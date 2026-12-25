@php
    $inputClass = 'w-full bg-surface-container-lowest border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-sm px-gutter-md py-2.5 font-body text-body-md text-on-surface';
    $labelClass = 'block font-label text-label-lg text-on-surface mb-gutter-xs';
    $preview = $post->image ? \App\Support\ImageStorage::url($post->image) : null;
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="lg:col-span-8 flex flex-col gap-gutter-lg bg-surface-container-lowest border border-outline-variant rounded-sm p-gutter-lg">
        <div>
            <label for="title" class="{{ $labelClass }}">Judul</label>
            <input id="title" name="title" type="text" value="{{ old('title', $post->title) }}" required class="{{ $inputClass }}">
            @error('title')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="slug" class="{{ $labelClass }}">Slug</label>
            <input id="slug" name="slug" type="text" value="{{ old('slug', $post->slug) }}" placeholder="Kosongkan untuk dibuat otomatis" class="{{ $inputClass }}">
            <p class="mt-gutter-xs font-label text-label-sm text-on-surface-variant">Kosongkan untuk dibuat otomatis dari judul. Slug selalu unik.</p>
            @error('slug')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
            <div>
                <label for="category" class="{{ $labelClass }}">Kategori</label>
                <input id="category" name="category" type="text" value="{{ old('category', $post->category) }}" class="{{ $inputClass }}">
                @error('category')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="author" class="{{ $labelClass }}">Penulis</label>
                <input id="author" name="author" type="text" value="{{ old('author', $post->author) }}" class="{{ $inputClass }}">
                @error('author')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="excerpt" class="{{ $labelClass }}">Ringkasan</label>
            <textarea id="excerpt" name="excerpt" rows="3" class="{{ $inputClass }}">{{ old('excerpt', $post->excerpt) }}</textarea>
            @error('excerpt')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="body" class="{{ $labelClass }}">Isi Konten</label>
            <textarea id="body" name="body" rows="12" required class="{{ $inputClass }}">{{ old('body', $post->body) }}</textarea>
            <p class="mt-gutter-xs font-label text-label-sm text-on-surface-variant">Pisahkan paragraf dengan satu baris kosong.</p>
            @error('body')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <aside class="lg:col-span-4 flex flex-col gap-gutter-lg">
        <div class="bg-surface-container-lowest border border-outline-variant rounded-sm p-gutter-lg flex flex-col gap-gutter-md">
            <div>
                <label for="published_at" class="{{ $labelClass }}">Tanggal Terbit</label>
                <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}" class="{{ $inputClass }}">
                <p class="mt-gutter-xs font-label text-label-sm text-on-surface-variant">Kosongkan jika masih draf.</p>
                @error('published_at')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="image" class="{{ $labelClass }}">Gambar Utama</label>
                <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp" class="{{ $inputClass }}">
                <p class="mt-gutter-xs font-label text-label-sm text-on-surface-variant">JPG, PNG, WEBP — Maksimal 2 MB</p>
                @error('image')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
                @if ($preview)
                    <img src="{{ $preview }}" alt="Pratinjau gambar" class="mt-gutter-sm w-full h-40 object-cover rounded-sm border border-outline-variant">
                @endif
            </div>

            <div>
                <label for="image_alt" class="{{ $labelClass }}">Teks Alternatif Gambar</label>
                <input id="image_alt" name="image_alt" type="text" value="{{ old('image_alt', $post->image_alt) }}" class="{{ $inputClass }}">
                @error('image_alt')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="image_caption" class="{{ $labelClass }}">Keterangan Gambar</label>
                <textarea id="image_caption" name="image_caption" rows="3" class="{{ $inputClass }}">{{ old('image_caption', $post->image_caption) }}</textarea>
                @error('image_caption')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="flex flex-wrap gap-gutter-sm">
            <button type="submit" class="inline-flex items-center gap-gutter-sm bg-primary text-on-primary hover:bg-primary-hover px-gutter-lg py-2.5 rounded-sm font-label text-label-lg transition-colors duration-state-change ease-state-change">
                <span>{{ $submitLabel }}</span>
            </button>
            <a href="{{ route($routePrefix.'.index') }}" class="inline-flex items-center gap-gutter-sm bg-surface-container-lowest text-primary border border-primary hover:bg-surface-container-low px-gutter-lg py-2.5 rounded-sm font-label text-label-lg transition-colors duration-state-change ease-state-change">
                Batal
            </a>
        </div>
    </aside>
</form>
