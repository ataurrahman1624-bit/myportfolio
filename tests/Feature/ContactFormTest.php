<?php

namespace Tests\Feature;

use App\Mail\NewContactMessageMail;
use App\Models\ContactMessage;
use Database\Seeders\PortfolioContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PortfolioContentSeeder::class);
    }

    public function test_contact_form_validates_required_fields(): void
    {
        $response = $this->postJson('/contact', [
            'name' => 'A',
            'email' => 'not-an-email',
            'subject' => '',
            'message' => 'hi',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'subject', 'message']);
        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_honeypot_blocks_spam_silently_without_saving(): void
    {
        Mail::fake();

        $response = $this->postJson('/contact', [
            'name' => 'Spam Bot',
            'email' => 'bot@example.com',
            'subject' => 'Cheap offers',
            'message' => 'Visit our spam website right now.',
            'website' => 'https://spam.example',
        ]);

        $response->assertStatus(201)->assertJsonPath('status', 'ok');
        $this->assertDatabaseCount('contact_messages', 0);
        Mail::assertNothingSent();
    }

    public function test_valid_ajax_contact_submission_saves_message_and_sends_mail(): void
    {
        Mail::fake();

        $response = $this->postJson('/contact', [
            'name' => 'Jane Client',
            'email' => 'jane@example.com',
            'subject' => 'Website Redesign',
            'message' => 'Looking for a Laravel developer for our site.',
            'website' => '',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('status', 'ok');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Jane Client',
            'email' => 'jane@example.com',
            'subject' => 'Website Redesign',
            'is_read' => false,
        ]);

        Mail::assertSent(NewContactMessageMail::class);
    }

    public function test_standard_form_submission_redirects_back_with_flash_message(): void
    {
        Mail::fake();

        $response = $this->post('/contact', [
            'name' => 'John Client',
            'email' => 'john@example.com',
            'subject' => 'Consulting',
            'message' => 'Need help migrating a static site to Laravel.',
        ]);

        $response->assertRedirect('/#contact');
        $response->assertSessionHas('contact_success');
        $this->assertSame(1, ContactMessage::query()->count());
    }

    public function test_contact_form_is_rate_limited_to_five_per_minute_per_ip(): void
    {
        Mail::fake();

        $payload = [
            'name' => 'Rate Tester',
            'email' => 'rate@example.com',
            'subject' => 'Rate Limit Test',
            'message' => 'Testing the 5 requests per minute rate limit.',
        ];

        for ($i = 1; $i <= 5; $i++) {
            $this->postJson('/contact', $payload)->assertStatus(201);
        }

        $this->postJson('/contact', $payload)->assertStatus(429);
    }
}
