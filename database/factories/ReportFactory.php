<?php

namespace Database\Factories;

use App\Models\LokasiKampus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Report>
 */
class ReportFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::inRandomOrder()->first()->id ?? User::factory(),
            'kategori' => fake()->randomElement(['Fasilitas kampus', 'Keamanan', 'Administrasi', 'Dosen', 'Lingkungan', 'Lainnya']),
            'deskripsi' => fake()->paragraph(),
            'foto' => null,
            'status' => fake()->randomElement(['pending', 'diproses', 'selesai']), // Adjusted to match migration enum
            'notes_balasan' => fake()->sentence(),
            'lokasi_kampus_id' => LokasiKampus::inRandomOrder()->first()->id ?? LokasiKampus::factory(),
        ];
    }
}
