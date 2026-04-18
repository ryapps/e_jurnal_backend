<?php

namespace App\Http\Controllers;

use App\Http\Requests\YearHistoryRequest;
use App\Contracts\Interfaces\YearHistoryInterface;
use App\Helpers\ResponseHelper;
use App\Http\Resources\YearHistory\YearHistoryResource;
use App\Http\Resources\YearHistory\YearHistoryPaginateResource;
use App\Helpers\PaginateHelper;
use Illuminate\Http\JsonResponse;

class YearHistoryController extends Controller
{
    protected YearHistoryInterface $yearHistoryRepository;

    public function __construct(YearHistoryInterface $yearHistoryRepository)
    {
        $this->yearHistoryRepository = $yearHistoryRepository;
    }

    public function index(): JsonResponse
    {
        try {
            $perPage = request()->get('per_page', 10);
            $histories = $this->yearHistoryRepository->paginate($perPage);

            return ResponseHelper::success(
                new YearHistoryPaginateResource($histories, PaginateHelper::getPaginate($histories)),
                'Daftar year history berhasil diambil',
                pagination: true
            );

        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil data year history: ' . $th->getMessage(), 400);
        }
    }

    public function show(string $section_id, string $id): JsonResponse
    {
        try {
            $history = $this->yearHistoryRepository->getBySectionAndId($section_id, $id);

            if (!$history) {
                return ResponseHelper::error('Year history tidak ditemukan di section ini', 404);
            }

            return ResponseHelper::success(new YearHistoryResource($history), 'Detail year history berhasil diambil');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil detail year history: ' . $th->getMessage(), 400);
        }
    }

    public function store(YearHistoryRequest $request, string $section_id): JsonResponse
    {
        try {
            $data = $request->validated()['histories'];

            // Tambahkan section_id ke setiap item
            foreach ($data as &$item) {
                $item['section_id'] = $section_id;
            }

            $created = $this->yearHistoryRepository->create($data);

            return ResponseHelper::success(
                YearHistoryResource::collection($created),
                'Year history berhasil dibuat',
                201
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal membuat year history: ' . $th->getMessage(), 400);
        }
    }

    public function update(YearHistoryRequest $request, string $section_id, string $id): JsonResponse
    {
        try {
            $history = $this->yearHistoryRepository->getBySectionAndId($section_id, $id);

            if (!$history) {
                return ResponseHelper::error('Year history tidak ditemukan di section ini', 404);
            }

            // Ambil item pertama dari array karena update hanya 1 item
            $data = $request->validated()['histories'][0];
            $data['section_id'] = $section_id;

            $updated = $this->yearHistoryRepository->update(
                $section_id,
                $id,
                $data
            );

            return ResponseHelper::success(new YearHistoryResource($updated), 'Year history berhasil diperbarui');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memperbarui year history: ' . $th->getMessage(), 400);
        }
    }

    public function destroy(string $section_id, string $id): JsonResponse
    {
        try {
            $history = $this->yearHistoryRepository->getBySectionAndId($section_id, $id);

            if (!$history) {
                return ResponseHelper::error('Year history tidak ditemukan di section ini', 404);
            }

            $this->yearHistoryRepository->delete($id);

            return ResponseHelper::success(null, 'Year history berhasil dihapus');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal menghapus year history: ' . $th->getMessage(), 400);
        }
    }
}
