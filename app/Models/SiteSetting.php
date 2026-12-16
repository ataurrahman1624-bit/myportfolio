<?php

namespace App\Models;

use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SiteSetting extends Model
{
    protected $fillable = [
        'site_title',
        'meta_description',
        'brand_name',
        'logo_path',
        'hero_eyebrow',
        'hero_greeting',
        'hero_first_name',
        'hero_last_name',
        'hero_rotator_prefix',
        'hero_rotator_words',
        'hero_description',
        'hero_cta_text',
        'hero_image_path',
        'hero_chips',
        'projects_eyebrow',
        'projects_title',
        'projects_description',
        'expertise_eyebrow',
        'expertise_title',
        'testimonials_eyebrow',
        'testimonials_title',
        'about_eyebrow',
        'about_heading_first',
        'about_heading_accent',
        'about_image_path',
        'about_headline_primary',
        'about_headline_muted',
        'about_chips',
        'about_bio',
        'about_cta_text',
        'contact_eyebrow',
        'contact_heading_first',
        'contact_heading_accent',
        'contact_email',
        'resume_path',
        'footer_copyright_name',
        'footer_note',
    ];

    protected function casts(): array
    {
        return [
            'hero_rotator_words' => 'array',
            'hero_chips' => 'array',
            'about_chips' => 'array',
        ];
    }

    /**
     * Return the singleton site settings row, or safe fallback values if not seeded yet.
     */
    public static function current(): self
    {
        return static::query()->first() ?? new static(static::defaults());
    }

    public static function defaults(): array
    {
        return [
            'site_title' => 'Ataur Rahman | Full-stack Developer & Portfolio',
            'meta_description' => 'Ataur Rahman - Full-stack and front-end developer based in Bangladesh. Specializing in Laravel, React, and responsive web development. Building accessible, high-performance websites.',
            'brand_name' => 'Ataur Rahman',
            'logo_path' => 'image/logo.png',
            'hero_eyebrow' => 'Open to new opportunities',
            'hero_greeting' => "Hi, I'm",
            'hero_first_name' => 'Ataur',
            'hero_last_name' => 'Rahman',
            'hero_rotator_prefix' => 'I build',
            'hero_rotator_words' => [
                'responsive websites',
                'React interfaces',
                'Laravel back-ends',
                'accessible experiences',
            ],
            'hero_description' => 'A passionate web developer with expertise in HTML, CSS, JavaScript, and React. I create responsive and user-friendly websites that deliver exceptional user experiences.',
            'hero_cta_text' => 'Contact Me',
            'hero_image_path' => 'image/1 (2).png',
            'hero_chips' => [
                ['icon' => 'bi-braces', 'label' => 'React'],
                ['icon' => 'bi-hdd-network', 'label' => 'Laravel'],
                ['icon' => 'bi-geo-alt-fill', 'label' => 'Bangladesh'],
            ],
            'projects_eyebrow' => '01 — Selected work',
            'projects_title' => 'Featured Projects',
            'projects_description' => 'Here are some of the selected projects that showcase my passion for front-end development.',
            'expertise_eyebrow' => '02 — What I do',
            'expertise_title' => 'Areas of Expertise',
            'about_eyebrow' => '03 — Who I am',
            'about_heading_first' => 'About',
            'about_heading_accent' => 'Me',
            'about_image_path' => 'image/1 (1).png',
            'about_headline_primary' => "Front-end developer\nbased in Bangladesh.",
            'about_headline_muted' => "Mechanical Engineering\nbackground.",
            'about_chips' => ['React.js', 'Webflow', 'Design'],
            'about_bio' => "I am a full-stack developer based in Bangladesh looking for exciting opportunities. I have a Mechanical Engineering background. I like to focus on accessibility when developing. Passionate and curious about solving problems. Currently, I'm exploring Laravel, Webflow and a bit of Designing. While I am not programming, I enjoy playing football, photography and playing Valorant. Learning more to improve skill.",
            'about_cta_text' => 'More About Me',
            'testimonials_eyebrow' => '04 — Kind words',
            'testimonials_title' => 'Testimonials',
            'contact_eyebrow' => '05 — Get in touch',
            'contact_heading_first' => "LET'S",
            'contact_heading_accent' => 'CONNECT',
            'contact_email' => 'ataurrahman1624@gmail.com',
            'resume_path' => null,
            'footer_copyright_name' => 'Ataur Rahman',
            'footer_note' => 'Designed & built in Bangladesh',
        ];
    }

    public function logoUrl(): string
    {
        return MediaUrl::resolve($this->logo_path) ?? asset('image/logo.png');
    }

    public function heroImageUrl(): string
    {
        return MediaUrl::resolve($this->hero_image_path) ?? asset('image/1%20(2).png');
    }

    public function aboutImageUrl(): string
    {
        return MediaUrl::resolve($this->about_image_path) ?? asset('image/1%20(1).png');
    }

    public function resumeUrl(): ?string
    {
        return MediaUrl::resolve($this->resume_path);
    }

    public function hasResume(): bool
    {
        return filled($this->resume_path)
            && Str::endsWith(strtolower($this->resume_path), '.pdf')
            && Storage::disk('public')->exists($this->resume_path);
    }

    public function rotatorWordsPipe(): string
    {
        $words = $this->hero_rotator_words ?: [];

        return implode('|', $words);
    }
}
