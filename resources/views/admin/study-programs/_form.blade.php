@php
    $inputClass = 'w-full bg-surface-container-lowest border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-sm px-gutter-md py-2.5 font-body text-body-md text-on-surface';
    $labelClass = 'block font-label text-label-lg text-on-surface mb-gutter-xs';
    $preview = $program->image ? \App\Support\ImageStorage::url($program->image, 'images/paket_loksado.jpg') : null;
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="max-w-3xl flex flex-col gap-gutter-lg">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="bg-surface-container-lowest border border-outline-variant rounded-sm p-gutter-lg flex flex-col gap-gutter-md">
        <div>
            <label for="name" class="{{ $labelClass }}">Nama Program Studi</label>
            <input id="name" name="name" type="text" value="{{ old('name', $program->name) }}" required class="{{ $inputClass }}">
            @error('name')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
            <div>
                <label for="slug" class="{{ $labelClass }}">Slug</label>
                <input id="slug" name="slug" type="text" value="{{ old('slug', $program->slug) }}" placeholder="Kosongkan untuk dibuat otomatis" class="{{ $inputClass }}">
                <p class="mt-gutter-xs font-label text-label-sm text-on-surface-variant">Slug selalu unik.</p>
                @error('slug')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="level" class="{{ $labelClass }}">Jenjang</label>
                <input id="level" name="level" type="text" value="{{ old('level', $program->level) }}" placeholder="D3 / D4" required class="{{ $inputClass }}">
                @error('level')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="description" class="{{ $labelClass }}">Deskripsi</label>
            <textarea id="description" name="description" rows="5" required class="{{ $inputClass }}">{{ old('description', $program->description) }}</textarea>
            @error('description')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="image" class="{{ $labelClass }}">Gambar</label>
            <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp" class="{{ $inputClass }}">
            <p class="mt-gutter-xs font-label text-label-sm text-on-surface-variant">JPG, PNG, WEBP — Maksimal 2 MB</p>
            @error('image')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
            @if ($preview)
                <img src="{{ $preview }}" alt="Pratinjau gambar" class="mt-gutter-sm w-full max-w-md h-48 object-cover rounded-sm border border-outline-variant">
            @endif
        </div>
    </div>

    <div class="flex flex-wrap gap-gutter-sm">
        <button type="submit" class="inline-flex items-center gap-gutter-sm bg-primary text-on-primary hover:bg-primary-hover px-gutter-lg py-2.5 rounded-sm font-label text-label-lg">{{ $submitLabel }}</button>
        <a href="{{ route('admin.program-studi.index') }}" class="inline-flex items-center gap-gutter-sm bg-surface-container-lowest text-primary border border-primary hover:bg-surface-container-low px-gutter-lg py-2.5 rounded-sm font-label text-label-lg">Batal</a>
    </div>
</form>
