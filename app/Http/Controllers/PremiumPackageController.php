<?php

namespace App\Http\Controllers;

use App\Http\Requests\PremiumPackageRequest;
use App\Contracts\Interfaces\PremiumPackageInterface;
use App\Helpers\ResponseHelper;
use App\Http\Resources\PremiumPackage\PremiumPackageResource;
use App\Http\Resources\PremiumPackage\PremiumPackagePaginateResource;
use App\Helpers\PaginateHelper;
use Illuminate\Http\JsonResponse;

class PremiumPackageController extends Controller
{
    protected PremiumPackageInterface $premiumPackageRepository;

    public function __construct(PremiumPackageInterface $premiumPackageRepository)
    {
        $this->premiumPackageRepository = $premiumPackageRepository;
    }

    // Get All Premium Packages with Pagination
     public function index(): JsonResponse
    {
        try {
            $perPage = request()->get('per_page', 10);
            $search  = request()->get('search');

            $packages = $this->premiumPackageRepository->paginate($perPage, $search);

            return ResponseHelper::success(
                PremiumPackagePaginateResource::make($packages, PaginateHelper::getPaginate($packages)),
                'Daftar paket premium berhasil diambil',
                pagination: true
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(
                'Gagal mengambil data paket premium: ' . $th->getMessage(),
                400
            );
        }
    }

    // Get Premium Package by ID
    public function show(string $id): JsonResponse
    {
        try {
            $package = $this->premiumPackageRepository->find($id);

            if (!$package) {
                return ResponseHelper::error('Paket premium tidak ditemukan', 404);
            }

            return ResponseHelper::success(
                new PremiumPackageResource($package),
                'Detail paket premium berhasil diambil'
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil detail paket premium: ' . $th->getMessage(), 400);
        }
    }

    // Create Premium Package
    public function store(PremiumPackageRequest $request): JsonResponse
    {
        try {
            $package = $this->premiumPackageRepository->create($request->validated());

            return ResponseHelper::success(
                new PremiumPackageResource($package),
                'Paket premium berhasil dibuat',
                201
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal membuat paket premium: ' . $th->getMessage(), 400);
        }
    }

    // Update Premium Package
    public function update(PremiumPackageRequest $request, string $id): JsonResponse
    {
        try {
            $package = $this->premiumPackageRepository->update($id, $request->validated());

            if (!$package) {
                return ResponseHelper::error('Paket premium tidak ditemukan', 404);
            }

            return ResponseHelper::success(
                new PremiumPackageResource($package),
                'Paket premium berhasil diperbarui'
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memperbarui paket premium: ' . $th->getMessage(), 400);
        }
    }

    // Delete Premium Package
    public function destroy(string $id): JsonResponse
    {
        try {
            $deleted = $this->premiumPackageRepository->delete($id);

            if (!$deleted) {
                return ResponseHelper::error('Paket premium tidak ditemukan', 404);
            }

            return ResponseHelper::success(null, 'Paket premium berhasil dihapus');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal menghapus paket premium: ' . $th->getMessage(), 400);
        }
    }

    //Get By Student
    public function preimumPackageByStudent(): JsonResponse
    {
        try {
             $perPage = request()->get('per_page', 10);
            $search  = request()->get('search');

            $packages = $this->premiumPackageRepository->getByStudent($perPage, $search);

            return ResponseHelper::success(
                PremiumPackagePaginateResource::make($packages, PaginateHelper::getPaginate($packages)),
                'Daftar paket premium siswa berhasil diambil',
                pagination: true
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil detail paket premium siswa: ' . $th->getMessage(), 400);
        }
    }
    //Get By Teacher
    public function preimumPackageByTeacher(): JsonResponse
    {
        try {
             $perPage = request()->get('per_page', 10);
            $search  = request()->get('search');

            $packages = $this->premiumPackageRepository->getByTeacher($perPage, $search);

            return ResponseHelper::success(
                PremiumPackagePaginateResource::make($packages, PaginateHelper::getPaginate($packages)),
                'Daftar paket premium siswa berhasil diambil',
                pagination: true
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil detail paket premium siswa: ' . $th->getMessage(), 400);
        }
    }
}
