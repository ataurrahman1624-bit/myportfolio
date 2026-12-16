<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesOrderingAndToggle;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SkillRequest;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SkillController extends Controller
{
    use HandlesOrderingAndToggle;

    public function index(): View
    {
        return view('admin.skills.index', [
            'skills' => Skill::query()->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.skills.create', [
            'skill' => new Skill(['is_active' => true, 'sort_order' => (Skill::query()->max('sort_order') ?? 0) + 1]),
        ]);
    }

    public function store(SkillRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Skill::query()->create([
            'name' => $data['name'],
            'sort_order' => $data['sort_order'] ?? ((Skill::query()->max('sort_order') ?? 0) + 1),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.skills.index')->with('success', 'Skill created successfully.');
    }

    public function edit(Skill $skill): View
    {
        return view('admin.skills.edit', [
            'skill' => $skill,
        ]);
    }

    public function update(SkillRequest $request, Skill $skill): RedirectResponse
    {
        $data = $request->validated();

        $skill->update([
            'name' => $data['name'],
            'sort_order' => $data['sort_order'] ?? $skill->sort_order,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.skills.index')->with('success', 'Skill updated successfully.');
    }

    public function destroy(Skill $skill): RedirectResponse
    {
        $skill->delete();

        return redirect()->route('admin.skills.index')->with('success', 'Skill deleted.');
    }

    public function move(Skill $skill, string $direction): RedirectResponse
    {
        return $this->moveOrderedModel(Skill::class, $skill, $direction, 'admin.skills.index');
    }

    public function toggle(Skill $skill): RedirectResponse
    {
        return $this->toggleModelActive($skill, 'admin.skills.index');
    }
}
