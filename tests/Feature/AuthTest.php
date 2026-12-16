<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('SecretPass123!'),
        ]);
    }

    public function test_login_page_is_accessible(): void
    {
        $this->get('/login')->assertStatus(200)->assertSee('Admin Sign In');
    }

    public function test_guest_cannot_access_admin_routes(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/settings')->assertRedirect('/login');
        $this->get('/admin/projects')->assertRedirect('/login');
        $this->get('/admin/messages')->assertRedirect('/login');
    }

    public function test_admin_can_login_with_valid_credentials_and_session_regenerates(): void
    {
        $this->createAdmin();
        $oldSessionId = session()->getId();

        $response = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'SecretPass123!',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticated();
        $this->assertNotEquals($oldSessionId, session()->getId());
    }

    public function test_admin_cannot_login_with_wrong_password(): void
    {
        $this->createAdmin();

        $response = $this->from('/login')->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_attempts_are_rate_limited_after_five_tries(): void
    {
        $this->createAdmin();

        for ($i = 1; $i <= 5; $i++) {
            $this->from('/login')->post('/login', [
                'email' => 'admin@example.com',
                'password' => 'wrong-password',
            ])->assertRedirect('/login');
        }

        $sixth = $this->from('/login')->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ]);

        $sixth->assertRedirect('/login');
        $sixth->assertSessionHasErrors('email');
        $this->assertStringContainsString(
            'Too many login attempts',
            session('errors')->first('email')
        );
    }

    public function test_admin_can_logout_and_loses_admin_access(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
        $this->get('/admin')->assertRedirect('/login');
    }
}
