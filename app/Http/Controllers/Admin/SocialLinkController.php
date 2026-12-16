<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesOrderingAndToggle;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SocialLinkRequest;
use App\Models\SocialLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SocialLinkController extends Controller
{
    use HandlesOrderingAndToggle;

    public function index(): View
    {
        return view('admin.social-links.index', [
            'socialLinks' => SocialLink::query()->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.social-links.create', [
            'socialLink' => new SocialLink([
                'show_in_contact' => true,
                'is_active' => true,
                'sort_order' => (SocialLink::query()->max('sort_order') ?? 0) + 1,
            ]),
        ]);
    }

    public function store(SocialLinkRequest $request): RedirectResponse
    {
        $data = $request->validated();

        SocialLink::query()->create([
            'platform' => $data['platform'],
            'url' => $data['url'],
            'icon_class' => $data['icon_class'],
            'show_in_hero' => $request->boolean('show_in_hero'),
            'show_in_contact' => $request->boolean('show_in_contact'),
            'show_in_drawer' => $request->boolean('show_in_drawer'),
            'sort_order' => $data['sort_order'] ?? ((SocialLink::query()->max('sort_order') ?? 0) + 1),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.social-links.index')->with('success', 'Social link created successfully.');
    }

    public function edit(SocialLink $socialLink): View
    {
        return view('admin.social-links.edit', [
            'socialLink' => $socialLink,
        ]);
    }

    public function update(SocialLinkRequest $request, SocialLink $socialLink): RedirectResponse
    {
        $data = $request->validated();

        $socialLink->update([
            'platform' => $data['platform'],
            'url' => $data['url'],
            'icon_class' => $data['icon_class'],
            'show_in_hero' => $request->boolean('show_in_hero'),
            'show_in_contact' => $request->boolean('show_in_contact'),
            'show_in_drawer' => $request->boolean('show_in_drawer'),
            'sort_order' => $data['sort_order'] ?? $socialLink->sort_order,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.social-links.index')->with('success', 'Social link updated successfully.');
    }

    public function destroy(SocialLink $socialLink): RedirectResponse
    {
        $socialLink->delete();

        return redirect()->route('admin.social-links.index')->with('success', 'Social link deleted.');
    }

    public function move(SocialLink $socialLink, string $direction): RedirectResponse
    {
        return $this->moveOrderedModel(SocialLink::class, $socialLink, $direction, 'admin.social-links.index');
    }

    public function toggle(SocialLink $socialLink): RedirectResponse
    {
        return $this->toggleModelActive($socialLink, 'admin.social-links.index');
    }
}
