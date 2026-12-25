@php
    $inputClass = 'w-full bg-surface-container-lowest border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-sm px-gutter-md py-2.5 font-body text-body-md text-on-surface';
    $labelClass = 'block font-label text-label-lg text-on-surface mb-gutter-xs';
    $preview = $slide->image ? \App\Support\ImageStorage::url($slide->image) : null;
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="max-w-3xl flex flex-col gap-gutter-lg">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="bg-surface-container-lowest border border-outline-variant rounded-sm p-gutter-lg flex flex-col gap-gutter-md">
        <div>
            <label for="title" class="{{ $labelClass }}">Judul</label>
            <input id="title" name="title" type="text" value="{{ old('title', $slide->title) }}" required class="{{ $inputClass }}">
            @error('title')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="subtitle" class="{{ $labelClass }}">Subjudul</label>
            <textarea id="subtitle" name="subtitle" rows="4" class="{{ $inputClass }}">{{ old('subtitle', $slide->subtitle) }}</textarea>
            @error('subtitle')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="order" class="{{ $labelClass }}">Urutan</label>
            <input id="order" name="order" type="number" min="0" value="{{ old('order', $slide->order ?? 0) }}" class="{{ $inputClass }}">
            @error('order')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="image" class="{{ $labelClass }}">Gambar</label>
            <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp" class="{{ $inputClass }}">
            <p class="mt-gutter-xs font-label text-label-sm text-on-surface-variant">JPG, PNG, WEBP — Maksimal 2 MB</p>
            @error('image')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
            @if ($preview)
                <img src="{{ $preview }}" alt="Pratinjau slide" class="mt-gutter-sm w-full max-w-md h-48 object-cover rounded-sm border border-outline-variant">
            @endif
        </div>
    </div>

    <div class="flex flex-wrap gap-gutter-sm">
        <button type="submit" class="inline-flex items-center gap-gutter-sm bg-primary text-on-primary hover:bg-primary-hover px-gutter-lg py-2.5 rounded-sm font-label text-label-lg">{{ $submitLabel }}</button>
        <a href="{{ route('admin.hero-slides.index') }}" class="inline-flex items-center gap-gutter-sm bg-surface-container-lowest text-primary border border-primary hover:bg-surface-container-low px-gutter-lg py-2.5 rounded-sm font-label text-label-lg">Batal</a>
    </div>
</form>
