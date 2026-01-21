<?php

namespace App\Services;

use App\Repositories\Interfaces\LokasiKampusRepositoryInterface;
use App\Services\Interfaces\LokasiKampusServiceInterface;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LokasiKampusService implements LokasiKampusServiceInterface
{
    protected $lokasiKampusRepository;

    public function __construct(LokasiKampusRepositoryInterface $lokasiKampusRepository)
    {
        $this->lokasiKampusRepository = $lokasiKampusRepository;
    }

    public function getAll()
    {
        return $this->lokasiKampusRepository->getAll();
    }

    public function findById($id)
    {
        return $this->lokasiKampusRepository->findById($id);
    }

    public function create(array $data)
    {
        DB::beginTransaction();
        try {
            $result = $this->lokasiKampusRepository->create($data);
            DB::commit();
            return $result;
        } catch (Exception $e) {
            DB::rollBack();
            Log::error("Error creating lokasi kampus: " . $e->getMessage());
            throw $e;
        }
    }

    public function update($id, array $data)
    {
        DB::beginTransaction();
        try {
            $result = $this->lokasiKampusRepository->update($id, $data);
            DB::commit();
            return $result;
        } catch (Exception $e) {
            DB::rollBack();
            Log::error("Error updating lokasi kampus: " . $e->getMessage());
            throw $e;
        }
    }

    public function delete($id)
    {
        DB::beginTransaction();
        try {
            $result = $this->lokasiKampusRepository->delete($id);
            DB::commit();
            return $result;
        } catch (Exception $e) {
            DB::rollBack();
            Log::error("Error deleting lokasi kampus: " . $e->getMessage());
            throw $e;
        }
    }
}
