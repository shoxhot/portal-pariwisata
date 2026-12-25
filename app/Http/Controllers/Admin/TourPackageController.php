<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TourPackageRequest;
use App\Models\TourGallery;
use App\Models\TourPackage;
use App\Support\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TourPackageController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', TourPackage::class);

        $search = trim((string) $request->query('q', ''));

        return view('admin.tour-packages.index', [
            'search' => $search,
            'packages' => TourPackage::query()
                ->withCount('galleries')
                ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                    $term = "%{$search}%";
                    $query->whereLike('title', $term)
                        ->orWhereLike('destination', $term)
                        ->orWhereLike('summary', $term)
                        ->orWhereLike('description', $term);
                }))
                ->orderByDesc('id')
                ->paginate(10)
                ->withQueryString(),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', TourPackage::class);

        return view('admin.tour-packages.create', [
            'package' => new TourPackage(['is_published' => true, 'duration_days' => 1]),
        ]);
    }

    public function store(TourPackageRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['gallery_images', 'gallery_captions', 'existing_captions']);
        $data['cover_image'] = ImageStorage::replace($request->file('cover_image'), 'tour-packages', null);

        DB::transaction(function () use ($data, $request) {
            $package = TourPackage::create($data);
            $this->storeGalleryUploads($package, $request);
        });

        return redirect()->route('admin.paket-wisata.index')->with('status', 'Paket wisata berhasil disimpan.');
    }

    public function edit(TourPackage $tourPackage): View
    {
        Gate::authorize('update', $tourPackage);
        $tourPackage->load('galleries');

        return view('admin.tour-packages.edit', ['package' => $tourPackage]);
    }

    public function update(TourPackageRequest $request, TourPackage $tourPackage): RedirectResponse
    {
        $data = $request->safe()->except(['gallery_images', 'gallery_captions', 'existing_captions']);
        $data['cover_image'] = ImageStorage::replace($request->file('cover_image'), 'tour-packages', $tourPackage->cover_image);

        DB::transaction(function () use ($data, $request, $tourPackage) {
            $tourPackage->update($data);

            foreach ((array) $request->input('existing_captions', []) as $galleryId => $caption) {
                $tourPackage->galleries()
                    ->whereKey($galleryId)
                    ->update(['caption' => $caption]);
            }

            $this->storeGalleryUploads($tourPackage, $request);
        });

        return redirect()->route('admin.paket-wisata.index')->with('status', 'Paket wisata berhasil diperbarui.');
    }

    public function destroy(TourPackage $tourPackage): RedirectResponse
    {
        Gate::authorize('delete', $tourPackage);
        $tourPackage->load('galleries');

        foreach ($tourPackage->galleries as $gallery) {
            ImageStorage::delete($gallery->image);
        }

        ImageStorage::delete($tourPackage->cover_image);
        $tourPackage->delete();

        return redirect()->route('admin.paket-wisata.index')->with('status', 'Paket wisata berhasil dihapus.');
    }

    public function destroyGallery(TourPackage $tourPackage, TourGallery $tourGallery): RedirectResponse
    {
        Gate::authorize('delete', $tourGallery);
        abort_if($tourGallery->tour_package_id !== $tourPackage->id, 404);

        ImageStorage::delete($tourGallery->image);
        $tourGallery->delete();

        return back()->with('status', 'Foto galeri berhasil dihapus.');
    }

    private function storeGalleryUploads(TourPackage $package, Request $request): void
    {
        $files = $request->file('gallery_images', []);
        $captions = (array) $request->input('gallery_captions', []);

        foreach ($files as $index => $file) {
            if (! $file) {
                continue;
            }

            $path = ImageStorage::store($file, 'tour-galleries');
            $caption = trim((string) ($captions[$index] ?? ''));

            $package->galleries()->create([
                'image' => $path,
                'caption' => $caption !== '' ? $caption : $package->title,
            ]);
        }
    }
}
