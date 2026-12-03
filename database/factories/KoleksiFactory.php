<?php

namespace Database\Factories;

use App\Models\Kategori;
use App\Models\Koleksi;
use App\Models\Kolektor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Koleksi>
 */
class KoleksiFactory extends Factory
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
            'nama_item' => fake()->words(3, true),
            'TahunRilis' => fake()->numberBetween(1968, (int) date('Y')),
            'kondisi' => fake()->randomElement(['Card Mint', 'Loose', 'Card Rusak', 'Custom']),
            'HargaBeli' => fake()->numberBetween(20000, 100000),
            'HargaGorengan' => fake()->numberBetween(100000, 300000),
            'catatan' => fake()->optional()->sentence(),
        ];
    }
}
