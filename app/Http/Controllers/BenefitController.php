<?php

namespace App\Http\Controllers;

use App\Http\Requests\BenefitRequest;
use App\Contracts\Interfaces\BenefitInterface;
use App\Helpers\ResponseHelper;
use App\Helpers\PaginateHelper;
use App\Http\Resources\Benefit\BenefitResource;
use App\Http\Resources\Benefit\BenefitPaginateResource;
use Illuminate\Http\JsonResponse;

class BenefitController extends Controller
{
    protected BenefitInterface $benefitRepository;

    public function __construct(BenefitInterface $benefitRepository)
    {
        $this->benefitRepository = $benefitRepository;
    }

    public function index(): JsonResponse
    {
        try {
            $perPage = request()->get('per_page', 10);
            $benefits = $this->benefitRepository->paginate($perPage);

            return ResponseHelper::success(
                BenefitPaginateResource::make($benefits, PaginateHelper::getPaginate($benefits)),
                'Daftar benefit berhasil diambil',
                pagination: true
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil daftar benefit: ' . $th->getMessage(), 400);
        }
    }

    public function show(string $id): JsonResponse
    {
        try {
            $benefit = $this->benefitRepository->getById($id);
            if (!$benefit) {
                return ResponseHelper::error('Benefit tidak ditemukan', 404);
            }

            return ResponseHelper::success(new BenefitResource($benefit), 'Detail benefit berhasil diambil');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil detail benefit: ' . $th->getMessage(), 400);
        }
    }

    public function store(BenefitRequest $request): JsonResponse
    {
        try {
            $benefit = $this->benefitRepository->create($request->validated());

            return ResponseHelper::success(new BenefitResource($benefit), 'Benefit berhasil dibuat', 201);
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal membuat benefit: ' . $th->getMessage(), 400);
        }
    }

    public function update(BenefitRequest $request, string $id): JsonResponse
    {
        try {
            $benefit = $this->benefitRepository->update($id, $request->validated());
            if (!$benefit) {
                return ResponseHelper::error('Benefit tidak ditemukan', 404);
            }

            return ResponseHelper::success(new BenefitResource($benefit), 'Benefit berhasil diperbarui');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memperbarui benefit: ' . $th->getMessage(), 400);
        }
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $deleted = $this->benefitRepository->delete($id);
            if (!$deleted) {
                return ResponseHelper::error('Benefit tidak ditemukan', 404);
            }

            return ResponseHelper::success(null, 'Benefit berhasil dihapus');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal menghapus benefit: ' . $th->getMessage(), 400);
        }
    }

    public function showBySlug(string $slug): JsonResponse
    {
        try {
            $benefit = $this->benefitRepository->getBySlug($slug);

            return ResponseHelper::success(new BenefitResource($benefit), 'Benefit berhasil diambil');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil benefit: ' . $th->getMessage(), 404);
        }
    }

    public function showBySection(string $sectionId): JsonResponse
    {
        try {
            $benefits = $this->benefitRepository->getBySection($sectionId);

            return ResponseHelper::success(
                BenefitResource::collection($benefits),
                'Daftar benefit berdasarkan section berhasil diambil'
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil benefit berdasarkan section: ' . $th->getMessage(), 400);
        }
    }
}
