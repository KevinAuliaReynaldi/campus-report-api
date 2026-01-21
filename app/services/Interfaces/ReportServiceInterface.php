<?php

namespace App\Services\Interfaces;

interface ReportServiceInterface
{
    /**
     * ADMIN / SUPER ADMIN
     * Ambil semua laporan
     */
    public function getAll();

    /**
     * ADMIN PRODI
     * Ambil laporan berdasarkan prodi
     */
    public function getByProdi(int $prodiId);

    /**
     * MAHASISWA
     * Ambil laporan milik user login
     */
    public function getByUser(int $userId);

    /**
     * UMUM
     */
    public function findById(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
}
