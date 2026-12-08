<?php

namespace Tests\Feature\Mail;

use App\Mail\RegistrationInvitation;
use Tests\TestCase;

class RegistrationInvitationTest extends TestCase
{
    public function test_email_renders_the_branded_single_use_invitation(): void
    {
        config(['app.url' => 'https://anizing.kaila-app.com']);
        $mail = new RegistrationInvitation(
            registrationUrl: 'https://anizing.kaila-app.com/register/test-token',
            expiresInHours: 72,
        );

        $mail->assertSeeInHtml('Your anime library is ready.')
            ->assertSeeInHtml('https://anizing.kaila-app.com/anizing-wordmark.png', false)
            ->assertSeeInHtml('https://anizing.kaila-app.com/register/test-token', false)
            ->assertSeeInText('expires in 72 hours')
            ->assertSeeInText('https://anizing.kaila-app.com/register/test-token');
    }
}
