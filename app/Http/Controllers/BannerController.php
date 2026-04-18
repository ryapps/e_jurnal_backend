<?php

namespace App\Http\Controllers;

use App\Http\Requests\BannerRequest;
use App\Contracts\Interfaces\BannerInterface;
use App\Helpers\ResponseHelper;
use App\Http\Resources\Banner\BannerResource;
use App\Http\Resources\Banner\BannerPaginateResource;
use App\Helpers\PaginateHelper;
use App\Http\Handlers\BannerHandler;
use Illuminate\Http\JsonResponse;

class BannerController extends Controller
{
    protected BannerInterface $bannerRepository;
    protected BannerHandler $bannerHandler;
    public function __construct(BannerInterface $bannerRepository, BannerHandler $bannerHandler)
    {
        $this->bannerRepository = $bannerRepository;
        $this->bannerHandler = $bannerHandler;
    }

    public function index(): JsonResponse
    {
        try {
            $perPage = request()->get('per_page', 10);
            $banners = $this->bannerRepository->paginate($perPage);

            return ResponseHelper::success(
                BannerPaginateResource::make($banners, PaginateHelper::getPaginate($banners)),
                'Daftar banner berhasil diambil',
                pagination: true
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil data banner: ' . $th->getMessage(), 400);
        }
    }

    public function show(string $section_id, string $id): JsonResponse
    {
        try {
            $banner = $this->bannerRepository->getBySectionAndId($section_id, $id);

            if (!$banner) {
                return ResponseHelper::error('Banner tidak ditemukan di section ini', 404);
            }

            return ResponseHelper::success(new BannerResource($banner), 'Detail banner berhasil diambil');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil detail banner: ' . $th->getMessage(), 400);
        }
    }

    public function store(BannerRequest $request, string $section_id): JsonResponse
    {
        try {
            $banner = $this->bannerHandler->handleCreate($request->validated(), $section_id);
            return ResponseHelper::success(new BannerResource($banner), 'Banner berhasil dibuat', 201);
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal membuat banner: ' . $th->getMessage(), 400);
        }
    }

    public function update(BannerRequest $request, string $section_id, string $id): JsonResponse
    {
        try {
            $data = $request->all();
            $banner = $this->bannerHandler->handleUpdate($data, $section_id, $id);

            if (!$banner) {
                return ResponseHelper::error('Banner tidak ditemukan di section ini', 404);
            }

            return ResponseHelper::success(new BannerResource($banner), 'Banner berhasil diperbarui');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memperbarui banner: ' . $th->getMessage(), 400);
        }
    }

    public function destroy(string $section_id, string $id): JsonResponse
    {
        try {
            $deleted = $this->bannerHandler->handleDelete($section_id, $id);
            if (!$deleted) {
                return ResponseHelper::error('Banner tidak ditemukan di section ini', 404);
            }

            return ResponseHelper::success(null, 'Banner berhasil dihapus');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal menghapus banner: ' . $th->getMessage(), 400);
        }
    }

    public function showBySlug(string $section_id, string $slug): JsonResponse
    {
        try {
            $banner = $this->bannerRepository->getBySlug($section_id, $slug);
            return ResponseHelper::success(new BannerResource($banner), 'Banner berhasil diambil');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil banner: ' . $th->getMessage(), 404);
        }
    }
}
