<?php

namespace App\Http\Requests\Admin;

use App\Models\HeroSlide;
use Illuminate\Foundation\Http\FormRequest;

class HeroSlideRequest extends FormRequest
{
    public function authorize(): bool
    {
        $slide = $this->route('heroSlide');

        if ($slide instanceof HeroSlide) {
            return $this->user()?->can('update', $slide) ?? false;
        }

        return $this->user()?->can('create', HeroSlide::class) ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'order' => $this->filled('order') ? $this->input('order') : 0,
        ]);
    }

    public function rules(): array
    {
        $slide = $this->route('heroSlide');

        return [
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string'],
            'image' => [$slide instanceof HeroSlide ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'order' => ['required', 'integer', 'min:0'],
        ];
    }
}
