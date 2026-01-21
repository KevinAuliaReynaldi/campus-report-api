<?php

namespace Database\Seeders;

use App\Models\LokasiKampus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LokasiKampusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lokasi = [
            'Kampus 1 (Pusat)',
            'Kampus 2 (Viktor)',
            'Kampus 3 (Witana Harja)',
            'Kampus 4 (Serang)',
        ];

        foreach ($lokasi as $nama) {
            LokasiKampus::create(['nama' => $nama]);
        }
    }
}
