<?php

namespace App\Http\Controllers;

use App\Contracts\Interfaces\FeatureInterface;
use App\Helpers\ResponseHelper;
use App\Helpers\PaginateHelper;
use App\Http\Requests\FeatureRequest;
use App\Http\Resources\Feature\FeatureResource;
use App\Http\Resources\Feature\FeaturePaginateResource;
use App\Http\Handlers\FeatureHandler;
use Illuminate\Http\JsonResponse;

class FeatureController extends Controller
{
    protected FeatureInterface $featureRepository;
    protected FeatureHandler $featureHandler;

    public function __construct(FeatureInterface $featureRepository, FeatureHandler $featureHandler)
    {
        $this->featureRepository = $featureRepository;
        $this->featureHandler = $featureHandler;
    }

    public function index(): JsonResponse
    {
        try {
            $perPage = request()->get('per_page', 10);
            $features = $this->featureRepository->paginate($perPage);

            return ResponseHelper::success(
                new FeaturePaginateResource($features->items(), PaginateHelper::getPaginate($features)),
                'Daftar fitur berhasil diambil'
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil daftar fitur: ' . $th->getMessage());
        }
    }

    public function show(string $id): JsonResponse
    {
        try {
            $feature = $this->featureRepository->getById($id);
            if (!$feature) {
                return ResponseHelper::error('Fitur tidak ditemukan', 404);
            }

            return ResponseHelper::success(new FeatureResource($feature));
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil detail fitur: ' . $th->getMessage());
        }
    }

    public function showBySlug(string $slug): JsonResponse
    {
        try {
            $feature = $this->featureRepository->getBySlug($slug);
            if (!$feature) {
                return ResponseHelper::error('Fitur tidak ditemukan', 404);
            }

            return ResponseHelper::success(new FeatureResource($feature), 'Fitur berhasil diambil');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil fitur: ' . $th->getMessage());
        }
    }

    public function store(FeatureRequest $request): JsonResponse
    {
        try {
            $feature = $this->featureHandler->handleCreate($request->validated());

            return ResponseHelper::success(new FeatureResource($feature), 'Fitur berhasil dibuat', 201);
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal membuat fitur: ' . $th->getMessage());
        }
    }

    public function update(FeatureRequest $request, string $id): JsonResponse
    {
        try {
            $feature = $this->featureHandler->handleUpdate($request->validated(), $id);
            if (!$feature) {
                return ResponseHelper::error('Fitur tidak ditemukan', 404);
            }

            return ResponseHelper::success(new FeatureResource($feature), 'Fitur berhasil diperbarui');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memperbarui fitur: ' . $th->getMessage());
        }
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $deleted = $this->featureHandler->handleDelete($id);
            if (!$deleted) {
                return ResponseHelper::error('Fitur tidak ditemukan', 404);
            }

            return ResponseHelper::success(null, 'Fitur berhasil dihapus');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal menghapus fitur: ' . $th->getMessage());
        }
    }

    public function getByApplicationId(string $applicationId): JsonResponse
    {
        try {
            $features = $this->featureRepository->getByApplicationId($applicationId);

            return ResponseHelper::success(
                FeatureResource::collection($features),
                'Fitur berdasarkan application ID berhasil diambil'
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil fitur: ' . $th->getMessage());
        }
    }

    public function getByApplicationSlug(string $slug): JsonResponse
    {
        try {
            $features = $this->featureRepository->getByApplicationSlug($slug);

            return ResponseHelper::success(
                FeatureResource::collection($features),
                'Fitur berdasarkan application slug berhasil diambil'
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil fitur: ' . $th->getMessage());
        }
    }
}
