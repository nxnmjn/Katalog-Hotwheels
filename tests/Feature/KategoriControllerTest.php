<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Kolektor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KategoriControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_kategori(): void
    {
        $response = $this->get(route('kategori.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_kategori_index_renders_existing_categories(): void
    {
        $kolektor = Kolektor::factory()->create();
        Kategori::factory()->create(['nama_kategori' => 'JDM Classic']);

        $response = $this->actingAs($kolektor)->get(route('kategori.index'));

        $response->assertOk();
        $response->assertSee('JDM Classic');
    }

    public function test_kategori_can_be_stored_with_valid_data(): void
    {
        $kolektor = Kolektor::factory()->create();

        $response = $this->actingAs($kolektor)->from(route('kategori.index'))->post(route('kategori.store'), [
            'nama_kategori' => 'Muscle Car',
            'deskripsi' => 'Mobil otot Amerika',
        ]);

        $response->assertRedirect(route('kategori.index'));
        $response->assertSessionHas('success', 'Kategori Berhasil Ditambahkan.');
        $this->assertDatabaseHas('kategori', [
            'nama_kategori' => 'Muscle Car',
            'deskripsi' => 'Mobil otot Amerika',
        ]);
    }

    public function test_kategori_store_validates_required_and_unique_nama_kategori(): void
    {
        $kolektor = Kolektor::factory()->create();
        Kategori::factory()->create(['nama_kategori' => 'Supercar']);

        $this->actingAs($kolektor)
            ->post(route('kategori.store'), ['nama_kategori' => ''])
            ->assertSessionHasErrors('nama_kategori');

        $this->actingAs($kolektor)
            ->post(route('kategori.store'), ['nama_kategori' => 'Supercar'])
            ->assertSessionHasErrors('nama_kategori');

        $this->assertDatabaseCount('kategori', 1);
    }

    public function test_kategori_edit_page_renders_selected_category(): void
    {
        $kolektor = Kolektor::factory()->create();
        $kategori = Kategori::factory()->create(['nama_kategori' => 'Fantasy']);

        $response = $this->actingAs($kolektor)->get(route('kategori.edit', $kategori));

        $response->assertOk();
        $response->assertSee('Fantasy');
        $response->assertSee('Update Kategori');
    }

    public function test_kategori_can_be_updated_and_keeps_own_name(): void
    {
        $kolektor = Kolektor::factory()->create();
        $kategori = Kategori::factory()->create([
            'nama_kategori' => 'Motorcycle',
            'deskripsi' => 'Lama',
        ]);

        $response = $this->actingAs($kolektor)->put(route('kategori.update', $kategori), [
            'nama_kategori' => 'Motorcycle',
            'deskripsi' => 'Motor sport dan klasik',
        ]);

        $response->assertRedirect(route('kategori.index'));
        $response->assertSessionHas('success', 'Kategori Berhasil Diperbarui.');
        $this->assertDatabaseHas('kategori', [
            'id' => $kategori->id,
            'nama_kategori' => 'Motorcycle',
            'deskripsi' => 'Motor sport dan klasik',
        ]);
    }

    public function test_kategori_can_be_deleted(): void
    {
        $kolektor = Kolektor::factory()->create();
        $kategori = Kategori::factory()->create();

        $response = $this->actingAs($kolektor)->from(route('kategori.index'))->delete(route('kategori.destroy', $kategori));

        $response->assertRedirect(route('kategori.index'));
        $response->assertSessionHas('success', 'Kategori Berhasil Dihapus.');
        $this->assertModelMissing($kategori);
    }
}
