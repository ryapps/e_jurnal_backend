<?php

namespace App\Http\Controllers;

use App\Contracts\Interfaces\PromotionInterface;
use App\Helpers\ResponseHelper;
use App\Helpers\PaginateHelper;
use App\Http\Requests\PromotionRequest;
use App\Http\Resources\Promotion\PromotionResource;
use App\Http\Resources\Promotion\PromotionPaginateResource;
use Illuminate\Http\JsonResponse;

class PromotionController extends Controller
{
    protected PromotionInterface $promotionRepository;

    public function __construct(PromotionInterface $promotionRepository)
    {
        $this->promotionRepository = $promotionRepository;
    }

    public function index(): JsonResponse
    {
        try {
            $perPage = request()->get('per_page', 10);
            $promotions = $this->promotionRepository->paginate($perPage);

            return ResponseHelper::success(
                new PromotionPaginateResource($promotions->items(), PaginateHelper::getPaginate($promotions)),
                'Daftar promotion berhasil diambil'
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil data promotion: ' . $th->getMessage());
        }
    }

    public function show(string $id): JsonResponse
    {
        try {
            $promotion = $this->promotionRepository->getById($id);
            if (!$promotion) {
                return ResponseHelper::error('Promotion tidak ditemukan', 404);
            }

            return ResponseHelper::success(new PromotionResource($promotion));
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil detail promotion: ' . $th->getMessage());
        }
    }

    public function store(PromotionRequest $request): JsonResponse
    {
        try {
            $promotion = $this->promotionRepository->create($request->validated());
            return ResponseHelper::success(new PromotionResource($promotion), 'Promotion berhasil dibuat', 201);
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal membuat promotion: ' . $th->getMessage());
        }
    }

    public function update(PromotionRequest $request, string $id): JsonResponse
    {
        try {
            $promotion = $this->promotionRepository->update($id, $request->validated());
            if (!$promotion) {
                return ResponseHelper::error('Promotion tidak ditemukan', 404);
            }

            return ResponseHelper::success(new PromotionResource($promotion), 'Promotion berhasil diperbarui');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memperbarui promotion: ' . $th->getMessage());
        }
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $deleted = $this->promotionRepository->delete($id);
            if (!$deleted) {
                return ResponseHelper::error('Promotion tidak ditemukan', 404);
            }

            return ResponseHelper::success(null, 'Promotion berhasil dihapus');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal menghapus promotion: ' . $th->getMessage());
        }
    }

    public function showBySlug(string $slug): JsonResponse
    {
        try {
            $promotion = $this->promotionRepository->getBySlug($slug);
            if (!$promotion) {
                return ResponseHelper::error('Promotion tidak ditemukan', 404);
            }

            return ResponseHelper::success(new PromotionResource($promotion), 'Promotion berhasil diambil');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil promotion: ' . $th->getMessage());
        }
    }
}
