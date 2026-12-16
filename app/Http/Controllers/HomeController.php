<?php

namespace App\Http\Controllers;

use App\Models\Expertise;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Skill;
use App\Models\SocialLink;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Render the public portfolio page using database-driven content.
     */
    public function index(): View
    {
        $setting = SiteSetting::current();
        $skills = Skill::active()->ordered()->get();
        $projects = Project::active()->ordered()->get();
        $expertises = Expertise::active()->ordered()->get();
        $testimonials = Testimonial::active()->ordered()->get();
        $socialLinks = SocialLink::active()->ordered()->get();

        return view('pages.home', [
            'setting' => $setting,
            'skills' => $skills,
            'projects' => $projects,
            'expertises' => $expertises,
            'testimonials' => $testimonials,
            'heroSocials' => $socialLinks->where('show_in_hero', true)->values(),
            'contactSocials' => $socialLinks->where('show_in_contact', true)->values(),
            'drawerSocials' => $socialLinks->where('show_in_drawer', true)->values(),
        ]);
    }
}
