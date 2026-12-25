@php
    $inputClass = 'w-full bg-surface-container-lowest border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-sm px-gutter-md py-2.5 font-body text-body-md text-on-surface';
    $labelClass = 'block font-label text-label-lg text-on-surface mb-gutter-xs';
@endphp

<form action="{{ $action }}" method="POST" class="max-w-2xl flex flex-col gap-gutter-lg">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="bg-surface-container-lowest border border-outline-variant rounded-sm p-gutter-lg flex flex-col gap-gutter-md">
        <div>
            <label for="name" class="{{ $labelClass }}">Nama</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="{{ $inputClass }}">
            @error('name')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="email" class="{{ $labelClass }}">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="{{ $inputClass }}">
            @error('email')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="role" class="{{ $labelClass }}">Role</label>
            <select id="role" name="role" required class="{{ $inputClass }}">
                <option value="editor" @selected(old('role', $user->role) === 'editor')>Editor — hanya berita dan pengumuman</option>
                <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin — seluruh konten dan pengguna</option>
            </select>
            @error('role')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="password" class="{{ $labelClass }}">Password</label>
            <input id="password" name="password" type="password" autocomplete="new-password" @if ($method === 'POST') required @endif class="{{ $inputClass }}">
            <p class="mt-gutter-xs font-label text-label-sm text-on-surface-variant">
                {{ $method === 'POST' ? 'Minimal 8 karakter.' : 'Kosongkan jika tidak ingin mengubah password. Minimal 8 karakter.' }}
            </p>
            @error('password')<p class="mt-gutter-xs font-body text-body-md text-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="password_confirmation" class="{{ $labelClass }}">Konfirmasi Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" @if ($method === 'POST') required @endif class="{{ $inputClass }}">
        </div>
    </div>

    <div class="flex flex-wrap gap-gutter-sm">
        <button type="submit" class="inline-flex items-center gap-gutter-sm bg-primary text-on-primary hover:bg-primary-hover px-gutter-lg py-2.5 rounded-sm font-label text-label-lg">{{ $submitLabel }}</button>
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-gutter-sm bg-surface-container-lowest text-primary border border-primary hover:bg-surface-container-low px-gutter-lg py-2.5 rounded-sm font-label text-label-lg">Batal</a>
    </div>
</form>
