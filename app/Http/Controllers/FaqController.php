<?php
namespace App\Http\Controllers;

use App\Contracts\Interfaces\FaqInterface;
use App\Helpers\PaginateHelper;
use App\Helpers\ResponseHelper;
use App\Http\Requests\FaqRequest;
use App\Http\Resources\Faq\FaqPaginateResource;
use App\Http\Resources\Faq\FaqResource;
use Illuminate\Http\JsonResponse;

class FaqController extends Controller
{
    protected FaqInterface $faqRepository;

    public function __construct(FaqInterface $faqRepository)
    {
        $this->faqRepository = $faqRepository;
    }

    public function index(): JsonResponse
    {
        try {
            $perPage = request()->get('per_page', 10);
            $faqs    = $this->faqRepository->paginate($perPage);

            return ResponseHelper::success(
                FaqPaginateResource::make($faqs, PaginateHelper::getPaginate($faqs)),
                'Daftar FAQ berhasil diambil',
                pagination: true
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil daftar FAQ: ' . $th->getMessage(), 400);
        }
    }

    public function show(string $section_id, string $id): JsonResponse
    {
        try {
            $faq = $this->faqRepository->getBySectionAndId($section_id, $id);
            if (! $faq) {
                return ResponseHelper::error('FAQ tidak ditemukan', 404);
            }
            return ResponseHelper::success(new FaqResource($faq), 'Detail FAQ berhasil diambil');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil detail FAQ: ' . $th->getMessage(), 400);
        }
    }

    public function store(FaqRequest $request, string $section_id): JsonResponse
    {
        $data = $request->validated();
        try {
            $data['section_id'] = $section_id;
            $faq                = $this->faqRepository->create($data);

            return ResponseHelper::success(new FaqResource($faq), 'FAQ berhasil dibuat', 201);
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal membuat FAQ: ' . $th->getMessage(), 400);
        }
    }

    public function update(FaqRequest $request, string $section_id, string $id): JsonResponse
    {
        try {
            $faq = $this->faqRepository->getBySectionAndId($section_id, $id);
            if (! $faq) {
                return ResponseHelper::error('FAQ tidak ditemukan', 404);
            }
            $updated = $this->faqRepository->update($section_id, $id, $request->validated());

            return ResponseHelper::success(new FaqResource($updated), 'FAQ berhasil diperbarui');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memperbarui FAQ: ' . $th->getMessage(), 400);
        }
    }

    public function destroy(string $section_id, string $id): JsonResponse
    {
        try {
            $faq = $this->faqRepository->getBySectionAndId($section_id, $id);

            if (!$faq) {
                return ResponseHelper::error('FAQ tidak ditemukan', 404);
            }

            $this->faqRepository->delete($id);

            return ResponseHelper::success(null, 'FAQ berhasil dihapus');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal menghapus FAQ: ' . $th->getMessage(), 400);
        }
    }

    public function showBySlug(string $slug): JsonResponse
    {
        try {
            $faq = $this->faqRepository->getBySlug($slug);

            return ResponseHelper::success(new FaqResource($faq), 'FAQ berhasil diambil');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil FAQ: ' . $th->getMessage(), 404);
        }
    }
}
