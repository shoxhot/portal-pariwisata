<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use App\Support\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', StudyProgram::class);

        $search = trim((string) $request->query('q', ''));

        return view('admin.study-programs.index', [
            'search' => $search,
            'programs' => StudyProgram::query()
                ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                    $term = "%{$search}%";
                    $query->whereLike('name', $term)
                        ->orWhereLike('level', $term)
                        ->orWhereLike('description', $term);
                }))
                ->orderBy('name')
                ->paginate(10)
                ->withQueryString(),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', StudyProgram::class);

        return view('admin.study-programs.create', ['program' => new StudyProgram]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = ImageStorage::replace($request->file('image'), 'study-programs', null);

        StudyProgram::create($data);

        return redirect()->route('admin.program-studi.index')->with('status', 'Program studi berhasil disimpan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        Gate::authorize('update', $studyProgram);

        return view('admin.study-programs.edit', ['program' => $studyProgram]);
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = ImageStorage::replace($request->file('image'), 'study-programs', $studyProgram->image);

        $studyProgram->update($data);

        return redirect()->route('admin.program-studi.index')->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        Gate::authorize('delete', $studyProgram);

        ImageStorage::delete($studyProgram->image);
        $studyProgram->delete();

        return redirect()->route('admin.program-studi.index')->with('status', 'Program studi berhasil dihapus.');
    }
}
