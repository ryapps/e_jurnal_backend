<?php

namespace App\Http\Controllers;

use App\Http\Requests\FooterRequest;
use App\Contracts\Interfaces\FooterInterface;
use App\Helpers\ResponseHelper;
use App\Http\Resources\Footer\FooterResource;
use App\Http\Resources\Footer\FooterPaginateResource;
use App\Helpers\PaginateHelper;
use App\Http\Handlers\FooterHandler;
use Illuminate\Http\JsonResponse;

class FooterController extends Controller
{
    protected FooterInterface $footerRepository;
    protected FooterHandler $footerHandler;

    public function __construct(FooterInterface $footerRepository, FooterHandler $footerHandler)
    {
        $this->footerRepository = $footerRepository;
        $this->footerHandler = $footerHandler;
    }

    public function index(): JsonResponse
    {
        try {
            $perPage = request()->get('per_page', 10);
            $footers = $this->footerRepository->paginate($perPage);

            return ResponseHelper::success(
                FooterPaginateResource::make($footers, PaginateHelper::getPaginate($footers)),
                'Daftar footer berhasil diambil',
                pagination: true
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil data footer: ' . $th->getMessage(), 400);
        }
    }

    public function show(string $section_id, string $id): JsonResponse
    {
        try {
            $footer = $this->footerRepository->getBySectionAndId($section_id, $id);

            if (!$footer) {
                return ResponseHelper::error('Footer tidak ditemukan di section ini', 404);
            }

            return ResponseHelper::success(new FooterResource($footer), 'Detail footer berhasil diambil');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil detail footer: ' . $th->getMessage().$th->getFile().$th->getLine(), 400);
        }
    }

    public function store(FooterRequest $request, string $section_id): JsonResponse
    {
        try {
            $validated = $request->validated();
            $footer = $this->footerHandler->handleCreate($validated, $section_id);

            return ResponseHelper::success(new FooterResource($footer), 'Footer berhasil dibuat', 201);
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal membuat footer: ' . $th->getMessage(), 400);
        }
    }

    public function update(FooterRequest $request, string $section_id, string $id): JsonResponse
    {
        try {
            $validated = $request->validated();
            $footer = $this->footerHandler->handleUpdate($validated, $section_id, $id);

            if (!$footer) {
                return ResponseHelper::error('Footer tidak ditemukan di section ini', 404);
            }

            return ResponseHelper::success(new FooterResource($footer), 'Footer berhasil diperbarui');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memperbarui footer: ' . $th->getMessage(), 400);
        }
    }

    public function destroy(string $section_id, string $id): JsonResponse
    {
        try {
            $deleted = $this->footerHandler->handleDelete($section_id, $id);
            if (!$deleted) {
                return ResponseHelper::error('Footer tidak ditemukan di section ini', 404);
            }

            return ResponseHelper::success(null, 'Footer berhasil dihapus');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal menghapus footer: ' . $th->getMessage(), 400);
        }
    }
}
