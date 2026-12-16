<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'projectsCount' => Project::query()->count(),
            'skillsCount' => Skill::query()->count(),
            'totalMessagesCount' => ContactMessage::query()->count(),
            'unreadMessagesCount' => ContactMessage::query()->where('is_read', false)->count(),
            'latestMessages' => ContactMessage::query()->latest()->take(5)->get(),
        ]);
    }
}
