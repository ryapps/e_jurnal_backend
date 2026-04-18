<?php

namespace App\Http\Controllers;

use App\Contracts\Interfaces\TestimonialInterface;
use App\Helpers\ResponseHelper;
use App\Helpers\PaginateHelper;
use App\Http\Requests\TestimonialRequest;
use App\Http\Resources\Testimonial\TestimonialResource;
use App\Http\Resources\Testimonial\TestimonialPaginateResource;
use App\Http\Handlers\TestimonialHandler;
use Illuminate\Http\JsonResponse;

class TestimonialController extends Controller
{
    protected TestimonialInterface $testimonialRepository;
    protected TestimonialHandler $testimonialHandler;

    public function __construct(TestimonialInterface $testimonialRepository, TestimonialHandler $testimonialHandler)
    {
        $this->testimonialRepository = $testimonialRepository;
        $this->testimonialHandler = $testimonialHandler;
    }

    public function index(): JsonResponse
    {
        try {
            $perPage = request()->get('per_page', 10);
            $testimonials = $this->testimonialRepository->paginate($perPage);

            return ResponseHelper::success(
                new TestimonialPaginateResource($testimonials->items(), PaginateHelper::getPaginate($testimonials)),
                'Daftar testimonial berhasil diambil'
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil testimonial: ' . $th->getMessage());
        }
    }

    public function show(string $section_id, string $id): JsonResponse
    {
        try {
            $testimonial = $this->testimonialRepository->getBySectionAndId($section_id, $id);
            if (!$testimonial) {
                return ResponseHelper::error('Testimonial tidak ditemukan', 404);
            }

            return ResponseHelper::success(new TestimonialResource($testimonial));
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil detail testimonial: ' . $th->getMessage());
        }
    }

    public function store(TestimonialRequest $request, string $section_id): JsonResponse
    {
        try {
            $testimonial = $this->testimonialHandler->handleCreate($request->validated(),$section_id);

            return ResponseHelper::success(new TestimonialResource($testimonial), 'Testimonial berhasil dibuat', 201);
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal membuat testimonial: ' . $th->getMessage());
        }
    }

    public function update(TestimonialRequest $request,string $section_id, string $id): JsonResponse
    {
        try {
            $testimonial = $this->testimonialHandler->handleUpdate($request->validated(),$section_id, $id);
            if (!$testimonial) {
                return ResponseHelper::error('Testimonial tidak ditemukan', 404);
            }

            return ResponseHelper::success(new TestimonialResource($testimonial), 'Testimonial berhasil diperbarui');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memperbarui testimonial: ' . $th->getMessage());
        }
    }

    public function destroy(string $section_id, string $id): JsonResponse
    {
        try {
            $deleted = $this->testimonialHandler->handleDelete($section_id,$id);
            if (!$deleted) {
                return ResponseHelper::error('Testimonial tidak ditemukan', 404);
            }
            return ResponseHelper::success(null, 'Testimonial berhasil dihapus');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal menghapus testimonial: ' . $th->getMessage());
        }
    }

    public function showBySlug(string $slug): JsonResponse
    {
        try {
            $testimonial = $this->testimonialRepository->getBySlug($slug);
            if (!$testimonial) {
                return ResponseHelper::error('Testimonial tidak ditemukan', 404);
            }

            return ResponseHelper::success(new TestimonialResource($testimonial), 'Testimonial berhasil diambil');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil testimonial: ' . $th->getMessage());
        }
    }
}
