<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesOrderingAndToggle;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TestimonialRequest;
use App\Models\Testimonial;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    use HandlesOrderingAndToggle;

    public function __construct(
        private readonly FileUploadService $uploads
    ) {}

    public function index(): View
    {
        return view('admin.testimonials.index', [
            'testimonials' => Testimonial::query()->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.testimonials.create', [
            'testimonial' => new Testimonial([
                'rating' => 5,
                'is_active' => true,
                'sort_order' => (Testimonial::query()->max('sort_order') ?? 0) + 1,
            ]),
        ]);
    }

    public function store(TestimonialRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Testimonial::query()->create([
            'author_name' => $data['author_name'],
            'author_role' => $data['author_role'],
            'quote' => $data['quote'],
            'avatar_path' => $this->uploads->replaceImage($request->file('avatar'), 'testimonials', 'image/smile-removebg-preview.png'),
            'rating' => $data['rating'],
            'sort_order' => $data['sort_order'] ?? ((Testimonial::query()->max('sort_order') ?? 0) + 1),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial created successfully.');
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.edit', [
            'testimonial' => $testimonial,
        ]);
    }

    public function update(TestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        $data = $request->validated();

        $testimonial->update([
            'author_name' => $data['author_name'],
            'author_role' => $data['author_role'],
            'quote' => $data['quote'],
            'avatar_path' => $this->uploads->replaceImage($request->file('avatar'), 'testimonials', $testimonial->avatar_path),
            'rating' => $data['rating'],
            'sort_order' => $data['sort_order'] ?? $testimonial->sort_order,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial updated successfully.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $this->uploads->delete($testimonial->avatar_path);
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial deleted.');
    }

    public function move(Testimonial $testimonial, string $direction): RedirectResponse
    {
        return $this->moveOrderedModel(Testimonial::class, $testimonial, $direction, 'admin.testimonials.index');
    }

    public function toggle(Testimonial $testimonial): RedirectResponse
    {
        return $this->toggleModelActive($testimonial, 'admin.testimonials.index');
    }
}
