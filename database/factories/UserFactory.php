<?php

namespace Database\Factories;

use App\Models\Fakultas;
use App\Models\LokasiKampus;
use App\Models\Prodi;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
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
            'name' => fake()->name(),
            'nim' => fake()->unique()->numerify('########'),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),

            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'role' => fake()->randomElement(['admin_prodi', 'mahasiswa']), // Adjusted to match migration enum
            'lokasi_kampus_id' => LokasiKampus::inRandomOrder()->first()->id ?? LokasiKampus::factory(),
            'fakultas_id' => Fakultas::inRandomOrder()->first()->id ?? Fakultas::factory(),
            'prodi_id' => Prodi::inRandomOrder()->first()->id ?? Prodi::factory(),
            'profile_photo' => fake()->image(),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
