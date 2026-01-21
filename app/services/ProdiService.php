<?php

namespace App\Services;

use App\Repositories\Interfaces\ProdiRepositoryInterface;
use App\Services\Interfaces\ProdiServiceInterface;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProdiService implements ProdiServiceInterface
{
    protected $prodiRepository;

    public function __construct(ProdiRepositoryInterface $prodiRepository)
    {
        $this->prodiRepository = $prodiRepository;
    }

    public function getAll()
    {
        return $this->prodiRepository->getAll();
    }

    public function findById($id)
    {
        return $this->prodiRepository->findById($id);
    }

    public function create(array $data)
    {
        DB::beginTransaction();
        try {
            $result = $this->prodiRepository->create($data);
            DB::commit();
            return $result;
        } catch (Exception $e) {
            DB::rollBack();
            Log::error("Error creating prodi: " . $e->getMessage());
            throw $e;
        }
    }

    public function update($id, array $data)
    {
        DB::beginTransaction();
        try {
            $result = $this->prodiRepository->update($id, $data);
            DB::commit();
            return $result;
        } catch (Exception $e) {
            DB::rollBack();
            Log::error("Error updating prodi: " . $e->getMessage());
            throw $e;
        }
    }

    public function delete($id)
    {
        DB::beginTransaction();
        try {
            $result = $this->prodiRepository->delete($id);
            DB::commit();
            return $result;
        } catch (Exception $e) {
            DB::rollBack();
            Log::error("Error deleting prodi: " . $e->getMessage());
            throw $e;
        }
    }
}
