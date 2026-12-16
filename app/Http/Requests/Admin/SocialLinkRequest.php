<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SocialLinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'platform' => ['required', 'string', 'max:60'],
            'url' => ['required', 'url', 'max:255'],
            'icon_class' => ['required', 'string', 'max:80'],
            'show_in_hero' => ['nullable', 'boolean'],
            'show_in_contact' => ['nullable', 'boolean'],
            'show_in_drawer' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
