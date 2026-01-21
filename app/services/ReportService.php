<?php

namespace App\Services;

use App\Repositories\Interfaces\ReportRepositoryInterface;
use App\Services\Interfaces\ReportServiceInterface;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ReportService implements ReportServiceInterface
{
    protected $reportRepository;

    public function __construct(ReportRepositoryInterface $reportRepository)
    {
        $this->reportRepository = $reportRepository;
    }

    /**
     * ADMIN / SUPER ADMIN
     * Ambil semua laporan
     */
    public function getAll()
    {
        return $this->reportRepository->getAll();
    }

    /**
     * ADMIN PRODI
     * Ambil laporan sesuai prodi admin
     */
    public function getByProdi(int $prodiId)
    {
        return $this->reportRepository->getByProdi($prodiId);
    }

    /**
     * MAHASISWA
     * Ambil laporan milik user login
     */
    public function getByUser(int $userId)
    {
        return $this->reportRepository->getByUser($userId);
    }

    /**
     * UMUM
     */
    public function findById(int $id)
    {
        return $this->reportRepository->findById($id);
    }

    /**
     * CREATE LAPORAN
     */
    public function create(array $data)
    {
        DB::beginTransaction();
        try {
            if (isset($data['foto']) && $data['foto'] instanceof \Illuminate\Http\UploadedFile) {
                $data['foto'] = $data['foto']->store('reports', 'public');
            }

            $result = $this->reportRepository->create($data);
            DB::commit();
            return $result;
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Error creating report: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * UPDATE LAPORAN
     */
    public function update(int $id, array $data)
    {
        DB::beginTransaction();
        try {
            if (isset($data['foto']) && $data['foto'] instanceof \Illuminate\Http\UploadedFile) {
                $oldReport = $this->reportRepository->findById($id);

                if ($oldReport && !empty($oldReport->foto)) {
                    Storage::disk('public')->delete($oldReport->foto);
                }

                $data['foto'] = $data['foto']->store('reports', 'public');
            }

            $result = $this->reportRepository->update($id, $data);
            DB::commit();
            return $result;
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Error updating report: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * DELETE LAPORAN
     */
    public function delete(int $id)
    {
        DB::beginTransaction();
        try {
            $report = $this->reportRepository->findById($id);

            if ($report && !empty($report->foto)) {
                Storage::disk('public')->delete($report->foto);
            }

            $result = $this->reportRepository->delete($id);
            DB::commit();
            return $result;
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Error deleting report: ' . $e->getMessage());
            throw $e;
        }
    }
}
