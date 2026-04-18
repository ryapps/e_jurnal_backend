<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactSettingRequest;
use App\Contracts\Interfaces\ContactSettingInterface;
use App\Helpers\ResponseHelper;
use App\Http\Resources\ContactSetting\ContactSettingResource;
use App\Http\Resources\ContactSetting\ContactSettingPaginateResource;
use App\Helpers\PaginateHelper;
use Illuminate\Http\JsonResponse;

class ContactSettingController extends Controller
{
    protected ContactSettingInterface $contactSettingRepository;

    public function __construct(ContactSettingInterface $contactSettingRepository)
    {
        $this->contactSettingRepository = $contactSettingRepository;
    }

    public function index(): JsonResponse
    {
        try {
            $perPage = request()->get('per_page', 10);
            $contacts = $this->contactSettingRepository->paginate($perPage);

            return ResponseHelper::success(
                ContactSettingPaginateResource::make($contacts, PaginateHelper::getPaginate($contacts)),
                'Daftar contact setting berhasil diambil',
                pagination: true
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil data contact setting: ' . $th->getMessage(), 400);
        }
    }

    public function show(string $id): JsonResponse
    {
        try {
            $contact = $this->contactSettingRepository->getById($id);

            if (!$contact) {
                return ResponseHelper::error('Contact setting tidak ditemukan', 404);
            }

            return ResponseHelper::success(new ContactSettingResource($contact), 'Detail contact setting berhasil diambil');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil detail contact setting: ' . $th->getMessage(), 400);
        }
    }

    public function store(ContactSettingRequest $request): JsonResponse
    {
        try {
            $contact = $this->contactSettingRepository->create($request->validated());

            return ResponseHelper::success(new ContactSettingResource($contact), 'Contact setting berhasil dibuat', 201);
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal membuat contact setting: ' . $th->getMessage(), 400);
        }
    }

    public function update(ContactSettingRequest $request, string $id): JsonResponse
    {
        try {
            $contact = $this->contactSettingRepository->getById($id);

            if (!$contact) {
                return ResponseHelper::error('Contact setting tidak ditemukan', 404);
            }

            $updated = $this->contactSettingRepository->update($id, $request->validated());

            return ResponseHelper::success(new ContactSettingResource($updated), 'Contact setting berhasil diperbarui');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memperbarui contact setting: ' . $th->getMessage(), 400);
        }
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $contact = $this->contactSettingRepository->getById($id);

            if (!$contact) {
                return ResponseHelper::error('Contact setting tidak ditemukan', 404);
            }

            $this->contactSettingRepository->delete($id);

            return ResponseHelper::success(null, 'Contact setting berhasil dihapus');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal menghapus contact setting: ' . $th->getMessage(), 400);
        }
    }
}
