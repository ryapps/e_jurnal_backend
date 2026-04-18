<?php

namespace App\Http\Controllers;

use App\Http\Requests\NewsRequest;
use App\Contracts\Interfaces\NewsInterface;
use App\Helpers\ResponseHelper;
use App\Http\Resources\News\NewsResource;
use App\Http\Resources\News\NewsPaginateResource;
use App\Helpers\PaginateHelper;
use App\Http\Handlers\NewsHandler;
use Illuminate\Http\JsonResponse;

class NewsController extends Controller
{
    protected NewsInterface $newsRepository;
    protected NewsHandler $newsHandler;

    public function __construct(NewsInterface $newsRepository, NewsHandler $newsHandler)
    {
        $this->newsRepository = $newsRepository;
        $this->newsHandler = $newsHandler;
    }

    public function index(): JsonResponse
    {
        try {
            $perPage    = request()->get('per_page', 10);
            $search     = request()->get('search');
            $categoryId = request()->get('category_id');

            $news = $this->newsRepository->paginate($perPage, $search, $categoryId);

            return ResponseHelper::success(
                NewsPaginateResource::make($news, PaginateHelper::getPaginate($news)),
                'Daftar berita berhasil diambil',
                pagination: true
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil data berita: ' . $th->getMessage(), 400);
        }
    }

    public function show(string $id): JsonResponse
    {
        try {
            $news = $this->newsRepository->getById($id);

            if (!$news) {
                return ResponseHelper::error('Berita tidak ditemukan', 404);
            }

            $this->newsRepository->incrementViews($id);

            return ResponseHelper::success(new NewsResource($news), 'Detail berita berhasil diambil');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil detail berita: ' . $th->getMessage(), 400);
        }
    }

    public function store(NewsRequest $request): JsonResponse
    {
        try {
            $news = $this->newsHandler->handleCreate($request->validated());

            return ResponseHelper::success(
                new NewsResource($news),
                'Berita berhasil dibuat',
                201
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal membuat berita: ' . $th->getMessage(), 400);
        }
    }

    public function update(NewsRequest $request, string $id): JsonResponse
    {
        try {
            $data = $request->all();
            $news = $this->newsHandler->handleUpdate($data, $id);

            if (!$news) {
                return ResponseHelper::error('Berita tidak ditemukan', 404);
            }

            return ResponseHelper::success(new NewsResource($news), 'Berita berhasil diperbarui');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memperbarui berita: ' . $th->getMessage(), 400);
        }
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $deleted = $this->newsHandler->handleDelete($id);

            if (!$deleted) {
                return ResponseHelper::error('Berita tidak ditemukan', 404);
            }

            return ResponseHelper::success(null, 'Berita berhasil dihapus');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal menghapus berita: ' . $th->getMessage(), 400);
        }
    }

    public function showBySlug(string $slug): JsonResponse
    {
        try {
            $news = $this->newsRepository->getBySlug($slug);

            if (!$news) {
                return ResponseHelper::error('Berita tidak ditemukan', 404);
            }

            $this->newsRepository->incrementViewsBySlug($slug);

            return ResponseHelper::success(new NewsResource($news), 'Berita berhasil diambil');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil berita: ' . $th->getMessage(), 404);
        }
    }

}
