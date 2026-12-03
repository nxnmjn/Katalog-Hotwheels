<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Koleksi;
use App\Models\Kolektor;
use App\Models\Wishlist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_dashboard(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_dashboard_displays_kolektor_summary_without_laravel_logo(): void
    {
        $kolektor = Kolektor::factory()->create(['NamaKolektor' => 'Budi Collector']);
        $otherKolektor = Kolektor::factory()->create();
        $kategori = Kategori::factory()->create(['nama_kategori' => 'JDM']);

        Koleksi::factory()->create([
            'kolektor_id' => $kolektor->id,
            'kategori_id' => $kategori->id,
            'nama_item' => 'Nissan Silvia S15',
            'HargaBeli' => 50000,
            'HargaGorengan' => 120000,
        ]);

        Koleksi::factory()->create([
            'kolektor_id' => $otherKolektor->id,
            'kategori_id' => $kategori->id,
            'nama_item' => 'Hidden Koleksi',
            'HargaBeli' => 999000,
            'HargaGorengan' => 999000,
        ]);

        Wishlist::factory()->create([
            'kolektor_id' => $kolektor->id,
            'kategori_id' => $kategori->id,
            'status' => 'Belum',
        ]);

        Wishlist::factory()->create([
            'kolektor_id' => $kolektor->id,
            'kategori_id' => $kategori->id,
            'status' => 'Dapat',
        ]);

        $response = $this->actingAs($kolektor)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Hotwheels Collector');
        $response->assertSee('Budi Collector');
        $response->assertSee('1 Item');
        $response->assertSee('Rp 50.000');
        $response->assertSee('Rp 120.000');
        $response->assertSee('Nissan Silvia S15');
        $response->assertDontSee('Katalog-Hotwheels');
        $response->assertDontSee('Hidden Koleksi');
        $response->assertDontSee('<svg', false);
    }
}
