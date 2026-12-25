<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SambutanRequest;
use App\Http\Requests\Admin\VisiMisiRequest;
use App\Models\Page;
use App\Support\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PageController extends Controller
{
    public function editSambutan(): View
    {
        $page = $this->sambutanPage();
        Gate::authorize('update', $page);

        return view('admin.pages.sambutan', ['page' => $page]);
    }

    public function updateSambutan(SambutanRequest $request): RedirectResponse
    {
        $page = $this->sambutanPage();
        Gate::authorize('update', $page);

        $data = $request->validated();
        $meta = array_merge($page->meta ?? [], [
            'eyebrow' => $data['eyebrow'] ?? null,
            'quote' => $data['quote'],
            'person_name' => $data['person_name'] ?? null,
            'person_role' => $data['person_role'] ?? null,
            'image_alt' => $data['image_alt'] ?? null,
        ]);

        $page->update([
            'title' => $data['title'],
            'body' => $data['body'],
            'image' => ImageStorage::replace($request->file('image'), 'pages', $page->image),
            'meta' => $meta,
        ]);

        return redirect()->route('admin.sambutan.edit')->with('status', 'Sambutan direktur berhasil diperbarui.');
    }

    public function editVisiMisi(): View
    {
        $page = $this->visiMisiPage();
        Gate::authorize('update', $page);

        return view('admin.pages.visi-misi', ['page' => $page]);
    }

    public function updateVisiMisi(VisiMisiRequest $request): RedirectResponse
    {
        $page = $this->visiMisiPage();
        Gate::authorize('update', $page);

        $data = $request->validated();
        $missions = collect(preg_split('/\R/', (string) $data['missions']) ?: [])
            ->map(fn (string $mission) => trim($mission))
            ->filter()
            ->values()
            ->all();

        $meta = array_merge($page->meta ?? [], [
            'eyebrow' => $data['eyebrow'] ?? null,
            'intro' => $data['intro'],
            'vision' => $data['vision'],
            'missions' => $missions,
        ]);

        $page->update([
            'title' => $data['title'],
            'body' => $data['intro'],
            'image' => ImageStorage::replace($request->file('image'), 'pages', $page->image),
            'meta' => $meta,
        ]);

        return redirect()->route('admin.visi-misi.edit')->with('status', 'Visi dan misi berhasil diperbarui.');
    }

    private function sambutanPage(): Page
    {
        return Page::firstOrCreate(
            ['key' => Page::KEY_SAMBUTAN],
            ['title' => 'Sambutan Direktur'],
        );
    }

    private function visiMisiPage(): Page
    {
        return Page::firstOrCreate(
            ['key' => Page::KEY_VISI_MISI],
            ['title' => 'Visi & Misi'],
        );
    }
}
