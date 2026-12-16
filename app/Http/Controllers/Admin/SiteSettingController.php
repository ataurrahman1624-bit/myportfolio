<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSiteSettingRequest;
use App\Models\SiteSetting;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function __construct(
        private readonly FileUploadService $uploads
    ) {}

    public function edit(): View
    {
        $setting = SiteSetting::current();

        return view('admin.settings.edit', [
            'setting' => $setting,
        ]);
    }

    public function update(UpdateSiteSettingRequest $request): RedirectResponse
    {
        $setting = SiteSetting::query()->first();

        if (! $setting) {
            $setting = new SiteSetting(SiteSetting::defaults());
        }

        $data = $request->validated();

        $chips = [];
        $icons = $data['hero_chip_icons'] ?? [];
        $labels = $data['hero_chip_labels'] ?? [];
        foreach ($labels as $index => $label) {
            $label = trim((string) $label);
            $icon = trim((string) ($icons[$index] ?? 'bi-code'));
            if ($label !== '') {
                $chips[] = [
                    'icon' => $icon !== '' ? $icon : 'bi-code',
                    'label' => $label,
                ];
            }
        }

        $resumePath = $setting->resume_path;
        if ($request->boolean('remove_resume')) {
            $this->uploads->delete($resumePath);
            $resumePath = null;
        }
        $resumePath = $this->uploads->replacePdf($request->file('resume_file'), 'resumes', $resumePath);

        $setting->fill([
            'site_title' => $data['site_title'],
            'meta_description' => $data['meta_description'],
            'brand_name' => $data['brand_name'],
            'logo_path' => $this->uploads->replaceImage($request->file('logo_image'), 'settings', $setting->logo_path),
            'hero_eyebrow' => $data['hero_eyebrow'],
            'hero_greeting' => $data['hero_greeting'],
            'hero_first_name' => $data['hero_first_name'],
            'hero_last_name' => $data['hero_last_name'],
            'hero_rotator_prefix' => $data['hero_rotator_prefix'],
            'hero_rotator_words' => UpdateSiteSettingRequest::splitList($data['hero_rotator_words_input'], '/[\r\n|]+/'),
            'hero_description' => $data['hero_description'],
            'hero_cta_text' => $data['hero_cta_text'],
            'hero_image_path' => $this->uploads->replaceImage($request->file('hero_image'), 'settings', $setting->hero_image_path),
            'hero_chips' => $chips,
            'projects_eyebrow' => $data['projects_eyebrow'],
            'projects_title' => $data['projects_title'],
            'projects_description' => $data['projects_description'],
            'expertise_eyebrow' => $data['expertise_eyebrow'],
            'expertise_title' => $data['expertise_title'],
            'testimonials_eyebrow' => $data['testimonials_eyebrow'],
            'testimonials_title' => $data['testimonials_title'],
            'about_eyebrow' => $data['about_eyebrow'],
            'about_heading_first' => $data['about_heading_first'],
            'about_heading_accent' => $data['about_heading_accent'],
            'about_image_path' => $this->uploads->replaceImage($request->file('about_image'), 'settings', $setting->about_image_path),
            'about_headline_primary' => $data['about_headline_primary'],
            'about_headline_muted' => $data['about_headline_muted'],
            'about_chips' => UpdateSiteSettingRequest::splitList($data['about_chips_input'] ?? '', '/[\r\n,]+/'),
            'about_bio' => $data['about_bio'],
            'about_cta_text' => $data['about_cta_text'],
            'contact_eyebrow' => $data['contact_eyebrow'],
            'contact_heading_first' => $data['contact_heading_first'],
            'contact_heading_accent' => $data['contact_heading_accent'],
            'contact_email' => $data['contact_email'],
            'resume_path' => $resumePath,
            'footer_copyright_name' => $data['footer_copyright_name'],
            'footer_note' => $data['footer_note'],
        ]);

        $setting->save();

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Site settings updated successfully.');
    }
}
