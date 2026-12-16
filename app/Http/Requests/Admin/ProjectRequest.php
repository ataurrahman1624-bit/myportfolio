<?php

namespace App\Http\Requests\Admin;

use App\Services\FileUploadService;
use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'max:2000'],
            'image' => FileUploadService::imageRules($this->isMethod('POST')),
            'image_alt' => ['nullable', 'string', 'max:200'],
            'year' => ['required', 'string', 'max:20'],
            'role' => ['required', 'string', 'max:120'],
            'live_url' => ['nullable', 'url', 'max:255'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
