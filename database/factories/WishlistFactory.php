<?php

namespace Database\Factories;

use App\Models\Kategori;
use App\Models\Kolektor;
use App\Models\Wishlist;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Wishlist>
 */
class WishlistFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kolektor_id' => Kolektor::factory(),
            'kategori_id' => Kategori::factory(),
            'nama_wishlist' => fake()->words(3, true),
            'budget' => fake()->numberBetween(50000, 500000),
            'prioritas' => fake()->randomElement(['Tinggi', 'Sedang', 'Rendah']),
            'status' => fake()->randomElement(['Dapat', 'Booked', 'Belum']),
            'catatan' => fake()->optional()->sentence(),
        ];
    }
}
