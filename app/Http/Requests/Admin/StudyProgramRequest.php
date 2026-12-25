<?php

namespace App\Http\Requests\Admin;

use App\Models\StudyProgram;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        $program = $this->route('studyProgram');

        if ($program instanceof StudyProgram) {
            return $this->user()?->can('update', $program) ?? false;
        }

        return $this->user()?->can('create', StudyProgram::class) ?? false;
    }

    protected function prepareForValidation(): void
    {
        $slug = trim((string) $this->input('slug'));

        $this->merge([
            'slug' => $slug !== '' ? $slug : null,
        ]);
    }

    public function rules(): array
    {
        $program = $this->route('studyProgram');

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('study_programs', 'slug')->ignore($program instanceof StudyProgram ? $program->id : null)],
            'level' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
