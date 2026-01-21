<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLokasiKampusRequest;
use App\Http\Requests\UpdateLokasiKampusRequest;
use App\Services\Interfaces\LokasiKampusServiceInterface;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Exception;

use App\Http\Resources\LokasiKampusResource;

class LokasiKampusController extends Controller
{
    use ApiResponseTrait;

    protected $lokasiKampusService;

    public function __construct(LokasiKampusServiceInterface $lokasiKampusService)
    {
        $this->lokasiKampusService = $lokasiKampusService;
    }

    public function index()
    {
        try {
            $lokasi = $this->lokasiKampusService->getAll();
            return $this->sendResponse(LokasiKampusResource::collection($lokasi), 'Lokasi Kampus retrieved successfully.');
        } catch (Exception $e) {
            return $this->sendError('Error retrieving lokasi kampus', ['error' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            $lokasi = $this->lokasiKampusService->findById($id);
            if (is_null($lokasi)) {
                return $this->sendError('Lokasi Kampus not found.');
            }
            return $this->sendResponse(new LokasiKampusResource($lokasi), 'Lokasi Kampus retrieved successfully.');
        } catch (Exception $e) {
            return $this->sendError('Error retrieving lokasi kampus', ['error' => $e->getMessage()], 500);
        }
    }

    public function store(StoreLokasiKampusRequest $request)
    {
        try {
            $lokasi = $this->lokasiKampusService->create($request->validated());
            return $this->sendResponse(new LokasiKampusResource($lokasi), 'Lokasi Kampus created successfully.', 201);
        } catch (Exception $e) {
            return $this->sendError('Error creating lokasi kampus', ['error' => $e->getMessage()], 500);
        }
    }

    public function update(UpdateLokasiKampusRequest $request, $id)
    {
        try {
            $lokasi = $this->lokasiKampusService->update($id, $request->validated());
            return $this->sendResponse(new LokasiKampusResource($lokasi), 'Lokasi Kampus updated successfully.');
        } catch (Exception $e) {
            return $this->sendError('Error updating lokasi kampus', ['error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $this->lokasiKampusService->delete($id);
            return $this->sendResponse([], 'Lokasi Kampus deleted successfully.');
        } catch (Exception $e) {
            return $this->sendError('Error deleting lokasi kampus', ['error' => $e->getMessage()], 500);
        }
    }
}
