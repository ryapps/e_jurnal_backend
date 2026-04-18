<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Http\Requests\ContactReplyRequest;
use App\Contracts\Interfaces\ContactInterface;
use App\Helpers\ResponseHelper;
use App\Http\Resources\Contact\ContactResource;
use App\Http\Resources\Contact\ContactPaginateResource;
use App\Helpers\PaginateHelper;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactReplyMail;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\JsonResponse;
use App\Services\ContactService;

class ContactController extends Controller
{
    protected ContactInterface $contactRepository;
    protected ContactService $contactService;

    public function __construct(
        ContactInterface $contactRepository,
        ContactService $contactService
    ) {
        $this->contactRepository = $contactRepository;
        $this->contactService = $contactService;
    }

    // List contacts with pagination, search, filter, and sorting
    public function index(): JsonResponse
    {
        try {
            $perPage   = request()->get('per_page', 15);
            $search    = request()->get('search');
            $status    = request()->has('status') ? filter_var(request()->get('status'), FILTER_VALIDATE_BOOLEAN): null;
            $sortBy    = request()->get('sort_by', 'created_at');
            $direction = request()->get('direction', 'desc'); // desc = terbaru, asc = terlama

            $contacts = $this->contactRepository->search(
                search: $search,
                status: $status,
                perPage: $perPage,
                sortBy: $sortBy,
                direction: $direction
            );

            return ResponseHelper::success(
                ContactPaginateResource::make(
                    $contacts,
                    PaginateHelper::getPaginate($contacts)
                ),
                'Daftar kontak berhasil diambil',
                pagination: true
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(
                'Gagal mengambil data kontak: ' . $th->getMessage(),
                400
            );
        }
    }

    // Get contact details and mark as read
    public function show(string $id): JsonResponse
    {
        try {
            $contact = $this->contactService->getAndMarkAsRead($id);

            if (!$contact) {
                return ResponseHelper::error('Kontak tidak ditemukan', 404);
            }

            return ResponseHelper::success(
                new ContactResource($contact),
                'Detail kontak berhasil diambil dan status diperbarui'
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil detail kontak: ' . $th->getMessage(), 400);
        }
    }

    // Create a new contact
    public function store(ContactRequest $request): JsonResponse
    {
        try {
            $contact = $this->contactService->store($request->validated());

            return ResponseHelper::success(
                new ContactResource($contact),
                'Kontak berhasil dibuat',
                201
            );

        } catch (\Throwable $th) {
            return ResponseHelper::error(
                'Gagal membuat kontak: ' . $th->getMessage(),
                400
            );
        }
    }

    // Update an existing contact
    public function update(ContactRequest $request, string $id): JsonResponse
    {
        try {
            $contact = $this->contactRepository->update($id, $request->validated());

            if (!$contact) {
                return ResponseHelper::error('Kontak tidak ditemukan', 404);
            }

            return ResponseHelper::success(new ContactResource($contact), 'Kontak berhasil diperbarui');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memperbarui kontak: ' . $th->getMessage(), 400);
        }
    }

    // Delete a contact
    public function destroy(string $id): JsonResponse
    {
        try {
            $deleted = $this->contactRepository->delete($id);

            if (!$deleted) {
                return ResponseHelper::error('Kontak tidak ditemukan', 404);
            }

            return ResponseHelper::success(null, 'Kontak berhasil dihapus');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal menghapus kontak: ' . $th->getMessage(), 400);
        }
    }

    // Reply to a contact
    public function reply(ContactReplyRequest $request, string $id): JsonResponse
    {
        try {
            $this->contactService->reply(id: $id, subject: $request->get('subject', 'Balasan Kontak'),
                messageBody: $request->get('message')
            );

            return ResponseHelper::success(null, 'Balasan email berhasil dikirim');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengirim balasan: ' . $th->getMessage(), 400);
        }
    }
}
