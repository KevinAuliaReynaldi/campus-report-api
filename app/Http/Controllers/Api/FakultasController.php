<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFakultasRequest;
use App\Http\Requests\UpdateFakultasRequest;
use App\Services\Interfaces\FakultasServiceInterface;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Exception;

use App\Http\Resources\FakultasResource;

class FakultasController extends Controller
{
    use ApiResponseTrait;

    protected $fakultasService;

    public function __construct(FakultasServiceInterface $fakultasService)
    {
        $this->fakultasService = $fakultasService;
    }

    public function index()
    {
        try {
            $fakultas = $this->fakultasService->getAll();
            return $this->sendResponse(FakultasResource::collection($fakultas), 'Fakultas retrieved successfully.');
        } catch (Exception $e) {
            return $this->sendError('Error retrieving fakultas', ['error' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            $fakultas = $this->fakultasService->findById($id);
            if (is_null($fakultas)) {
                return $this->sendError('Fakultas not found.');
            }
            return $this->sendResponse(new FakultasResource($fakultas), 'Fakultas retrieved successfully.');
        } catch (Exception $e) {
            return $this->sendError('Error retrieving fakultas', ['error' => $e->getMessage()], 500);
        }
    }

    public function store(StoreFakultasRequest $request)
    {
        try {
            $fakultas = $this->fakultasService->create($request->validated());
            return $this->sendResponse(new FakultasResource($fakultas), 'Fakultas created successfully.', 201);
        } catch (Exception $e) {
            return $this->sendError('Error creating fakultas', ['error' => $e->getMessage()], 500);
        }
    }

    public function update(UpdateFakultasRequest $request, $id)
    {
        try {
            $fakultas = $this->fakultasService->update($id, $request->validated());
            return $this->sendResponse(new FakultasResource($fakultas), 'Fakultas updated successfully.');
        } catch (Exception $e) {
            return $this->sendError('Error updating fakultas', ['error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $this->fakultasService->delete($id);
            return $this->sendResponse([], 'Fakultas deleted successfully.');
        } catch (Exception $e) {
            return $this->sendError('Error deleting fakultas', ['error' => $e->getMessage()], 500);
        }
    }
}
