<?php

namespace Tests\Feature;

use App\Models\Kolektor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $kolektor = Kolektor::factory()->create();

        $response = $this
            ->actingAs($kolektor)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $kolektor = Kolektor::factory()->create();

        $response = $this
            ->actingAs($kolektor)
            ->patch('/profile', [
                'NamaKolektor' => 'Test Kolektor',
                'Email' => 'test@example.com',
                'NoHp' => '081234567890',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $kolektor->refresh();

        $this->assertSame('Test Kolektor', $kolektor->NamaKolektor);
        $this->assertSame('test@example.com', $kolektor->Email);
        $this->assertSame('081234567890', $kolektor->NoHp);
    }

    public function test_profile_update_allows_keeping_the_same_email(): void
    {
        $kolektor = Kolektor::factory()->create();

        $response = $this
            ->actingAs($kolektor)
            ->patch('/profile', [
                'NamaKolektor' => 'Updated Name',
                'Email' => $kolektor->Email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertSame('Updated Name', $kolektor->refresh()->NamaKolektor);
    }

    public function test_user_can_delete_their_account(): void
    {
        $kolektor = Kolektor::factory()->create();

        $response = $this
            ->actingAs($kolektor)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($kolektor->fresh());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $kolektor = Kolektor::factory()->create();

        $response = $this
            ->actingAs($kolektor)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertNotNull($kolektor->fresh());
    }
}
