<?php

namespace App\Http\Controllers;

use App\Contracts\Interfaces\LandingPageAppsInterface;
use App\Helpers\ResponseHelper;
use App\Helpers\PaginateHelper;
use App\Http\Requests\LandingPageAppsRequest;
use App\Http\Resources\LandingPageApps\LandingPageAppsResource;
use App\Http\Resources\LandingPageApps\LandingPageAppsPaginateResource;
use Illuminate\Http\JsonResponse;
use Throwable;

class LandingPageAppsController extends Controller
{
    protected LandingPageAppsInterface $landingRepository;

    public function __construct(LandingPageAppsInterface $landingRepository)
    {
        $this->landingRepository = $landingRepository;
    }

    //menampilkan seluruh data dengan pagination dan return sesuai resource
    public function index(): JsonResponse
    {
        try {
            $perPage = request()->get('per_page', 10);
            $landing = $this->landingRepository->paginate($perPage);

            return ResponseHelper::success(
                new LandingPageAppsPaginateResource(
                    LandingPageAppsResource::collection($landing->items()),
                    PaginateHelper::getPaginate($landing)
                ),
                'Data landing page berhasil diambil'
            );
        } catch (Throwable $th) {
            return ResponseHelper::error('Gagal mengambil data landing page: ' . $th->getMessage());
        }
    }

    //menampilkan detail data dengan id
    public function show(string $id): JsonResponse
    {
        try {
            $landing = $this->landingRepository->getById($id);
            if (!$landing) {
                return ResponseHelper::error('Data landing page tidak ditemukan', 404);
            }

            return ResponseHelper::success(new LandingPageAppsResource($landing));
        } catch (Throwable $th) {
            return ResponseHelper::error('Gagal mengambil data landing page: ' . $th->getMessage());
        }
    }

    //menambah data
    public function store(LandingPageAppsRequest $request): JsonResponse
    {
        try {
            $landingPages = $this->landingRepository->create($request->validated());

            return ResponseHelper::success(
                LandingPageAppsResource::collection($landingPages),
                'Data landing page berhasil dibuat',
                201
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal membuat data landing page: ' . $th->getMessage());
        }
    }

    //mengupdate data
    public function update(LandingPageAppsRequest $request, string $id): JsonResponse
    {
        try {
            $updatedItem = $this->landingRepository->update($request->validated(), $id);

            if (!$updatedItem) {
                return ResponseHelper::error('Data landing page tidak ditemukan', 404);
            }

            return ResponseHelper::success(
                new LandingPageAppsResource($updatedItem),
                'Data landing page berhasil diperbarui'
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memperbarui data landing page: ' . $th->getMessage());
        }
    }

    //menghapus data
    public function destroy(string $id): JsonResponse
    {
        try {
            $deleted = $this->landingRepository->delete($id);
            if (!$deleted) {
                return ResponseHelper::error('Data landing page tidak ditemukan', 404);
            }

            return ResponseHelper::success(null, 'Data landing page berhasil dihapus');
        } catch (Throwable $th) {
            return ResponseHelper::error('Gagal menghapus data landing page: ' . $th->getMessage());
        }
    }
}
