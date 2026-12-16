<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\User;
use Database\Seeders\PortfolioContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PortfolioContentSeeder::class);
        $this->admin = User::factory()->create();
    }

    public function test_admin_can_create_update_reorder_toggle_and_delete_project_with_upload_cleanup(): void
    {
        Storage::fake('public');

        $png1 = UploadedFile::fake()->createWithContent(
            'first.png',
            file_get_contents(public_path('image/logo.png'))
        );

        // Create
        $this->actingAs($this->admin)
            ->post('/admin/projects', [
                'title' => 'Test Laravel App',
                'description' => 'End-to-end CRUD test project.',
                'year' => '2026',
                'role' => 'Full-Stack Developer',
                'live_url' => 'https://example.com',
                'github_url' => 'https://github.com/example/app',
                'is_active' => '1',
                'image' => $png1,
            ])
            ->assertRedirect('/admin/projects');

        $project = Project::query()->where('title', 'Test Laravel App')->firstOrFail();
        $firstPath = $project->image_path;

        Storage::disk('public')->assertExists($firstPath);
        $this->assertStringNotContainsString('first.png', $firstPath);
        $this->get('/')->assertSee('Test Laravel App');

        // Update + replace image -> old image deleted
        $png2 = UploadedFile::fake()->createWithContent(
            'second.png',
            file_get_contents(public_path('image/Thumbnail.png'))
        );

        $this->actingAs($this->admin)
            ->put("/admin/projects/{$project->id}", [
                'title' => 'Updated Laravel App',
                'description' => 'Updated description.',
                'year' => '2026',
                'role' => 'Lead Developer',
                'is_active' => '1',
                'image' => $png2,
            ])
            ->assertRedirect('/admin/projects');

        $project->refresh();
        $secondPath = $project->image_path;

        $this->assertSame('Updated Laravel App', $project->title);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($secondPath);

        // Move up in sort order
        $this->actingAs($this->admin)
            ->patch("/admin/projects/{$project->id}/move/up")
            ->assertRedirect('/admin/projects');
        $project->refresh();
        $this->assertSame(2, $project->sort_order);

        // Toggle visibility off -> disappears from public site
        $this->actingAs($this->admin)
            ->patch("/admin/projects/{$project->id}/toggle")
            ->assertRedirect('/admin/projects');

        $this->get('/')->assertDontSee('Updated Laravel App');

        // Delete -> row and uploaded file removed
        $this->actingAs($this->admin)
            ->delete("/admin/projects/{$project->id}")
            ->assertRedirect('/admin/projects');

        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
        Storage::disk('public')->assertMissing($secondPath);
    }

    public function test_upload_validation_rejects_disallowed_image_and_fake_pdf(): void
    {
        Storage::fake('public');

        $svg = UploadedFile::fake()->create('vector.svg', 10, 'image/svg+xml');
        $this->actingAs($this->admin)
            ->postJson('/admin/projects', [
                'title' => 'Invalid Image',
                'description' => 'Should fail validation.',
                'year' => '2026',
                'role' => 'Dev',
                'image' => $svg,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('image');

        $fakePdf = UploadedFile::fake()->createWithContent(
            'fake.pdf',
            file_get_contents(public_path('image/logo.png'))
        );

        $this->actingAs($this->admin)
            ->from('/admin/settings')
            ->put('/admin/settings', [
                'site_title' => 'Title',
                'meta_description' => 'Desc',
                'brand_name' => 'Brand',
                'hero_eyebrow' => 'Open',
                'hero_greeting' => 'Hi',
                'hero_first_name' => 'A',
                'hero_last_name' => 'B',
                'hero_rotator_prefix' => 'Build',
                'hero_rotator_words_input' => 'sites',
                'hero_description' => 'Desc',
                'hero_cta_text' => 'Contact',
                'projects_eyebrow' => '01',
                'projects_title' => 'Projects',
                'projects_description' => 'Desc',
                'expertise_eyebrow' => '02',
                'expertise_title' => 'Expertise',
                'testimonials_eyebrow' => '04',
                'testimonials_title' => 'Testimonials',
                'about_eyebrow' => '03',
                'about_heading_first' => 'About',
                'about_heading_accent' => 'Me',
                'about_headline_primary' => 'Headline',
                'about_headline_muted' => 'Muted',
                'about_bio' => 'Bio',
                'about_cta_text' => 'More',
                'contact_eyebrow' => '05',
                'contact_heading_first' => 'LETS',
                'contact_heading_accent' => 'CONNECT',
                'contact_email' => 'me@example.com',
                'footer_copyright_name' => 'Owner',
                'footer_note' => 'Built',
                'resume_file' => $fakePdf,
            ])
            ->assertRedirect('/admin/settings')
            ->assertSessionHasErrors('resume_file');
    }

    public function test_admin_messages_inbox_marks_read_toggles_and_deletes(): void
    {
        $message = ContactMessage::query()->create([
            'name' => 'Inbox Tester',
            'email' => 'inbox@example.com',
            'subject' => 'Hello Inbox',
            'message' => 'Checking read/unread state.',
            'ip_address' => '127.0.0.1',
            'is_read' => false,
        ]);

        // Show auto-marks as read
        $this->actingAs($this->admin)
            ->get("/admin/messages/{$message->id}")
            ->assertStatus(200)
            ->assertSee('Hello Inbox');

        $message->refresh();
        $this->assertTrue($message->is_read);
        $this->assertNotNull($message->read_at);

        // Toggle back to unread
        $this->actingAs($this->admin)
            ->patch("/admin/messages/{$message->id}/toggle-read")
            ->assertRedirect();

        $message->refresh();
        $this->assertFalse($message->is_read);
        $this->assertNull($message->read_at);

        // Delete
        $this->actingAs($this->admin)
            ->delete("/admin/messages/{$message->id}")
            ->assertRedirect('/admin/messages');

        $this->assertDatabaseMissing('contact_messages', ['id' => $message->id]);
    }
}
