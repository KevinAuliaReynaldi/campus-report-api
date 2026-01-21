<?php

namespace Database\Seeders;

use App\Models\Fakultas;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FakultasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kampus1 = \App\Models\LokasiKampus::where('nama', 'Kampus 1 (Pusat)')->first();
        $kampus2 = \App\Models\LokasiKampus::where('nama', 'Kampus 2 (Viktor)')->first();
        $kampus3 = \App\Models\LokasiKampus::where('nama', 'Kampus 3 (Witana Harja)')->first();
        $kampus4 = \App\Models\LokasiKampus::where('nama', 'Kampus 4 (Serang)')->first();

        // KAMPUS 1 (PAMULANG)
        if ($kampus1) {
            Fakultas::updateOrCreate(
                ['nama' => 'Fakultas Ekonomi dan Bisnis', 'lokasi_kampus_id' => $kampus1->id],
                ['nama' => 'Fakultas Ekonomi dan Bisnis', 'lokasi_kampus_id' => $kampus1->id]
            );
        }

        // KAMPUS 2 (VIKTOR)
        if ($kampus2) {
            Fakultas::updateOrCreate(
                ['nama' => 'Fakultas Pascasarjana', 'lokasi_kampus_id' => $kampus2->id],
                ['nama' => 'Fakultas Pascasarjana', 'lokasi_kampus_id' => $kampus2->id]
            );
            Fakultas::updateOrCreate(
                ['nama' => 'Fakultas Hukum', 'lokasi_kampus_id' => $kampus2->id],
                ['nama' => 'Fakultas Hukum', 'lokasi_kampus_id' => $kampus2->id]
            );
            Fakultas::updateOrCreate(
                ['nama' => 'Fakultas Keguruan dan Ilmu Pendidikan', 'lokasi_kampus_id' => $kampus2->id],
                ['nama' => 'Fakultas Keguruan dan Ilmu Pendidikan', 'lokasi_kampus_id' => $kampus2->id]
            );
            Fakultas::updateOrCreate(
                ['nama' => 'Fakultas Sastra', 'lokasi_kampus_id' => $kampus2->id],
                ['nama' => 'Fakultas Sastra', 'lokasi_kampus_id' => $kampus2->id]
            );
            Fakultas::updateOrCreate(
                ['nama' => 'Fakultas Agama Islam', 'lokasi_kampus_id' => $kampus2->id],
                ['nama' => 'Fakultas Agama Islam', 'lokasi_kampus_id' => $kampus2->id]
            );
            Fakultas::updateOrCreate(
                ['nama' => 'Fakultas Ilmu Komputer', 'lokasi_kampus_id' => $kampus2->id],
                ['nama' => 'Fakultas Ilmu Komputer', 'lokasi_kampus_id' => $kampus2->id]
            );
            Fakultas::updateOrCreate(
                ['nama' => 'Fakultas Ilmu Komunikasi', 'lokasi_kampus_id' => $kampus2->id],
                ['nama' => 'Fakultas Ilmu Komunikasi', 'lokasi_kampus_id' => $kampus2->id]
            );
            Fakultas::updateOrCreate(
                ['nama' => 'Fakultas Teknik', 'lokasi_kampus_id' => $kampus2->id],
                ['nama' => 'Fakultas Teknik', 'lokasi_kampus_id' => $kampus2->id]
            );
        }

        // KAMPUS 3 (WITANA HARJA)
        if ($kampus3) {
            Fakultas::updateOrCreate(
                ['nama' => 'Fakultas Teknik', 'lokasi_kampus_id' => $kampus3->id],
                ['nama' => 'Fakultas Teknik', 'lokasi_kampus_id' => $kampus3->id]
            );
            Fakultas::updateOrCreate(
                ['nama' => 'Fakultas Matematika dan Ilmu Pengetahuan Alam', 'lokasi_kampus_id' => $kampus3->id],
                ['nama' => 'Fakultas Matematika dan Ilmu Pengetahuan Alam', 'lokasi_kampus_id' => $kampus3->id]
            );
        }

        // KAMPUS 4 (SERANG)
        if ($kampus4) {
            Fakultas::updateOrCreate(
                ['nama' => 'Fakultas Ekonomi dan Bisnis', 'lokasi_kampus_id' => $kampus4->id],
                ['nama' => 'Fakultas Ekonomi dan Bisnis', 'lokasi_kampus_id' => $kampus4->id]
            );
            Fakultas::updateOrCreate(
                ['nama' => 'Fakultas Hukum', 'lokasi_kampus_id' => $kampus4->id],
                ['nama' => 'Fakultas Hukum', 'lokasi_kampus_id' => $kampus4->id]
            );
            Fakultas::updateOrCreate(
                ['nama' => 'Fakultas Ilmu Komputer', 'lokasi_kampus_id' => $kampus4->id],
                ['nama' => 'Fakultas Ilmu Komputer', 'lokasi_kampus_id' => $kampus4->id]
            );
            Fakultas::updateOrCreate(
                ['nama' => 'Fakultas Teknik', 'lokasi_kampus_id' => $kampus4->id],
                ['nama' => 'Fakultas Teknik', 'lokasi_kampus_id' => $kampus4->id]
            );
            Fakultas::updateOrCreate(
                ['nama' => 'Fakultas Matematika dan Ilmu Pengetahuan Alam', 'lokasi_kampus_id' => $kampus4->id],
                ['nama' => 'Fakultas Matematika dan Ilmu Pengetahuan Alam', 'lokasi_kampus_id' => $kampus4->id]
            );
            Fakultas::updateOrCreate(
                ['nama' => 'Fakultas Ilmu Sosial dan Ilmu Politik', 'lokasi_kampus_id' => $kampus4->id],
                ['nama' => 'Fakultas Ilmu Sosial dan Ilmu Politik', 'lokasi_kampus_id' => $kampus4->id]
            );
        }
    }
}
