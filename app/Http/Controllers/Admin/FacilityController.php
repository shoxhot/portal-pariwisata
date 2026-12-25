<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use App\Support\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Facility::class);

        $search = trim((string) $request->query('q', ''));

        return view('admin.facilities.index', [
            'search' => $search,
            'facilities' => Facility::query()
                ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                    $term = "%{$search}%";
                    $query->whereLike('name', $term)->orWhereLike('description', $term);
                }))
                ->orderBy('name')
                ->paginate(10)
                ->withQueryString(),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Facility::class);

        return view('admin.facilities.create', ['facility' => new Facility]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = ImageStorage::replace($request->file('image'), 'facilities', null);

        Facility::create($data);

        return redirect()->route('admin.fasilitas.index')->with('status', 'Fasilitas berhasil disimpan.');
    }

    public function edit(Facility $facility): View
    {
        Gate::authorize('update', $facility);

        return view('admin.facilities.edit', ['facility' => $facility]);
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = ImageStorage::replace($request->file('image'), 'facilities', $facility->image);

        $facility->update($data);

        return redirect()->route('admin.fasilitas.index')->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        Gate::authorize('delete', $facility);

        ImageStorage::delete($facility->image);
        $facility->delete();

        return redirect()->route('admin.fasilitas.index')->with('status', 'Fasilitas berhasil dihapus.');
    }
}
