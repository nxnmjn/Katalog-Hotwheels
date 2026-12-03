<?php

namespace Tests\Feature\Auth;

use App\Models\Kolektor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PasswordConfirmationTest extends TestCase
{
    use RefreshDatabase;

    public function test_confirm_password_screen_can_be_rendered(): void
    {
        $kolektor = Kolektor::factory()->create();

        $response = $this->actingAs($kolektor)->get('/confirm-password');

        $response->assertStatus(200);
    }

    public function test_password_can_be_confirmed(): void
    {
        $kolektor = Kolektor::factory()->create();

        $response = $this->actingAs($kolektor)->post('/confirm-password', [
            'password' => 'password',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();
    }

    public function test_password_is_not_confirmed_with_invalid_password(): void
    {
        $kolektor = Kolektor::factory()->create();

        $response = $this->actingAs($kolektor)->post('/confirm-password', [
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors();
    }
}
