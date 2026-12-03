<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Koleksi;
use App\Models\Kolektor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KoleksiControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_koleksi(): void
    {
        $response = $this->get(route('koleksi.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_koleksi_index_displays_only_authenticated_kolektor_items(): void
    {
        $kolektor = Kolektor::factory()->create();
        $otherKolektor = Kolektor::factory()->create();
        $kategori = Kategori::factory()->create(['nama_kategori' => 'JDM']);

        Koleksi::factory()->create([
            'kolektor_id' => $kolektor->id,
            'kategori_id' => $kategori->id,
            'nama_item' => 'Nissan Skyline R34',
            'kondisi' => 'Card Mint',
            'HargaBeli' => 50000,
            'HargaGorengan' => 150000,
        ]);

        Koleksi::factory()->create([
            'kolektor_id' => $otherKolektor->id,
            'kategori_id' => $kategori->id,
            'nama_item' => 'Secret Other Item',
        ]);

        $response = $this->actingAs($kolektor)->get(route('koleksi.index'));

        $response->assertOk();
        $response->assertSee('Nissan Skyline R34');
        $response->assertSee('JDM');
        $response->assertSee('+Rp 100.000');
        $response->assertDontSee('Secret Other Item');
    }

    public function test_koleksi_create_page_renders_with_categories(): void
    {
        $kolektor = Kolektor::factory()->create();
        $kategori = Kategori::factory()->create(['nama_kategori' => 'Supercar']);

        $response = $this->actingAs($kolektor)->get(route('koleksi.create'));

        $response->assertOk();
        $response->assertSee($kategori->nama_kategori);
    }

    public function test_koleksi_item_can_be_stored_with_valid_data(): void
    {
        $kolektor = Kolektor::factory()->create();
        $kategori = Kategori::factory()->create();

        $response = $this->actingAs($kolektor)->post(route('koleksi.store'), [
            'kategori_id' => $kategori->id,
            'nama_item' => 'Porsche 911 GT3 RS',
            'TahunRilis' => 2024,
            'kondisi' => 'Card Mint',
            'HargaBeli' => 60000,
            'HargaGorengan' => 180000,
            'catatan' => 'Super Treasure Hunt',
        ]);

        $response->assertRedirect(route('koleksi.index'));
        $response->assertSessionHas('success', 'Diecast Berhasil Ditambahkan.');

        $this->assertDatabaseHas('koleksi', [
            'kolektor_id' => $kolektor->id,
            'kategori_id' => $kategori->id,
            'nama_item' => 'Porsche 911 GT3 RS',
            'TahunRilis' => 2024,
            'kondisi' => 'Card Mint',
            'HargaBeli' => 60000,
            'HargaGorengan' => 180000,
            'catatan' => 'Super Treasure Hunt',
        ]);
    }

    public function test_koleksi_store_validates_required_fields(): void
    {
        $kolektor = Kolektor::factory()->create();

        $response = $this->actingAs($kolektor)->post(route('koleksi.store'), []);

        $response->assertSessionHasErrors([
            'kategori_id',
            'nama_item',
            'kondisi',
            'HargaBeli',
            'HargaGorengan',
        ]);
        $this->assertDatabaseCount('koleksi', 0);
    }

    public function test_koleksi_store_rejects_invalid_kondisi(): void
    {
        $kolektor = Kolektor::factory()->create();
        $kategori = Kategori::factory()->create();

        $response = $this->actingAs($kolektor)->post(route('koleksi.store'), [
            'kategori_id' => $kategori->id,
            'nama_item' => 'Honda Civic EG',
            'kondisi' => 'InvalidCondition',
            'HargaBeli' => 30000,
            'HargaGorengan' => 50000,
        ]);

        $response->assertSessionHasErrors('kondisi');
        $this->assertDatabaseCount('koleksi', 0);
    }

    public function test_koleksi_edit_page_renders_for_owner(): void
    {
        $kolektor = Kolektor::factory()->create();
        $koleksi = Koleksi::factory()->create([
            'kolektor_id' => $kolektor->id,
            'nama_item' => 'Mazda RX-7',
        ]);

        $response = $this->actingAs($kolektor)->get(route('koleksi.edit', $koleksi));

        $response->assertOk();
        $response->assertSee('Mazda RX-7');
    }

    public function test_koleksi_item_can_be_updated_by_owner(): void
    {
        $kolektor = Kolektor::factory()->create();
        $newKategori = Kategori::factory()->create();
        $koleksi = Koleksi::factory()->create([
            'kolektor_id' => $kolektor->id,
            'nama_item' => 'Old Name',
            'kondisi' => 'Card Mint',
        ]);

        $response = $this->actingAs($kolektor)->put(route('koleksi.update', $koleksi), [
            'kategori_id' => $newKategori->id,
            'nama_item' => 'Updated Skyline',
            'TahunRilis' => 2023,
            'kondisi' => 'Loose',
            'HargaBeli' => 45000,
            'HargaGorengan' => 95000,
            'catatan' => 'Unriveted',
        ]);

        $response->assertRedirect(route('koleksi.index'));
        $response->assertSessionHas('success', 'Diecast Berhasil Diperbarui!.');

        $this->assertDatabaseHas('koleksi', [
            'id' => $koleksi->id,
            'kategori_id' => $newKategori->id,
            'nama_item' => 'Updated Skyline',
            'TahunRilis' => 2023,
            'kondisi' => 'Loose',
            'HargaBeli' => 45000,
            'HargaGorengan' => 95000,
            'catatan' => 'Unriveted',
        ]);
    }

    public function test_koleksi_item_can_be_deleted_by_owner(): void
    {
        $kolektor = Kolektor::factory()->create();
        $koleksi = Koleksi::factory()->create(['kolektor_id' => $kolektor->id]);

        $response = $this->actingAs($kolektor)->delete(route('koleksi.destroy', $koleksi));

        $response->assertRedirect(route('koleksi.index'));
        $response->assertSessionHas('success', 'Diecast Berhasil Dihapus.');
        $this->assertModelMissing($koleksi);
    }

    public function test_other_kolektor_cannot_edit_update_or_delete_koleksi_item(): void
    {
        $owner = Kolektor::factory()->create();
        $intruder = Kolektor::factory()->create();
        $koleksi = Koleksi::factory()->create([
            'kolektor_id' => $owner->id,
            'nama_item' => 'Protected Item',
        ]);

        $this->actingAs($intruder)
            ->get(route('koleksi.edit', $koleksi))
            ->assertForbidden();

        $this->actingAs($intruder)
            ->put(route('koleksi.update', $koleksi), [
                'kategori_id' => $koleksi->kategori_id,
                'nama_item' => 'Hacked Item',
                'kondisi' => 'Loose',
                'HargaBeli' => 1000,
                'HargaGorengan' => 2000,
            ])
            ->assertForbidden();

        $this->actingAs($intruder)
            ->delete(route('koleksi.destroy', $koleksi))
            ->assertForbidden();

        $this->assertDatabaseHas('koleksi', [
            'id' => $koleksi->id,
            'nama_item' => 'Protected Item',
        ]);
    }
}
