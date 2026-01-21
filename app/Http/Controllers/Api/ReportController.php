<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReportRequest;
use App\Http\Requests\UpdateReportRequest;
use App\Services\Interfaces\ReportServiceInterface;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Exception;
use App\Http\Resources\ReportResource;

class ReportController extends Controller
{
    use ApiResponseTrait;

    protected $reportService;

    public function __construct(ReportServiceInterface $reportService)
    {
        $this->reportService = $reportService;
    }

    //LIST LAPORAN 
    // admin_prodi : laporan sesuai prodi
    // mahasiswa   : laporan milik sendiri
     
    public function index(Request $request)
    {
        try {
            $user = $request->user();

            if ($user->role === 'admin_prodi') {
                $reports = $this->reportService->getByProdi($user->prodi_id);
            } elseif ($user->role === 'mahasiswa') {
                $reports = $this->reportService->getByUser($user->id);
            } else {
                $reports = $this->reportService->getAll();
            }

            return $this->sendResponse(
                ReportResource::collection($reports),
                'Reports retrieved successfully'
            );

        } catch (Exception $e) {
            return $this->sendError(
                'Error retrieving reports',
                ['error' => $e->getMessage()],
                500
            );
        }
    }

    // Detail Laporan Unpam
     
    public function show(Request $request, $id)
    {
        try {
            $user = $request->user();
            $report = $this->reportService->findById($id);

            if (!$report) {
                return $this->sendError('Report not found', [], 404);
            }

            // Mahasiswa Unpam hanya laporan sendiri
            if ($user->role === 'mahasiswa' && $report->user_id !== $user->id) {
                return $this->sendError('Forbidden - akses ditolak', [], 403);
            }

            // Admin Prodi Unpam hanya liat laporan prodinya
            if ($user->role === 'admin_prodi' && $report->prodi_id !== $user->prodi_id) {
                return $this->sendError('Forbidden - akses ditolak', [], 403);
            }

            return $this->sendResponse(
                new ReportResource($report),
                'Report retrieved successfully'
            );

        } catch (Exception $e) {
            return $this->sendError(
                'Error retrieving report',
                ['error' => $e->getMessage()],
                500
            );
        }
    }

    // Tambah Laporan Mahasiswa Unpam
    public function store(StoreReportRequest $request)
    {
        try {
            $user = $request->user();
            $data = $request->validated();

            $data['user_id']          = $user->id;
            $data['prodi_id']         = $user->prodi_id;
            $data['lokasi_kampus_id'] = $user->lokasi_kampus_id;
            $data['status']           = 'pending';

            $report = $this->reportService->create($data);

            return $this->sendResponse(
                new ReportResource($report),
                'Report created successfully',
                201
            );

        } catch (Exception $e) {
            return $this->sendError(
                'Error creating report',
                ['error' => $e->getMessage()],
                500
            );
        }
    }

    //Update Laporan
    // mahasiswa : edit laporan sendiri
    public function update(UpdateReportRequest $request, $id)
    {
        try {
            $user = $request->user();
            $report = $this->reportService->findById($id);

            if (!$report) {
                return $this->sendError('Report not found', [], 404);
            }

            if ($user->role === 'mahasiswa' && $report->user_id !== $user->id) {
                return $this->sendError('Forbidden - akses ditolak', [], 403);
            }

            $updated = $this->reportService->update($id, $request->validated());

            return $this->sendResponse(
                new ReportResource($updated),
                'Report updated successfully'
            );

        } catch (Exception $e) {
            return $this->sendError(
                'Error updating report',
                ['error' => $e->getMessage()],
                500
            );
        }
    }

    // Hapus Laporan Mahasiswa Unpam
    public function destroy(Request $request, $id)
    {
        try {
            $user = $request->user();
            $report = $this->reportService->findById($id);

            if (!$report) {
                return $this->sendError('Report not found', [], 404);
            }

            if ($user->role === 'mahasiswa' && $report->user_id !== $user->id) {
                return $this->sendError('Forbidden - akses ditolak', [], 403);
            }

            $this->reportService->delete($id);

            return $this->sendResponse([], 'Report deleted successfully');

        } catch (Exception $e) {
            return $this->sendError(
                'Error deleting report',
                ['error' => $e->getMessage()],
                500
            );
        }
    }

    // Update Status Laporan Unpam (ADMIN PRODI)
    public function updateStatus(Request $request, $id)
    {
        try {
            $user = $request->user();

            if ($user->role !== 'admin_prodi') {
                return $this->sendError('Forbidden', [], 403);
            }

            $request->validate([
                'status' => 'required|in:pending,diproses,selesai',
                'notes_balasan' => 'nullable|string'
            ]);

            $report = $this->reportService->findById($id);

            if (!$report) {
                return $this->sendError('Report not found', [], 404);
            }

            if ($report->prodi_id !== $user->prodi_id) {
                return $this->sendError('Forbidden - beda prodi', [], 403);
            }

            $updated = $this->reportService->update($id, [
                'status' => $request->status,
                'notes_balasan' => $request->notes_balasan
            ]);

            return $this->sendResponse(
                new ReportResource($updated),
                'Status updated successfully'
            );

        } catch (Exception $e) {
            return $this->sendError(
                'Error updating status',
                ['error' => $e->getMessage()],
                500
            );
        }
    }
}
