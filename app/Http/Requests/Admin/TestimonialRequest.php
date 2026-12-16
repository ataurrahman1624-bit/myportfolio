<?php

namespace App\Http\Requests\Admin;

use App\Services\FileUploadService;
use Illuminate\Foundation\Http\FormRequest;

class TestimonialRequest extends FormRequest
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
            'author_name' => ['required', 'string', 'max:120'],
            'author_role' => ['required', 'string', 'max:150'],
            'quote' => ['required', 'string', 'max:2000'],
            'avatar' => FileUploadService::imageRules(),
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
