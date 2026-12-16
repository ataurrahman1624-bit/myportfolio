<?php

namespace Database\Seeders;

use App\Models\Expertise;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Skill;
use App\Models\SocialLink;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class PortfolioContentSeeder extends Seeder
{
    /**
     * Seed all initial portfolio content from the original static site.
     */
    public function run(): void
    {
        SiteSetting::query()->updateOrCreate(
            ['id' => 1],
            SiteSetting::defaults()
        );

        $skills = [
            'React.js',
            'Laravel',
            'PHP',
            'JavaScript',
            'TypeScript',
            'Bootstrap',
            'Tailwind',
            'MySQL',
            'Docker',
            'Webflow',
            'Accessibility',
        ];

        foreach ($skills as $index => $name) {
            Skill::query()->updateOrCreate(
                ['name' => $name],
                [
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }

        $projects = [
            [
                'title' => 'Creating a High-Performance Personal Portfolio Website',
                'description' => 'This project involves designing and developing a fast, modern, and responsive personal portfolio website to showcase skills, projects, and professional identity with a clean and user-friendly experience.',
                'image_path' => 'image/Screenshot 2026-03-18 214229.png',
                'image_alt' => 'Personal portfolio website screenshot',
                'year' => '2025',
                'role' => 'Front-end Developer',
                'live_url' => 'https://github.com/ataurrahman/portfolio',
                'github_url' => 'https://github.com/ataurrahman/portfolio',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'EcoBazar – Organic eCommerce Website Design',
                'description' => 'A clean and modern eCommerce design for organic products, focused on easy navigation and a smooth user experience.',
                'image_path' => 'image/Thumbnail.png',
                'image_alt' => 'EcoBazar eCommerce website thumbnail',
                'year' => '2026',
                'role' => 'Full-Stack Developer',
                'live_url' => 'https://github.com/ataurrahman/ecobazar',
                'github_url' => 'https://github.com/ataurrahman/ecobazar',
                'sort_order' => 2,
                'is_active' => true,
            ],
        ];

        foreach ($projects as $project) {
            Project::query()->updateOrCreate(
                ['title' => $project['title']],
                $project
            );
        }

        $expertises = [
            [
                'title' => 'Backend Engineer',
                'description' => 'Expert in Laravel ecosystem, building RESTful APIs, microservices, and complex server-side logic.',
                'icon_class' => 'bi-terminal-fill',
                'color_theme' => 'purple',
                'tags' => ['Laravel 11', 'PHP 8.3', 'MySQL', 'Redis', 'Queue Management'],
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Frontend Development',
                'description' => 'Creating responsive, performant interfaces with modern JavaScript frameworks and best practices.',
                'icon_class' => 'bi-layers-fill',
                'color_theme' => 'pink',
                'tags' => ['Bootstrap', 'Tailwind', 'jQuery', 'React', 'TypeScript', 'Livewire', 'Vue.js'],
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'DevOps & Cloud',
                'description' => 'Automating deployments, managing infrastructure, and ensuring scalable cloud solutions.',
                'icon_class' => 'bi-lightning-charge-fill',
                'color_theme' => 'orange',
                'tags' => ['Docker', 'AWS', 'GitHub Actions', 'Laravel Forge', 'DigitalOcean'],
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Security & Testing',
                'description' => 'Implementing robust security measures and comprehensive testing strategies for reliable applications.',
                'icon_class' => 'bi-shield-fill-check',
                'color_theme' => 'cyan',
                'tags' => ['OAuth', 'JWT', 'PHPUnit', 'Pest', 'Security Audits'],
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($expertises as $expertise) {
            Expertise::query()->updateOrCreate(
                ['title' => $expertise['title']],
                $expertise
            );
        }

        Testimonial::query()->updateOrCreate(
            ['author_name' => 'Sarah Mitchell'],
            [
                'author_role' => 'CEO, TechStart Solutions',
                'quote' => 'Working with Ataur was an incredible experience. His attention to detail and ability to transform our vision into a stunning website exceeded our expectations. The project was delivered on time and the results were outstanding. Highly recommended!',
                'avatar_path' => 'image/smile-removebg-preview.png',
                'rating' => 5,
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        $socialLinks = [
            [
                'platform' => 'LinkedIn',
                'url' => 'https://www.linkedin.com/in/ataur-rahman',
                'icon_class' => 'bi-linkedin',
                'show_in_hero' => true,
                'show_in_contact' => true,
                'show_in_drawer' => true,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'platform' => 'GitHub',
                'url' => 'https://github.com/ataurrahman',
                'icon_class' => 'bi-github',
                'show_in_hero' => true,
                'show_in_contact' => true,
                'show_in_drawer' => false,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'platform' => 'X',
                'url' => 'https://x.com/ataurrahman',
                'icon_class' => 'bi-twitter-x',
                'show_in_hero' => false,
                'show_in_contact' => true,
                'show_in_drawer' => false,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'platform' => 'Instagram',
                'url' => 'https://www.instagram.com/ataurrahman',
                'icon_class' => 'bi-instagram',
                'show_in_hero' => false,
                'show_in_contact' => true,
                'show_in_drawer' => true,
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'platform' => 'Behance',
                'url' => 'https://www.behance.net/ataurrahman',
                'icon_class' => 'bi-behance',
                'show_in_hero' => false,
                'show_in_contact' => false,
                'show_in_drawer' => true,
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($socialLinks as $social) {
            SocialLink::query()->updateOrCreate(
                ['platform' => $social['platform']],
                $social
            );
        }
    }
}
