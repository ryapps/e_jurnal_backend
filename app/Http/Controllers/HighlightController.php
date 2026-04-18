<?php

namespace App\Http\Controllers;

use App\Http\Requests\HighlightRequest;
use App\Contracts\Interfaces\HighlightInterface;
use App\Http\Resources\Highlights\HighlightResource;
use App\Http\Resources\Highlights\HighlightPaginateResource;
use App\Helpers\ResponseHelper;
use App\Helpers\PaginateHelper;
use App\Http\Handlers\HighlightHandler;
use Illuminate\Http\JsonResponse;

class HighlightController extends Controller
{
    protected HighlightInterface $highlightRepository;
    protected HighlightHandler $highlightHandler;

    public function __construct(HighlightInterface $highlightRepository, HighlightHandler $highlightHandler)
    {
        $this->highlightRepository = $highlightRepository;
        $this->highlightHandler = $highlightHandler;
    }

    public function index(): JsonResponse
    {
        try {
            $perPage = request()->get('per_page', 10);
            $highlights = $this->highlightRepository->paginate($perPage);

            return ResponseHelper::success(
                HighlightPaginateResource::make($highlights, PaginateHelper::getPaginate($highlights)),
                'Daftar highlight berhasil diambil',
                pagination: true
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil data highlight: ' . $th->getMessage(), 400);
        }
    }

    public function show(string $id): JsonResponse
    {
        try {
            $highlight = $this->highlightRepository->getById($id);
            if (!$highlight) {
                return ResponseHelper::error('Highlight tidak ditemukan', 404);
            }

            return ResponseHelper::success(
                (new HighlightResource($highlight))->resolve(),
                'Detail highlight berhasil diambil'
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil detail highlight: ' . $th->getMessage(), 400);
        }
    }

    public function store(HighlightRequest $request): JsonResponse
    {
        try {
            $highlight = $this->highlightHandler->handleCreate($request->validated());

            return ResponseHelper::success(
                (new HighlightResource($highlight))->resolve(),
                'Highlight berhasil dibuat',
                201
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal membuat highlight: ' . $th->getMessage(), 400);
        }
    }

    public function update(HighlightRequest $request, string $id): JsonResponse
    {
        try {
            $highlight = $this->highlightHandler->handleUpdate($request->validated(), $id);
            if (!$highlight) {
                return ResponseHelper::error('Highlight tidak ditemukan', 404);
            }

            return ResponseHelper::success(
                (new HighlightResource($highlight))->resolve(),
                'Highlight berhasil diperbarui'
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memperbarui highlight: ' . $th->getMessage(), 400);
        }
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $deleted = $this->highlightHandler->handleDelete($id);
            if (!$deleted) {
                return ResponseHelper::error('Highlight tidak ditemukan', 404);
            }

            return ResponseHelper::success(null, 'Highlight berhasil dihapus');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal menghapus highlight: ' . $th->getMessage(), 400);
        }
    }

    public function showBySlug(string $slug): JsonResponse
    {
        try {
            $highlight = $this->highlightRepository->getBySlug($slug);
            if (!$highlight) {
                return ResponseHelper::error('Highlight tidak ditemukan', 404);
            }

            return ResponseHelper::success(
                (new HighlightResource($highlight))->resolve(),
                'Highlight berhasil diambil'
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil highlight: ' . $th->getMessage(), 404);
        }
    }
}
