<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Kolektor;
use App\Models\Wishlist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WishlistControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_wishlist(): void
    {
        $response = $this->get(route('wishlist.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_wishlist_index_displays_only_authenticated_kolektor_items(): void
    {
        $kolektor = Kolektor::factory()->create();
        $otherKolektor = Kolektor::factory()->create();
        $kategori = Kategori::factory()->create(['nama_kategori' => 'Supercar']);

        Wishlist::factory()->create([
            'kolektor_id' => $kolektor->id,
            'kategori_id' => $kategori->id,
            'nama_wishlist' => 'Ferrari F40',
            'budget' => 250000,
            'prioritas' => 'Tinggi',
            'status' => 'Belum',
        ]);

        Wishlist::factory()->create([
            'kolektor_id' => $otherKolektor->id,
            'kategori_id' => $kategori->id,
            'nama_wishlist' => 'Hidden Target',
        ]);

        $response = $this->actingAs($kolektor)->get(route('wishlist.index'));

        $response->assertOk();
        $response->assertSee('Ferrari F40');
        $response->assertSee('Supercar');
        $response->assertSee('Rp 250.000');
        $response->assertDontSee('Hidden Target');
    }

    public function test_wishlist_create_page_renders_with_categories(): void
    {
        $kolektor = Kolektor::factory()->create();
        $kategori = Kategori::factory()->create(['nama_kategori' => 'JDM']);

        $response = $this->actingAs($kolektor)->get(route('wishlist.create'));

        $response->assertOk();
        $response->assertSee($kategori->nama_kategori);
    }

    public function test_wishlist_item_can_be_stored_with_valid_data(): void
    {
        $kolektor = Kolektor::factory()->create();
        $kategori = Kategori::factory()->create();

        $response = $this->actingAs($kolektor)->post(route('wishlist.store'), [
            'kategori_id' => $kategori->id,
            'nama_wishlist' => 'Lamborghini Countach',
            'budget' => 300000,
            'prioritas' => 'Tinggi',
            'status' => 'Booked',
            'catatan' => 'Sudah DP seller',
        ]);

        $response->assertRedirect(route('wishlist.index'));
        $response->assertSessionHas('success', 'Wishlist Berhasil Ditambahkan.');
        $this->assertDatabaseHas('wishlists', [
            'kolektor_id' => $kolektor->id,
            'kategori_id' => $kategori->id,
            'nama_wishlist' => 'Lamborghini Countach',
            'budget' => 300000,
            'prioritas' => 'Tinggi',
            'status' => 'Booked',
            'catatan' => 'Sudah DP seller',
        ]);
    }

    public function test_wishlist_store_validates_required_and_enum_fields(): void
    {
        $kolektor = Kolektor::factory()->create();
        $kategori = Kategori::factory()->create();

        $this->actingAs($kolektor)
            ->post(route('wishlist.store'), [])
            ->assertSessionHasErrors(['kategori_id', 'nama_wishlist', 'budget', 'prioritas', 'status']);

        $this->actingAs($kolektor)
            ->post(route('wishlist.store'), [
                'kategori_id' => $kategori->id,
                'nama_wishlist' => 'Civic Type R',
                'budget' => 100000,
                'prioritas' => 'Invalid',
                'status' => 'Invalid',
            ])
            ->assertSessionHasErrors(['prioritas', 'status']);

        $this->assertDatabaseCount('wishlists', 0);
    }

    public function test_wishlist_edit_page_renders_for_owner(): void
    {
        $kolektor = Kolektor::factory()->create();
        $wishlist = Wishlist::factory()->create([
            'kolektor_id' => $kolektor->id,
            'nama_wishlist' => 'Toyota Supra MK4',
        ]);

        $response = $this->actingAs($kolektor)->get(route('wishlist.edit', $wishlist));

        $response->assertOk();
        $response->assertSee('Toyota Supra MK4');
    }

    public function test_wishlist_item_can_be_updated_by_owner(): void
    {
        $kolektor = Kolektor::factory()->create();
        $newKategori = Kategori::factory()->create();
        $wishlist = Wishlist::factory()->create([
            'kolektor_id' => $kolektor->id,
            'nama_wishlist' => 'Old Wish',
            'status' => 'Belum',
        ]);

        $response = $this->actingAs($kolektor)->put(route('wishlist.update', $wishlist), [
            'kategori_id' => $newKategori->id,
            'nama_wishlist' => 'Updated Wish',
            'budget' => 175000,
            'prioritas' => 'Rendah',
            'status' => 'Dapat',
            'catatan' => 'Sudah checkout',
        ]);

        $response->assertRedirect(route('wishlist.index'));
        $response->assertSessionHas('success', 'Wishlist Berhasil Diperbarui.');
        $this->assertDatabaseHas('wishlists', [
            'id' => $wishlist->id,
            'kategori_id' => $newKategori->id,
            'nama_wishlist' => 'Updated Wish',
            'budget' => 175000,
            'prioritas' => 'Rendah',
            'status' => 'Dapat',
            'catatan' => 'Sudah checkout',
        ]);
    }

    public function test_wishlist_item_can_be_deleted_by_owner(): void
    {
        $kolektor = Kolektor::factory()->create();
        $wishlist = Wishlist::factory()->create(['kolektor_id' => $kolektor->id]);

        $response = $this->actingAs($kolektor)->from(route('wishlist.index'))->delete(route('wishlist.destroy', $wishlist));

        $response->assertRedirect(route('wishlist.index'));
        $response->assertSessionHas('success', 'Wishlist Berhasil Dihapus.');
        $this->assertModelMissing($wishlist);
    }

    public function test_other_kolektor_cannot_edit_update_or_delete_wishlist_item(): void
    {
        $owner = Kolektor::factory()->create();
        $intruder = Kolektor::factory()->create();
        $wishlist = Wishlist::factory()->create([
            'kolektor_id' => $owner->id,
            'nama_wishlist' => 'Protected Wish',
        ]);

        $this->actingAs($intruder)
            ->get(route('wishlist.edit', $wishlist))
            ->assertForbidden();

        $this->actingAs($intruder)
            ->put(route('wishlist.update', $wishlist), [
                'kategori_id' => $wishlist->kategori_id,
                'nama_wishlist' => 'Hacked Wish',
                'budget' => 1000,
                'prioritas' => 'Tinggi',
                'status' => 'Dapat',
            ])
            ->assertForbidden();

        $this->actingAs($intruder)
            ->delete(route('wishlist.destroy', $wishlist))
            ->assertForbidden();

        $this->assertDatabaseHas('wishlists', [
            'id' => $wishlist->id,
            'nama_wishlist' => 'Protected Wish',
        ]);
    }
}
