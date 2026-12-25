@extends('layouts.admin')

@section('title', 'Kelola Berita & Pengumuman')

@section('content')
    <div class="mb-gutter-lg">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Berita &amp; Pengumuman</h1>
        <p class="mt-gutter-xs font-body text-body-md text-on-surface-variant">Kelola konten berita dan pengumuman kampus.</p>
    </div>

    <nav aria-label="Filter jenis konten" class="mb-gutter-md flex flex-wrap gap-gutter-sm">
        <a href="{{ route('admin.posts.index') }}" class="rounded-sm px-gutter-md py-gutter-xs font-label text-label-lg {{ $type === null ? 'bg-primary text-on-primary' : 'border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low' }}">Semua</a>
        <a href="{{ route('admin.posts.index', ['type' => 'berita']) }}" class="rounded-sm px-gutter-md py-gutter-xs font-label text-label-lg {{ $type === 'berita' ? 'bg-primary text-on-primary' : 'border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low' }}">Berita</a>
        <a href="{{ route('admin.posts.index', ['type' => 'pengumuman']) }}" class="rounded-sm px-gutter-md py-gutter-xs font-label text-label-lg {{ $type === 'pengumuman' ? 'bg-primary text-on-primary' : 'border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low' }}">Pengumuman</a>
    </nav>

    <div class="overflow-x-auto rounded-lg border border-outline-variant bg-surface-container-lowest">
        <table class="min-w-full divide-y divide-outline-variant text-left">
            <thead class="bg-surface-container-low">
                <tr>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-lg text-on-surface-variant">Judul</th>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-lg text-on-surface-variant">Jenis</th>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-lg text-on-surface-variant">Kategori</th>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-lg text-on-surface-variant">Terbit</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($posts as $post)
                    <tr>
                        <td class="px-gutter-md py-gutter-sm">
                            <p class="font-body text-body-md text-on-surface">{{ $post->title }}</p>
                            <p class="font-body text-label-sm text-on-surface-variant">{{ $post->slug }}</p>
                        </td>
                        <td class="px-gutter-md py-gutter-sm">
                            <span class="inline-flex rounded-full bg-surface-container px-gutter-sm py-1 font-label text-label-sm text-on-surface">{{ ucfirst($post->type) }}</span>
                        </td>
                        <td class="px-gutter-md py-gutter-sm font-body text-body-md text-on-surface-variant">{{ $post->category ?? '—' }}</td>
                        <td class="px-gutter-md py-gutter-sm font-body text-body-md text-on-surface-variant">{{ $post->published_at?->translatedFormat('j M Y') ?? 'Draft' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-gutter-md py-gutter-lg text-center font-body text-body-md text-on-surface-variant">Belum ada konten.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-gutter-md">
        {{ $posts->links() }}
    </div>
@endsection
