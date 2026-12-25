@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')

@section('content')
    <div class="mb-gutter-lg">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Manajemen Pengguna</h1>
        <p class="mt-gutter-xs font-body text-body-md text-on-surface-variant">Daftar akun admin dan editor portal.</p>
    </div>

    <div class="overflow-x-auto rounded-lg border border-outline-variant bg-surface-container-lowest">
        <table class="min-w-full divide-y divide-outline-variant text-left">
            <thead class="bg-surface-container-low">
                <tr>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-lg text-on-surface-variant">Nama</th>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-lg text-on-surface-variant">Email</th>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-lg text-on-surface-variant">Role</th>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-lg text-on-surface-variant">Dibuat</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($users as $user)
                    <tr>
                        <td class="px-gutter-md py-gutter-sm font-body text-body-md text-on-surface">{{ $user->name }}</td>
                        <td class="px-gutter-md py-gutter-sm font-body text-body-md text-on-surface">{{ $user->email }}</td>
                        <td class="px-gutter-md py-gutter-sm">
                            <span class="inline-flex rounded-full bg-surface-container px-gutter-sm py-1 font-label text-label-sm text-on-surface">{{ ucfirst($user->role) }}</span>
                        </td>
                        <td class="px-gutter-md py-gutter-sm font-body text-body-md text-on-surface-variant">{{ $user->created_at?->translatedFormat('j M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-gutter-md py-gutter-lg text-center font-body text-body-md text-on-surface-variant">Belum ada pengguna.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-gutter-md">
        {{ $users->links() }}
    </div>
@endsection
