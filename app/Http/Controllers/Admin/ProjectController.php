<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesOrderingAndToggle;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProjectRequest;
use App\Models\Project;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProjectController extends Controller
{
    use HandlesOrderingAndToggle;

    public function __construct(
        private readonly FileUploadService $uploads
    ) {}

    public function index(): View
    {
        return view('admin.projects.index', [
            'projects' => Project::query()->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.projects.create', [
            'project' => new Project(['is_active' => true, 'sort_order' => (Project::query()->max('sort_order') ?? 0) + 1]),
        ]);
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Project::query()->create([
            'title' => $data['title'],
            'description' => $data['description'],
            'image_path' => $this->uploads->replaceImage($request->file('image'), 'projects', 'image/Thumbnail.png'),
            'image_alt' => ($data['image_alt'] ?? null) ?: $data['title'],
            'year' => $data['year'],
            'role' => $data['role'],
            'live_url' => $data['live_url'] ?? null,
            'github_url' => $data['github_url'] ?? null,
            'sort_order' => $data['sort_order'] ?? ((Project::query()->max('sort_order') ?? 0) + 1),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.projects.index')->with('success', 'Project created successfully.');
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.edit', [
            'project' => $project,
        ]);
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $data = $request->validated();

        $project->update([
            'title' => $data['title'],
            'description' => $data['description'],
            'image_path' => $this->uploads->replaceImage($request->file('image'), 'projects', $project->image_path),
            'image_alt' => ($data['image_alt'] ?? null) ?: $data['title'],
            'year' => $data['year'],
            'role' => $data['role'],
            'live_url' => $data['live_url'] ?? null,
            'github_url' => $data['github_url'] ?? null,
            'sort_order' => $data['sort_order'] ?? $project->sort_order,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.projects.index')->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $this->uploads->delete($project->image_path);
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Project deleted.');
    }

    public function move(Project $project, string $direction): RedirectResponse
    {
        return $this->moveOrderedModel(Project::class, $project, $direction, 'admin.projects.index');
    }

    public function toggle(Project $project): RedirectResponse
    {
        return $this->toggleModelActive($project, 'admin.projects.index');
    }
}
