<?php

namespace App\Http\Controllers;

use App\Http\Requests\SectionRequest;
use App\Contracts\Interfaces\SectionInterface;
use App\Helpers\ResponseHelper;
use App\Http\Resources\Section\SectionResource;
use Illuminate\Http\JsonResponse;
use App\Helpers\PaginateHelper;
use App\Http\Resources\Section\SectionPaginateResource;

class SectionController extends Controller
{
    protected $sectionRepository;

    public function __construct(SectionInterface $sectionRepository)
    {
        $this->sectionRepository = $sectionRepository;
    }

    public function index()
    {
        try {
            $perPage = request()->get('per_page', 10);
            $sections = $this->sectionRepository->paginate($perPage);

            return ResponseHelper::success(
                SectionPaginateResource::make($sections, PaginateHelper::getPaginate($sections)),
                'Daftar section berhasil diambil',
                pagination: true
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }


    public function show(string $id): JsonResponse
    {
        try {
            $section = $this->sectionRepository->getById($id);
            if (!$section) {
                return ResponseHelper::error('Section tidak ditemukan', 404);
            }

            return ResponseHelper::success(new SectionResource($section), 'Detail section berhasil diambil');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil detail section: ' . $th->getMessage(), 400);
        }
    }

    public function store(SectionRequest $request): JsonResponse
    {
        try {
            $section = $this->sectionRepository->create($request->validated());

            return ResponseHelper::success(new SectionResource($section), 'Section berhasil dibuat', 201);
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal membuat section: ' . $th->getMessage(), 400);
        }
    }

    public function update(SectionRequest $request, string $id): JsonResponse
    {
        try {
            $section = $this->sectionRepository->update($id, $request->validated());
            if (!$section) {
                return ResponseHelper::error('Section tidak ditemukan', 404);
            }

            return ResponseHelper::success(new SectionResource($section), 'Section berhasil diperbarui');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memperbarui section: ' . $th->getMessage(), 400);
        }
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $deleted = $this->sectionRepository->delete($id);
            if (!$deleted) {
                return ResponseHelper::error('Section tidak ditemukan', 404);
            }

            return ResponseHelper::success(null, 'Section berhasil dihapus');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal menghapus section: ' . $th->getMessage(), 400);
        }
    }

    public function showBySlug(string $slug): JsonResponse
    {
        try {
            $section = $this->sectionRepository->getBySlug($slug);

            return ResponseHelper::success(new SectionResource($section), 'Section berhasil diambil');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil section: ' . $th->getMessage(), 404);
        }
    }
}
