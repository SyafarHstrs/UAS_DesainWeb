<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'introduction_title' => ['nullable', 'string', 'max:255'],
            'introduction_texts' => ['nullable', 'string'],
            'history_text' => ['nullable', 'string'],
            'vision' => ['nullable', 'string'],
            'values_text' => ['nullable', 'string'],
            'leadership_text' => ['nullable', 'string'],
            'hero_image_alt' => ['nullable', 'string', 'max:255'],
            'contact_address' => ['nullable', 'string', 'max:500'],
            'contact_email' => ['nullable', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:100'],
            'contact_map_label' => ['nullable', 'string', 'max:255'],
        ];
    }
}
