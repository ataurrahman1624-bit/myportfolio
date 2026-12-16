<?php

namespace App\Http\Requests\Admin;

use App\Services\FileUploadService;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteSettingRequest extends FormRequest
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
            // SEO & Brand
            'site_title' => ['required', 'string', 'max:180'],
            'meta_description' => ['required', 'string', 'max:500'],
            'brand_name' => ['required', 'string', 'max:100'],
            'logo_image' => FileUploadService::imageRules(),

            // Hero
            'hero_eyebrow' => ['required', 'string', 'max:120'],
            'hero_greeting' => ['required', 'string', 'max:60'],
            'hero_first_name' => ['required', 'string', 'max:60'],
            'hero_last_name' => ['required', 'string', 'max:60'],
            'hero_rotator_prefix' => ['required', 'string', 'max:60'],
            'hero_rotator_words_input' => ['required', 'string', 'max:500'],
            'hero_description' => ['required', 'string', 'max:1000'],
            'hero_cta_text' => ['required', 'string', 'max:60'],
            'hero_image' => FileUploadService::imageRules(),
            'hero_chip_icons' => ['nullable', 'array'],
            'hero_chip_icons.*' => ['nullable', 'string', 'max:60'],
            'hero_chip_labels' => ['nullable', 'array'],
            'hero_chip_labels.*' => ['nullable', 'string', 'max:60'],

            // Section Headings
            'projects_eyebrow' => ['required', 'string', 'max:100'],
            'projects_title' => ['required', 'string', 'max:120'],
            'projects_description' => ['required', 'string', 'max:500'],
            'expertise_eyebrow' => ['required', 'string', 'max:100'],
            'expertise_title' => ['required', 'string', 'max:120'],
            'testimonials_eyebrow' => ['required', 'string', 'max:100'],
            'testimonials_title' => ['required', 'string', 'max:120'],

            // About
            'about_eyebrow' => ['required', 'string', 'max:100'],
            'about_heading_first' => ['required', 'string', 'max:60'],
            'about_heading_accent' => ['required', 'string', 'max:60'],
            'about_image' => FileUploadService::imageRules(),
            'about_headline_primary' => ['required', 'string', 'max:255'],
            'about_headline_muted' => ['required', 'string', 'max:255'],
            'about_chips_input' => ['nullable', 'string', 'max:300'],
            'about_bio' => ['required', 'string', 'max:2500'],
            'about_cta_text' => ['required', 'string', 'max:60'],

            // Contact & Footer
            'contact_eyebrow' => ['required', 'string', 'max:100'],
            'contact_heading_first' => ['required', 'string', 'max:60'],
            'contact_heading_accent' => ['required', 'string', 'max:60'],
            'contact_email' => ['required', 'email', 'max:180'],
            'resume_file' => FileUploadService::pdfRules(),
            'remove_resume' => ['nullable', 'boolean'],
            'footer_copyright_name' => ['required', 'string', 'max:120'],
            'footer_note' => ['required', 'string', 'max:180'],
        ];
    }

    /**
     * Parse newline/pipe/comma-delimited text inputs into clean string arrays.
     *
     * @return list<string>
     */
    public static function splitList(?string $raw, string $pattern = '/[\r\n,|]+/'): array
    {
        if (blank($raw)) {
            return [];
        }

        return array_values(array_filter(
            array_map('trim', preg_split($pattern, $raw) ?: []),
            fn (string $item) => $item !== ''
        ));
    }
}
