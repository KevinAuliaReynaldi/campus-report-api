<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            $table->foreignId('lokasi_kampus_id')->constrained('lokasi_kampuses')->cascadeOnDelete();

            $table->enum('kategori', [
                'Fasilitas kampus', 'Keamanan', 'Administrasi', 'Dosen', 'Lingkungan', 'Lainnya'
            ]);

            $table->text('deskripsi');

            $table->string('foto')->nullable();

            $table->enum('status', ['pending', 'diproses', 'selesai'])->default('pending');

            // Balasan hanya dari admin
            $table->text('notes_balasan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
