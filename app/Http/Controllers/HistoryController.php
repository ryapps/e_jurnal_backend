<?php

namespace App\Http\Controllers;

use App\Http\Requests\HistoryRequest;
use App\Contracts\Interfaces\HistoryInterface;
use App\Helpers\ResponseHelper;
use App\Http\Resources\History\HistoryResource;
use App\Http\Resources\History\HistoryPaginateResource;
use App\Helpers\PaginateHelper;
use Illuminate\Http\JsonResponse;

class HistoryController extends Controller
{
    protected HistoryInterface $historyRepository;

    public function __construct(HistoryInterface $historyRepository)
    {
        $this->historyRepository = $historyRepository;
    }

    public function index(): JsonResponse
    {
        try {
            $perPage = request()->get('per_page', 10);
            $histories = $this->historyRepository->paginate($perPage);

            return ResponseHelper::success(
                HistoryPaginateResource::make($histories, PaginateHelper::getPaginate($histories)),
                'Daftar history berhasil diambil',
                pagination: true
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil data history: ' . $th->getMessage(), 400);
        }
    }

    public function show(string $section_id, string $id): JsonResponse
    {
        try {
            $history = $this->historyRepository->getBySectionAndId($section_id, $id);

            if (!$history) {
                return ResponseHelper::error('History tidak ditemukan di section ini', 404);
            }

            return ResponseHelper::success(new HistoryResource($history), 'Detail history berhasil diambil');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil detail history: ' . $th->getMessage(), 400);
        }
    }

    public function store(HistoryRequest $request, string $section_id): JsonResponse
    {
        try {
            $data = $request->validated();
            $data['section_id'] = $section_id;

            $history = $this->historyRepository->create($data);

            return ResponseHelper::success(new HistoryResource($history), 'History berhasil dibuat', 201);
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal membuat history: ' . $th->getMessage(), 400);
        }
    }

    public function update(HistoryRequest $request, string $section_id, string $id): JsonResponse
    {
        try {
            $history = $this->historyRepository->getBySectionAndId($section_id, $id);

            if (!$history) {
                return ResponseHelper::error('History tidak ditemukan di section ini', 404);
            }

            $updated = $this->historyRepository->update(
                $section_id,
                $id,
                $request->validated()
            );

            return ResponseHelper::success(new HistoryResource($updated), 'History berhasil diperbarui');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memperbarui history: ' . $th->getMessage(), 400);
        }
    }

    public function destroy(string $section_id, string $id): JsonResponse
    {
        try {
            $history = $this->historyRepository->getBySectionAndId($section_id, $id);

            if (!$history) {
                return ResponseHelper::error('History tidak ditemukan di section ini', 404);
            }

            $this->historyRepository->delete($id);

            return ResponseHelper::success(null, 'History berhasil dihapus');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal menghapus history: ' . $th->getMessage(), 400);
        }
    }
}
