<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Post::class);

        $type = $request->query('type');
        $type = in_array($type, [Post::TYPE_BERITA, Post::TYPE_PENGUMUMAN], true) ? $type : null;

        return view('admin.posts.index', [
            'type' => $type,
            'posts' => Post::query()
                ->when($type, fn ($query) => $query->where('type', $type))
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->paginate(10)
                ->withQueryString(),
        ]);
    }
}
