<?php

namespace App\Http\Controllers;

use App\Contracts\Interfaces\CategoryInterface;
use App\Http\Requests\CategoryRequest;
use App\Http\Resources\Category\CategoryResource;
use App\Http\Resources\Category\CategoryPaginateResource;
use App\Helpers\ResponseHelper;
use App\Helpers\PaginateHelper;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    protected CategoryInterface $categoryRepository;

    public function __construct(CategoryInterface $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    public function index(): JsonResponse
    {
        try {
            $perPage = request()->get('per_page', 10);
            $search  = request()->get('search');

            $categories = $this->categoryRepository->paginate($perPage, $search);

            return ResponseHelper::success(
                new CategoryPaginateResource($categories, PaginateHelper::getPaginate($categories)),
                'Daftar kategori berhasil diambil',
                pagination: true
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil kategori: ' . $th->getMessage(), 400);
        }
    }

    public function show(string $id): JsonResponse
    {
        $category = $this->categoryRepository->getById($id);

        if (!$category) {
            return ResponseHelper::error('Kategori tidak ditemukan', 404);
        }

        return ResponseHelper::success(new CategoryResource($category), 'Detail kategori berhasil diambil');
    }

    public function store(CategoryRequest $request): JsonResponse
    {
        try {
            $category = $this->categoryRepository->create($request->validated());

            return ResponseHelper::success(new CategoryResource($category), 'Kategori berhasil dibuat', 201);
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal membuat kategori: ' . $th->getMessage(), 400);
        }
    }

    public function update(CategoryRequest $request, string $id): JsonResponse
    {
        try {
            $category = $this->categoryRepository->update($id, $request->validated());

            if (!$category) {
                return ResponseHelper::error('Kategori tidak ditemukan', 404);
            }

            return ResponseHelper::success(new CategoryResource($category), 'Kategori berhasil diperbarui');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memperbarui kategori: ' . $th->getMessage(), 400);
        }
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $deleted = $this->categoryRepository->delete($id);

            if (!$deleted) {
                return ResponseHelper::error('Kategori tidak ditemukan', 404);
            }

            return ResponseHelper::success(null, 'Kategori berhasil dihapus');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal menghapus kategori: ' . $th->getMessage(), 400);
        }
    }
}
