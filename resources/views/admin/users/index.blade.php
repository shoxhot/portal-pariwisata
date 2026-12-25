@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')

@section('content')
    <div class="flex flex-col gap-gutter-md md:flex-row md:items-end md:justify-between mb-gutter-lg">
        <div>
            <span class="font-label text-label-sm uppercase text-primary">Akses</span>
            <h1 class="mt-gutter-xs font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Manajemen Pengguna</h1>
            <p class="mt-gutter-xs font-body text-body-md text-on-surface-variant">Kelola akun admin dan editor portal.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-gutter-sm bg-primary text-on-primary hover:bg-primary-hover px-gutter-lg py-2.5 rounded-sm font-label text-label-lg transition-colors duration-state-change ease-state-change">
            <x-icon name="add" class="text-title-md" />
            <span>Tambah Pengguna</span>
        </a>
    </div>

    <form action="{{ route('admin.users.index') }}" method="GET" role="search" class="mb-gutter-md flex flex-col sm:flex-row gap-gutter-sm">
        <label for="user-search" class="sr-only">Cari pengguna</label>
        <input id="user-search" type="search" name="q" value="{{ $search }}" placeholder="Cari nama atau email..." class="w-full max-w-md bg-surface-container-lowest border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-sm px-gutter-md py-2.5 font-body text-body-md text-on-surface">
        <label for="user-role" class="sr-only">Filter role</label>
        <select id="user-role" name="role" class="bg-surface-container-lowest border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-sm px-gutter-md py-2.5 font-body text-body-md text-on-surface">
            <option value="">Semua role</option>
            <option value="admin" @selected($role === 'admin')>Admin</option>
            <option value="editor" @selected($role === 'editor')>Editor</option>
        </select>
        <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm bg-surface-container-lowest text-primary border border-primary hover:bg-surface-container-low px-gutter-lg py-2.5 rounded-sm font-label text-label-lg">Cari</button>
    </form>

    <div class="bg-surface-container-lowest border border-outline-variant rounded-sm overflow-x-auto">
        <table class="min-w-full text-left">
            <thead class="bg-surface-container-low border-b border-outline-variant">
                <tr>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Nama</th>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Email</th>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Role</th>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Dibuat</th>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($users as $user)
                    <tr class="hover:bg-surface-container-low transition-colors duration-state-change ease-state-change">
                        <td class="px-gutter-md py-gutter-sm font-body text-body-md text-on-surface">{{ $user->name }}</td>
                        <td class="px-gutter-md py-gutter-sm font-body text-body-md text-on-surface">{{ $user->email }}</td>
                        <td class="px-gutter-md py-gutter-sm">
                            <span class="inline-flex rounded-sm bg-surface-container-low border border-outline-variant px-gutter-sm py-gutter-xs font-label text-label-sm text-on-surface">{{ ucfirst($user->role) }}</span>
                        </td>
                        <td class="px-gutter-md py-gutter-sm font-body text-body-md text-on-surface-variant tabular-nums">{{ $user->created_at?->translatedFormat('j M Y') }}</td>
                        <td class="px-gutter-md py-gutter-sm">
                            <div class="flex items-center justify-end gap-gutter-sm">
                                <a href="{{ route('admin.users.edit', $user) }}" class="font-label text-label-lg text-primary hover:text-primary-hover">Edit</a>
                                @if (! auth()->user()->is($user))
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-label text-label-lg text-error hover:opacity-70">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-gutter-md py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $users->links('pagination.portal', ['entity' => 'pengguna']) }}
@endsection
