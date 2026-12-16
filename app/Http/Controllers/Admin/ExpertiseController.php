<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesOrderingAndToggle;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ExpertiseRequest;
use App\Http\Requests\Admin\UpdateSiteSettingRequest;
use App\Models\Expertise;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ExpertiseController extends Controller
{
    use HandlesOrderingAndToggle;

    public function index(): View
    {
        return view('admin.expertises.index', [
            'expertises' => Expertise::query()->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.expertises.create', [
            'expertise' => new Expertise([
                'color_theme' => 'purple',
                'icon_class' => 'bi-code-slash',
                'is_active' => true,
                'sort_order' => (Expertise::query()->max('sort_order') ?? 0) + 1,
            ]),
        ]);
    }

    public function store(ExpertiseRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Expertise::query()->create([
            'title' => $data['title'],
            'description' => $data['description'],
            'icon_class' => $data['icon_class'],
            'color_theme' => $data['color_theme'],
            'tags' => UpdateSiteSettingRequest::splitList($data['tags_input'] ?? '', '/[\r\n,]+/'),
            'sort_order' => $data['sort_order'] ?? ((Expertise::query()->max('sort_order') ?? 0) + 1),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.expertises.index')->with('success', 'Expertise card created successfully.');
    }

    public function edit(Expertise $expertise): View
    {
        return view('admin.expertises.edit', [
            'expertise' => $expertise,
        ]);
    }

    public function update(ExpertiseRequest $request, Expertise $expertise): RedirectResponse
    {
        $data = $request->validated();

        $expertise->update([
            'title' => $data['title'],
            'description' => $data['description'],
            'icon_class' => $data['icon_class'],
            'color_theme' => $data['color_theme'],
            'tags' => UpdateSiteSettingRequest::splitList($data['tags_input'] ?? '', '/[\r\n,]+/'),
            'sort_order' => $data['sort_order'] ?? $expertise->sort_order,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.expertises.index')->with('success', 'Expertise card updated successfully.');
    }

    public function destroy(Expertise $expertise): RedirectResponse
    {
        $expertise->delete();

        return redirect()->route('admin.expertises.index')->with('success', 'Expertise card deleted.');
    }

    public function move(Expertise $expertise, string $direction): RedirectResponse
    {
        return $this->moveOrderedModel(Expertise::class, $expertise, $direction, 'admin.expertises.index');
    }

    public function toggle(Expertise $expertise): RedirectResponse
    {
        return $this->toggleModelActive($expertise, 'admin.expertises.index');
    }
}
