<?php

namespace Tests\Feature\Auth;

use App\Models\Kolektor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_email_verification_prompt_redirects_kolektor_to_dashboard(): void
    {
        $kolektor = Kolektor::factory()->create();

        $response = $this->actingAs($kolektor)->get('/verify-email');

        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_email_verification_verify_route_redirects_kolektor_to_dashboard(): void
    {
        $kolektor = Kolektor::factory()->create();

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $kolektor->id, 'hash' => sha1($kolektor->Email)]
        );

        $response = $this->actingAs($kolektor)->get($verificationUrl);

        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_email_verification_notification_redirects_kolektor_to_dashboard(): void
    {
        $kolektor = Kolektor::factory()->create();

        $response = $this->actingAs($kolektor)->post('/email/verification-notification');

        $response->assertRedirect(route('dashboard', absolute: false));
    }
}
