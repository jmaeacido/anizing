<?php

namespace Tests\Feature;

use App\Models\RegistrationInvite;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_requires_authentication(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_valid_invitation_creates_account_and_cannot_be_reused(): void
    {
        $token = 'a-long-single-use-invitation-token';
        $invite = RegistrationInvite::create([
            'email' => 'viewer@example.com',
            'token_hash' => hash('sha256', $token),
            'expires_at' => now()->addHour(),
        ]);

        $this->post("/register/{$token}", [
            'name' => 'Viewer',
            'email' => 'viewer@example.com',
            'password' => 'strong-password-123',
            'password_confirmation' => 'strong-password-123',
        ])->assertRedirect('/');

        $this->assertAuthenticated();
        $this->assertNotNull($invite->fresh()->used_at);
        $this->post('/logout');
        $this->get("/register/{$token}")->assertNotFound();
    }

    public function test_login_authenticates_user(): void
    {
        User::factory()->create(['email' => 'owner@example.com', 'password' => 'strong-password-123']);
        $this->post('/login', ['email' => 'owner@example.com', 'password' => 'strong-password-123'])
            ->assertRedirect('/');
        $this->assertAuthenticated();
    }
}
