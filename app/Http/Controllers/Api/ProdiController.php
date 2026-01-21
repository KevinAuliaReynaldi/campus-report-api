<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProdiRequest;
use App\Http\Requests\UpdateProdiRequest;
use App\Services\Interfaces\ProdiServiceInterface;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Exception;

use App\Http\Resources\ProdiResource;

class ProdiController extends Controller
{
    use ApiResponseTrait;

    protected $prodiService;

    public function __construct(ProdiServiceInterface $prodiService)
    {
        $this->prodiService = $prodiService;
    }

    public function index()
    {
        try {
            $prodi = $this->prodiService->getAll();
            return $this->sendResponse(ProdiResource::collection($prodi), 'Prodi retrieved successfully.');
        } catch (Exception $e) {
            return $this->sendError('Error retrieving prodi', ['error' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            $prodi = $this->prodiService->findById($id);
            if (is_null($prodi)) {
                return $this->sendError('Prodi not found.');
            }
            return $this->sendResponse(new ProdiResource($prodi), 'Prodi retrieved successfully.');
        } catch (Exception $e) {
            return $this->sendError('Error retrieving prodi', ['error' => $e->getMessage()], 500);
        }
    }

    public function store(StoreProdiRequest $request)
    {
        try {
            $prodi = $this->prodiService->create($request->validated());
            return $this->sendResponse(new ProdiResource($prodi), 'Prodi created successfully.', 201);
        } catch (Exception $e) {
            return $this->sendError('Error creating prodi', ['error' => $e->getMessage()], 500);
        }
    }

    public function update(UpdateProdiRequest $request, $id)
    {
        try {
            $prodi = $this->prodiService->update($id, $request->validated());
            return $this->sendResponse(new ProdiResource($prodi), 'Prodi updated successfully.');
        } catch (Exception $e) {
            return $this->sendError('Error updating prodi', ['error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $this->prodiService->delete($id);
            return $this->sendResponse([], 'Prodi deleted successfully.');
        } catch (Exception $e) {
            return $this->sendError('Error deleting prodi', ['error' => $e->getMessage()], 500);
        }
    }
}
