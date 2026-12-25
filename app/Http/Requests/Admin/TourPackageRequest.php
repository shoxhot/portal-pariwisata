<?php

namespace App\Http\Requests\Admin;

use App\Models\TourPackage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TourPackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        $package = $this->route('tourPackage');

        if ($package instanceof TourPackage) {
            return $this->user()?->can('update', $package) ?? false;
        }

        return $this->user()?->can('create', TourPackage::class) ?? false;
    }

    protected function prepareForValidation(): void
    {
        $slug = trim((string) $this->input('slug'));

        $this->merge([
            'slug' => $slug !== '' ? $slug : null,
            'is_published' => $this->boolean('is_published'),
        ]);
    }

    public function rules(): array
    {
        $package = $this->route('tourPackage');

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('tour_packages', 'slug')->ignore($package instanceof TourPackage ? $package->id : null)],
            'destination' => ['required', 'string', 'max:255'],
            'duration_days' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0'],
            'summary' => ['nullable', 'string'],
            'description' => ['required', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cover_alt' => ['nullable', 'string', 'max:255'],
            'academic_companion' => ['nullable', 'string', 'max:255'],
            'is_published' => ['boolean'],
            'gallery_images' => ['nullable', 'array', 'max:20'],
            'gallery_images.*' => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'gallery_captions' => ['nullable', 'array'],
            'gallery_captions.*' => ['nullable', 'string', 'max:255'],
            'existing_captions' => ['nullable', 'array'],
            'existing_captions.*' => ['nullable', 'string', 'max:255'],
        ];
    }
}
