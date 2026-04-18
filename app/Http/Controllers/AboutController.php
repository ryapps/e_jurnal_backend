<?php

namespace App\Http\Controllers;

use App\Http\Requests\AboutRequest;
use App\Contracts\Interfaces\AboutInterface;
use App\Helpers\ResponseHelper;
use App\Http\Resources\About\AboutResource;
use App\Http\Resources\About\AboutPaginateResource;
use App\Helpers\PaginateHelper;
use App\Http\Handlers\AboutHandler;
use Illuminate\Http\JsonResponse;

class AboutController extends Controller
{
    protected AboutInterface $aboutRepository;
    protected AboutHandler $aboutHandler;

    public function __construct(AboutInterface $aboutRepository, AboutHandler $aboutHandler)
    {
        $this->aboutRepository = $aboutRepository;
        $this->aboutHandler = $aboutHandler;
    }

    public function index(): JsonResponse
    {
        try {
            $perPage = request()->get('per_page', 10);
            $abouts = $this->aboutRepository->paginate($perPage);

            return ResponseHelper::success(
                AboutPaginateResource::make($abouts, PaginateHelper::getPaginate($abouts)),
                'Daftar about berhasil diambil',
                pagination: true
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil data about: ' . $th->getMessage(), 400);
        }
    }

    public function show(string $section_id, string $id): JsonResponse
    {
        try {
            $about = $this->aboutRepository->getBySectionAndId($section_id, $id);

            if (!$about) {
                return ResponseHelper::error('About tidak ditemukan di section ini', 404);
            }

            return ResponseHelper::success(new AboutResource($about), 'Detail about berhasil diambil');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil detail about: ' . $th->getMessage(), 400);
        }
    }

    public function store(AboutRequest $request, string $section_id): JsonResponse
    {
        try {
            $about = $this->aboutHandler->handleCreate($request->validated(), $section_id);

            return ResponseHelper::success(new AboutResource($about), 'About berhasil dibuat', 201);
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal membuat about: ' . $th->getMessage(), 400);
        }
    }

    public function update(AboutRequest $request, string $section_id, string $id): JsonResponse
    {
        try {
            $data = $request->all();

            $about = $this->aboutHandler->handleUpdate($data, $section_id, $id);

            if (!$about) {
                return ResponseHelper::error('About tidak ditemukan di section ini', 404);
            }

            return ResponseHelper::success(new AboutResource($about), 'About berhasil diperbarui');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memperbarui about: ' . $th->getMessage(), 400);
        }
    }

    public function destroy(string $section_id, string $id): JsonResponse
    {
        try {
            $deleted = $this->aboutHandler->handleDelete($section_id, $id);
            if (!$deleted) {
                return ResponseHelper::error('About tidak ditemukan di section ini', 404);
            }

            return ResponseHelper::success(null, 'About berhasil dihapus');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal menghapus about: ' . $th->getMessage(), 400);
        }
    }
}
