<?php

namespace Tests\Feature\Console;

use App\Mail\RegistrationInvitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Tests\TestCase;

class CreateRegistrationInviteTest extends TestCase
{
    use RefreshDatabase;

    public function test_email_address_creates_an_invitation_and_sends_the_registration_link(): void
    {
        config(['app.url' => 'https://anizing.kaila-app.com']);
        $this->travelTo('2026-12-08 10:00:00');
        Str::createRandomStringsUsing(fn (): string => str_repeat('a', 48));
        Mail::fake();

        try {
            $this->artisan('anizing:invite', [
                'email' => 'viewer@example.com',
                '--hours' => 24,
            ])
                ->expectsOutput('Invitation emailed to viewer@example.com.')
                ->expectsOutput('Expires in 24 hours and can be used once.')
                ->assertSuccessful();
        } finally {
            Str::createRandomStringsNormally();
        }

        $this->assertDatabaseHas('registration_invites', [
            'email' => 'viewer@example.com',
            'token_hash' => hash('sha256', str_repeat('a', 48)),
            'expires_at' => '2026-12-09 10:00:00',
        ]);

        Mail::assertSent(RegistrationInvitation::class, function (RegistrationInvitation $mail): bool {
            return $mail->hasTo('viewer@example.com')
                && str_ends_with($mail->registrationUrl, '/register/'.str_repeat('a', 48))
                && $mail->expiresInHours === 24;
        });
    }
}
