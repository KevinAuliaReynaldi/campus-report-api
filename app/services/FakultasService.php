<?php

namespace App\Services;

use App\Repositories\Interfaces\FakultasRepositoryInterface;
use App\Services\Interfaces\FakultasServiceInterface;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FakultasService implements FakultasServiceInterface
{
    protected $fakultasRepository;

    public function __construct(FakultasRepositoryInterface $fakultasRepository)
    {
        $this->fakultasRepository = $fakultasRepository;
    }

    public function getAll()
    {
        return $this->fakultasRepository->getAll();
    }

    public function findById($id)
    {
        return $this->fakultasRepository->findById($id);
    }

    public function create(array $data)
    {
        DB::beginTransaction();
        try {
            $result = $this->fakultasRepository->create($data);
            DB::commit();
            return $result;
        } catch (Exception $e) {
            DB::rollBack();
            Log::error("Error creating fakultas: " . $e->getMessage());
            throw $e;
        }
    }

    public function update($id, array $data)
    {
        DB::beginTransaction();
        try {
            $result = $this->fakultasRepository->update($id, $data);
            DB::commit();
            return $result;
        } catch (Exception $e) {
            DB::rollBack();
            Log::error("Error updating fakultas: " . $e->getMessage());
            throw $e;
        }
    }

    public function delete($id)
    {
        DB::beginTransaction();
        try {
            $result = $this->fakultasRepository->delete($id);
            DB::commit();
            return $result;
        } catch (Exception $e) {
            DB::rollBack();
            Log::error("Error deleting fakultas: " . $e->getMessage());
            throw $e;
        }
    }
}
