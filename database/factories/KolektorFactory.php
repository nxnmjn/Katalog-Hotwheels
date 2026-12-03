<?php

namespace Database\Factories;

use App\Models\Kolektor;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<Kolektor>
 */
class KolektorFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'NamaKolektor' => fake()->name(),
            'Email' => fake()->unique()->safeEmail(),
            'NoHp' => fake()->numerify('08##########'),
            'Password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }
}
