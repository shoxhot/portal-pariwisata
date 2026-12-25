<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use App\Support\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PostController extends Controller
{
    public function all(Request $request): View
    {
        Gate::authorize('viewAny', Post::class);

        $type = $request->query('type');
        $type = in_array($type, [Post::TYPE_BERITA, Post::TYPE_PENGUMUMAN], true) ? $type : null;
        $search = trim((string) $request->query('q', ''));

        return view('admin.posts.index', [
            'type' => $type,
            'routePrefix' => null,
            'search' => $search,
            'posts' => Post::query()
                ->when($type, fn ($query) => $query->where('type', $type))
                ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                    $term = "%{$search}%";
                    $query->whereLike('title', $term)
                        ->orWhereLike('excerpt', $term)
                        ->orWhereLike('category', $term)
                        ->orWhereLike('author', $term);
                }))
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->paginate(10)
                ->withQueryString(),
        ]);
    }

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Post::class);

        $type = $this->routeType($request);
        $search = trim((string) $request->query('q', ''));

        return view('admin.posts.index', [
            'type' => $type,
            'routePrefix' => $this->routePrefix($request),
            'search' => $search,
            'posts' => Post::query()
                ->where('type', $type)
                ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                    $term = "%{$search}%";
                    $query->whereLike('title', $term)
                        ->orWhereLike('excerpt', $term)
                        ->orWhereLike('category', $term)
                        ->orWhereLike('author', $term);
                }))
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->paginate(10)
                ->withQueryString(),
        ]);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Post::class);

        $type = $this->routeType($request);
        $post = new Post([
            'type' => $type,
            'author' => 'Redaksi Humas',
            'published_at' => now(),
        ]);

        return view('admin.posts.create', [
            'post' => $post,
            'type' => $type,
            'routePrefix' => $this->routePrefix($request),
        ]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $type = $this->routeType($request);
        $data = $request->validated();
        $data['type'] = $type;
        $data['image'] = ImageStorage::replace($request->file('image'), 'posts', null);

        Post::create($data);

        return redirect()
            ->route($this->routePrefix($request).'.index')
            ->with('status', 'Konten berhasil disimpan.');
    }

    public function edit(Request $request, Post $post): View
    {
        $this->ensureTypeMatches($request, $post);
        Gate::authorize('update', $post);

        return view('admin.posts.edit', [
            'post' => $post,
            'type' => $this->routeType($request),
            'routePrefix' => $this->routePrefix($request),
        ]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $this->ensureTypeMatches($request, $post);

        $data = $request->validated();
        $data['image'] = ImageStorage::replace($request->file('image'), 'posts', $post->image);

        $post->update($data);

        return redirect()
            ->route($this->routePrefix($request).'.index')
            ->with('status', 'Konten berhasil diperbarui.');
    }

    public function destroy(Request $request, Post $post): RedirectResponse
    {
        $this->ensureTypeMatches($request, $post);
        Gate::authorize('delete', $post);

        ImageStorage::delete($post->image);
        $post->delete();

        return redirect()
            ->route($this->routePrefix($request).'.index')
            ->with('status', 'Konten berhasil dihapus.');
    }

    private function routeType(Request $request): string
    {
        return str_contains((string) $request->route()?->getName(), 'admin.pengumuman.')
            ? Post::TYPE_PENGUMUMAN
            : Post::TYPE_BERITA;
    }

    private function routePrefix(Request $request): string
    {
        return $this->routeType($request) === Post::TYPE_PENGUMUMAN
            ? 'admin.pengumuman'
            : 'admin.berita';
    }

    private function ensureTypeMatches(Request $request, Post $post): void
    {
        abort_if($post->type !== $this->routeType($request), 404);
    }
}
