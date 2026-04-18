<?php

namespace App\Http\Controllers;

use App\Http\Requests\SponsorRequest;
use App\Contracts\Interfaces\SponsorInterface;
use App\Helpers\ResponseHelper;
use App\Http\Resources\Sponsor\SponsorResource;
use App\Http\Resources\Sponsor\SponsorPaginateResource;
use App\Helpers\PaginateHelper;
use App\Http\Handlers\SponsorHandler;
use Illuminate\Http\JsonResponse;

class SponsorController extends Controller
{
    protected SponsorInterface $sponsorRepository;
    protected SponsorHandler $sponsorHandler;

    public function __construct(SponsorInterface $sponsorRepository, SponsorHandler $sponsorHandler)
    {
        $this->sponsorRepository = $sponsorRepository;
        $this->sponsorHandler = $sponsorHandler;
    }

    public function index(): JsonResponse
    {
        try {
            $perPage = request()->get('per_page', 10);
            $sponsors = $this->sponsorRepository->paginate($perPage);

            return ResponseHelper::success(
                SponsorPaginateResource::make($sponsors, PaginateHelper::getPaginate($sponsors)),
                'Daftar sponsor berhasil diambil',
                pagination: true
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil data sponsor: ' . $th->getMessage(), 400);
        }
    }

    public function show(string $section_id, string $id): JsonResponse
    {
        try {
            $sponsor = $this->sponsorRepository->getBySectionAndId($section_id, $id);

            if (!$sponsor) {
                return ResponseHelper::error('Sponsor tidak ditemukan di section ini', 404);
            }

            return ResponseHelper::success(new SponsorResource($sponsor), 'Detail sponsor berhasil diambil');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil detail sponsor: ' . $th->getMessage(), 400);
        }
    }

    public function store(SponsorRequest $request, string $section_id): JsonResponse
    {
        try {
            $sponsor = $this->sponsorHandler->handleCreate($request->validated(), $section_id);

            return ResponseHelper::success(new SponsorResource($sponsor), 'Sponsor berhasil dibuat', 201);
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal membuat sponsor: ' . $th->getMessage(), 400);
        }
    }

    public function update(SponsorRequest $request, string $section_id, string $id): JsonResponse
    {
        try {
            $data = $request->all();
            $sponsor = $this->sponsorHandler->handleUpdate($data, $section_id, $id);

            if (!$sponsor) {
                return ResponseHelper::error('Sponsor tidak ditemukan di section ini', 404);
            }

            return ResponseHelper::success(new SponsorResource($sponsor), 'Sponsor berhasil diperbarui');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memperbarui sponsor: ' . $th->getMessage(), 400);
        }
    }

    public function destroy(string $section_id, string $id): JsonResponse
    {
        try {
            $deleted = $this->sponsorHandler->handleDelete($section_id, $id);

            if (!$deleted) {
                return ResponseHelper::error('Sponsor tidak ditemukan di section ini', 404);
            }

            return ResponseHelper::success(null, 'Sponsor berhasil dihapus');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal menghapus sponsor: ' . $th->getMessage(), 400);
        }
    }
}
