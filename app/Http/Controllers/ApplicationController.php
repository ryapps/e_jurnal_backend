<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApplicationRequest;
use App\Contracts\Interfaces\ApplicationInterface;
use App\Helpers\ResponseHelper;
use App\Http\Resources\Application\ApplicationResource;
use App\Http\Resources\Application\ApplicationPaginateResource;
use App\Helpers\PaginateHelper;
use App\Http\Handlers\ApplicationHandler;
use Illuminate\Http\JsonResponse;

class ApplicationController extends Controller
{
    protected ApplicationInterface $applicationRepository;
    protected ApplicationHandler $applicationHandler;

    public function __construct(ApplicationInterface $applicationRepository, ApplicationHandler $applicationHandler)
    {
        $this->applicationRepository = $applicationRepository;
        $this->applicationHandler = $applicationHandler;
    }

    public function index(string $section_id): JsonResponse
    {
        try {
            $perPage = request()->get('per_page', 10);
            $search = request()->get('search');

            $applications = $this->applicationRepository
                ->paginateBySection($section_id, $perPage, $search);

            return ResponseHelper::success(
                ApplicationPaginateResource::make($applications, PaginateHelper::getPaginate($applications)),
                'Aplikasi berhasil diambil',
                pagination: true
            );

        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil aplikasi: '.$th->getMessage(), 400);
        }
    }

    public function all(): JsonResponse
    {
        $filters = request()->only('search');
        try {
            $applications = $this->applicationRepository->getAllWithRelations($filters);

            return ResponseHelper::success(
                ApplicationResource::collection($applications),
                'Semua aplikasi berhasil diambil'
            );

        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil semua aplikasi: ' . $th->getMessage(), 400);
        }
    }

    public function show(string $section_id, string $id): JsonResponse
    {
        try {
            $application = $this->applicationRepository->getBySectionAndId($section_id, $id);

            if (!$application) {
                return ResponseHelper::error('Aplikasi tidak ditemukan di section ini', 404);
            }

            return ResponseHelper::success(new ApplicationResource($application), 'Detail aplikasi berhasil diambil');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil detail aplikasi: ' . $th->getMessage(), 400);
        }
    }

    public function store(ApplicationRequest $request, string $section_id): JsonResponse
    {
        try {
            $application = $this->applicationHandler->handleCreate($request->validated(), $section_id);
            return ResponseHelper::success(new ApplicationResource($application), 'Aplikasi berhasil dibuat', 201);
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal membuat aplikasi: ' . $th->getMessage(), 400);
        }
    }

    public function update(ApplicationRequest $request, string $section_id, string $id): JsonResponse
    {
        try {
            $data = $request->all();

            $application = $this->applicationHandler->handleUpdate($data, $section_id, $id);

            if (!$application) {
                return ResponseHelper::error('Aplikasi tidak ditemukan di section ini', 404);
            }

            return ResponseHelper::success(new ApplicationResource($application), 'Aplikasi berhasil diperbarui');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memperbarui aplikasi: ' . $th->getMessage(), 400);
        }
    }

    public function destroy(string $section_id, string $id): JsonResponse
    {
        try {
            $deleted = $this->applicationHandler->handleDelete($section_id, $id);
            if (!$deleted) {
                return ResponseHelper::error('Aplikasi tidak ditemukan di section ini', 404);
            }

            return ResponseHelper::success(null, 'Aplikasi berhasil dihapus');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal menghapus aplikasi: ' . $th->getMessage(), 400);
        }
    }

    public function showBySlug(string $section_id, string $slug): JsonResponse
    {
        try {
            $application = $this->applicationRepository->getBySlug($section_id, $slug);

            if (!$application) {
                return ResponseHelper::error('Aplikasi tidak ditemukan di section ini', 404);
            }

            return ResponseHelper::success(new ApplicationResource($application), 'Aplikasi berhasil diambil');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil aplikasi: ' . $th->getMessage(), 404);
        }
    }
}
