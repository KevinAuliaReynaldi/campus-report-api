<?php

namespace Database\Seeders;

use App\Models\Fakultas;
use App\Models\Prodi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProdiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // KAMPUS 1 (PAMULANG)
        $kampus1 = \App\Models\LokasiKampus::where('nama', 'Kampus 1 (Pusat)')->first();
        if ($kampus1) {
            $fakultasEkonomi1 = Fakultas::where('nama', 'Fakultas Ekonomi dan Bisnis')->where('lokasi_kampus_id', $kampus1->id)->first();
            if ($fakultasEkonomi1) {
                Prodi::updateOrCreate(
                    ['nama' => 'Manajemen (S-1)', 'fakultas_id' => $fakultasEkonomi1->id],
                    ['nama' => 'Manajemen (S-1)', 'fakultas_id' => $fakultasEkonomi1->id]
                );
                Prodi::updateOrCreate(
                    ['nama' => 'Akuntansi (S-1)', 'fakultas_id' => $fakultasEkonomi1->id],
                    ['nama' => 'Akuntansi (S-1)', 'fakultas_id' => $fakultasEkonomi1->id]
                );
            }
        }

        // KAMPUS 2 (VIKTOR)
        $kampus2 = \App\Models\LokasiKampus::where('nama', 'Kampus 2 (Viktor)')->first();
        if ($kampus2) {
            $fakultasPascasarjana = Fakultas::where('nama', 'Fakultas Pascasarjana')->where('lokasi_kampus_id', $kampus2->id)->first();
            if ($fakultasPascasarjana) {
                Prodi::updateOrCreate(
                    ['nama' => 'Magister Manajemen (S-2)', 'fakultas_id' => $fakultasPascasarjana->id],
                    ['nama' => 'Magister Manajemen (S-2)', 'fakultas_id' => $fakultasPascasarjana->id]
                );
                Prodi::updateOrCreate(
                    ['nama' => 'Magister Hukum (S-2)', 'fakultas_id' => $fakultasPascasarjana->id],
                    ['nama' => 'Magister Hukum (S-2)', 'fakultas_id' => $fakultasPascasarjana->id]
                );
                Prodi::updateOrCreate(
                    ['nama' => 'Magister Manajemen Pendidikan (S-2)', 'fakultas_id' => $fakultasPascasarjana->id],
                    ['nama' => 'Magister Manajemen Pendidikan (S-2)', 'fakultas_id' => $fakultasPascasarjana->id]
                );
                Prodi::updateOrCreate(
                    ['nama' => 'Magister Akuntansi (S-2)', 'fakultas_id' => $fakultasPascasarjana->id],
                    ['nama' => 'Magister Akuntansi (S-2)', 'fakultas_id' => $fakultasPascasarjana->id]
                );
                Prodi::updateOrCreate(
                    ['nama' => 'Magister Teknik Informatika (S-2)', 'fakultas_id' => $fakultasPascasarjana->id],
                    ['nama' => 'Magister Teknik Informatika (S-2)', 'fakultas_id' => $fakultasPascasarjana->id]
                );
            }

            $fakultasHukum2 = Fakultas::where('nama', 'Fakultas Hukum')->where('lokasi_kampus_id', $kampus2->id)->first();
            if ($fakultasHukum2) {
                Prodi::updateOrCreate(
                    ['nama' => 'Ilmu Hukum (S-1)', 'fakultas_id' => $fakultasHukum2->id],
                    ['nama' => 'Ilmu Hukum (S-1)', 'fakultas_id' => $fakultasHukum2->id]
                );
            }

            $fakultasPendidikan = Fakultas::where('nama', 'Fakultas Keguruan dan Ilmu Pendidikan')->where('lokasi_kampus_id', $kampus2->id)->first();
            if ($fakultasPendidikan) {
                Prodi::updateOrCreate(
                    ['nama' => 'Pendidikan Kewarganegaraan (S-1)', 'fakultas_id' => $fakultasPendidikan->id],
                    ['nama' => 'Pendidikan Kewarganegaraan (S-1)', 'fakultas_id' => $fakultasPendidikan->id]
                );
                Prodi::updateOrCreate(
                    ['nama' => 'Pendidikan Ekonomi (S-1)', 'fakultas_id' => $fakultasPendidikan->id],
                    ['nama' => 'Pendidikan Ekonomi (S-1)', 'fakultas_id' => $fakultasPendidikan->id]
                );
                Prodi::updateOrCreate(
                    ['nama' => 'Pendidikan Guru Sekolah Dasar (S-1)', 'fakultas_id' => $fakultasPendidikan->id],
                    ['nama' => 'Pendidikan Guru Sekolah Dasar (S-1)', 'fakultas_id' => $fakultasPendidikan->id]
                );
                Prodi::updateOrCreate(
                    ['nama' => 'Pendidikan Jasmani (S-1)', 'fakultas_id' => $fakultasPendidikan->id],
                    ['nama' => 'Pendidikan Jasmani (S-1)', 'fakultas_id' => $fakultasPendidikan->id]
                );
            }

            $fakultasSastra = Fakultas::where('nama', 'Fakultas Sastra')->where('lokasi_kampus_id', $kampus2->id)->first();
            if ($fakultasSastra) {
                Prodi::updateOrCreate(
                    ['nama' => 'Sastra Inggris (S-1)', 'fakultas_id' => $fakultasSastra->id],
                    ['nama' => 'Sastra Inggris (S-1)', 'fakultas_id' => $fakultasSastra->id]
                );
                Prodi::updateOrCreate(
                    ['nama' => 'Sastra Indonesia (S-1)', 'fakultas_id' => $fakultasSastra->id],
                    ['nama' => 'Sastra Indonesia (S-1)', 'fakultas_id' => $fakultasSastra->id]
                );
            }

            $fakultasAgama = Fakultas::where('nama', 'Fakultas Agama Islam')->where('lokasi_kampus_id', $kampus2->id)->first();
            if ($fakultasAgama) {
                Prodi::updateOrCreate(
                    ['nama' => 'Manajemen Pendidikan Islam (S-1)', 'fakultas_id' => $fakultasAgama->id],
                    ['nama' => 'Manajemen Pendidikan Islam (S-1)', 'fakultas_id' => $fakultasAgama->id]
                );
                Prodi::updateOrCreate(
                    ['nama' => 'Ekonomi Syariah (S-1)', 'fakultas_id' => $fakultasAgama->id],
                    ['nama' => 'Ekonomi Syariah (S-1)', 'fakultas_id' => $fakultasAgama->id]
                );
            }

            $fakultasKomputer2 = Fakultas::where('nama', 'Fakultas Ilmu Komputer')->where('lokasi_kampus_id', $kampus2->id)->first();
            if ($fakultasKomputer2) {
                Prodi::updateOrCreate(
                    ['nama' => 'Sistem Informasi (S-1)', 'fakultas_id' => $fakultasKomputer2->id],
                    ['nama' => 'Sistem Informasi (S-1)', 'fakultas_id' => $fakultasKomputer2->id]
                );
                Prodi::updateOrCreate(
                    ['nama' => 'Teknik Informatika (S-1)', 'fakultas_id' => $fakultasKomputer2->id],
                    ['nama' => 'Teknik Informatika (S-1)', 'fakultas_id' => $fakultasKomputer2->id]
                );
            }

            $fakultasKomunikasi = Fakultas::where('nama', 'Fakultas Ilmu Komunikasi')->where('lokasi_kampus_id', $kampus2->id)->first();
            if ($fakultasKomunikasi) {
                Prodi::updateOrCreate(
                    ['nama' => 'Ilmu Komunikasi (S-1)', 'fakultas_id' => $fakultasKomunikasi->id],
                    ['nama' => 'Ilmu Komunikasi (S-1)', 'fakultas_id' => $fakultasKomunikasi->id]
                );
            }

            $fakultasTeknik2 = Fakultas::where('nama', 'Fakultas Teknik')->where('lokasi_kampus_id', $kampus2->id)->first();
            if ($fakultasTeknik2) {
                Prodi::updateOrCreate(
                    ['nama' => 'Teknik Elektro (S-1)', 'fakultas_id' => $fakultasTeknik2->id],
                    ['nama' => 'Teknik Elektro (S-1)', 'fakultas_id' => $fakultasTeknik2->id]
                );
            }
        }

        // KAMPUS 3 (WITANA HARJA)
        $kampus3 = \App\Models\LokasiKampus::where('nama', 'Kampus 3 (Witana Harja)')->first();
        if ($kampus3) {
            $fakultasTeknik3 = Fakultas::where('nama', 'Fakultas Teknik')->where('lokasi_kampus_id', $kampus3->id)->first();
            if ($fakultasTeknik3) {
                Prodi::updateOrCreate(
                    ['nama' => 'Teknik Industri (S-1)', 'fakultas_id' => $fakultasTeknik3->id],
                    ['nama' => 'Teknik Industri (S-1)', 'fakultas_id' => $fakultasTeknik3->id]
                );
                Prodi::updateOrCreate(
                    ['nama' => 'Teknik Mesin (S-1)', 'fakultas_id' => $fakultasTeknik3->id],
                    ['nama' => 'Teknik Mesin (S-1)', 'fakultas_id' => $fakultasTeknik3->id]
                );
                Prodi::updateOrCreate(
                    ['nama' => 'Teknik Kimia (S-1)', 'fakultas_id' => $fakultasTeknik3->id],
                    ['nama' => 'Teknik Kimia (S-1)', 'fakultas_id' => $fakultasTeknik3->id]
                );
            }

            $fakultasMipa = Fakultas::where('nama', 'Fakultas Matematika dan Ilmu Pengetahuan Alam')->where('lokasi_kampus_id', $kampus3->id)->first();
            if ($fakultasMipa) {
                Prodi::updateOrCreate(
                    ['nama' => 'Matematika (S-1)', 'fakultas_id' => $fakultasMipa->id],
                    ['nama' => 'Matematika (S-1)', 'fakultas_id' => $fakultasMipa->id]
                );
            }
        }

        // KAMPUS 4 (SERANG)
        $kampus4 = \App\Models\LokasiKampus::where('nama', 'Kampus 4 (Serang)')->first();
        if ($kampus4) {
            $fakultasEkonomi4 = Fakultas::where('nama', 'Fakultas Ekonomi dan Bisnis')->where('lokasi_kampus_id', $kampus4->id)->first();
            if ($fakultasEkonomi4) {
                Prodi::updateOrCreate(
                    ['nama' => 'Manajemen (S-1)', 'fakultas_id' => $fakultasEkonomi4->id],
                    ['nama' => 'Manajemen (S-1)', 'fakultas_id' => $fakultasEkonomi4->id]
                );
                Prodi::updateOrCreate(
                    ['nama' => 'Akuntansi (S-1)', 'fakultas_id' => $fakultasEkonomi4->id],
                    ['nama' => 'Akuntansi (S-1)', 'fakultas_id' => $fakultasEkonomi4->id]
                );
            }

            $fakultasHukum4 = Fakultas::where('nama', 'Fakultas Hukum')->where('lokasi_kampus_id', $kampus4->id)->first();
            if ($fakultasHukum4) {
                Prodi::updateOrCreate(
                    ['nama' => 'Ilmu Hukum (S-1)', 'fakultas_id' => $fakultasHukum4->id],
                    ['nama' => 'Ilmu Hukum (S-1)', 'fakultas_id' => $fakultasHukum4->id]
                );
            }

            $fakultasKomputer4 = Fakultas::where('nama', 'Fakultas Ilmu Komputer')->where('lokasi_kampus_id', $kampus4->id)->first();
            if ($fakultasKomputer4) {
                Prodi::updateOrCreate(
                    ['nama' => 'Sistem Informasi (S-1)', 'fakultas_id' => $fakultasKomputer4->id],
                    ['nama' => 'Sistem Informasi (S-1)', 'fakultas_id' => $fakultasKomputer4->id]
                );
                Prodi::updateOrCreate(
                    ['nama' => 'Sistem Komputer (S-1)', 'fakultas_id' => $fakultasKomputer4->id],
                    ['nama' => 'Sistem Komputer (S-1)', 'fakultas_id' => $fakultasKomputer4->id]
                );
            }

            $fakultasTeknik4 = Fakultas::where('nama', 'Fakultas Teknik')->where('lokasi_kampus_id', $kampus4->id)->first();
            if ($fakultasTeknik4) {
                Prodi::updateOrCreate(
                    ['nama' => 'Teknik Mesin (S-1)', 'fakultas_id' => $fakultasTeknik4->id],
                    ['nama' => 'Teknik Mesin (S-1)', 'fakultas_id' => $fakultasTeknik4->id]
                );
                Prodi::updateOrCreate(
                    ['nama' => 'Teknik Elektro (S-1)', 'fakultas_id' => $fakultasTeknik4->id],
                    ['nama' => 'Teknik Elektro (S-1)', 'fakultas_id' => $fakultasTeknik4->id]
                );
                Prodi::updateOrCreate(
                    ['nama' => 'Teknik Kimia (S-1)', 'fakultas_id' => $fakultasTeknik4->id],
                    ['nama' => 'Teknik Kimia (S-1)', 'fakultas_id' => $fakultasTeknik4->id]
                );
            }

            $fakultasMipa4 = Fakultas::where('nama', 'Fakultas Matematika dan Ilmu Pengetahuan Alam')->where('lokasi_kampus_id', $kampus4->id)->first();
            if ($fakultasMipa4) {
                Prodi::updateOrCreate(
                    ['nama' => 'Matematika (S-1)', 'fakultas_id' => $fakultasMipa4->id],
                    ['nama' => 'Matematika (S-1)', 'fakultas_id' => $fakultasMipa4->id]
                );
                Prodi::updateOrCreate(
                    ['nama' => 'Biologi (S-1)', 'fakultas_id' => $fakultasMipa4->id],
                    ['nama' => 'Biologi (S-1)', 'fakultas_id' => $fakultasMipa4->id]
                );
            }

            $fakultasSospol = Fakultas::where('nama', 'Fakultas Ilmu Sosial dan Ilmu Politik')->where('lokasi_kampus_id', $kampus4->id)->first();
            if ($fakultasSospol) {
                Prodi::updateOrCreate(
                    ['nama' => 'Ilmu Pemerintahan (S-1)', 'fakultas_id' => $fakultasSospol->id],
                    ['nama' => 'Ilmu Pemerintahan (S-1)', 'fakultas_id' => $fakultasSospol->id]
                );
                Prodi::updateOrCreate(
                    ['nama' => 'Administrasi Negara (S-1)', 'fakultas_id' => $fakultasSospol->id],
                    ['nama' => 'Administrasi Negara (S-1)', 'fakultas_id' => $fakultasSospol->id]
                );
            }
        }
    }
}
