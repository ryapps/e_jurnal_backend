<?php

namespace App\Services;

use App\Contracts\Interfaces\ContactInterface;
use Illuminate\Support\Facades\Http;
use App\Mail\ContactReplyMail;
use Illuminate\Support\Facades\Mail;
use App\Models\Contact;

class ContactService
{
    public function __construct(
        protected ContactInterface $contactRepository
    ) {}

    public function store(array $data)
    {
        return $this->contactRepository->create($data);
    }

    // Verify Google reCAPTCHA token
    private function verifyRecaptcha(string $token): void
    {
        $response = Http::asForm()->post(
            'https://www.google.com/recaptcha/api/siteverify',
            [
                'secret' => env('SECRET_KEY'),
                'response' => $token,
            ]
        );

        $result = $response->json();

        if (!($result['success'] ?? false)) {
            abort(422, 'Verifikasi reCAPTCHA gagal');
        }
    }

    // Reply to a contact
    public function reply(string $id, string $subject, string $messageBody)
    {
        $contact = $this->contactRepository->getById($id);

        if (!$contact) {
            abort(404, 'Kontak tidak ditemukan');
        }

        $this->contactRepository->reply($id, [
            'reply_message' => $messageBody,
            'replied_at' => now(),
            'replied_by' => auth()->id()
        ]);

        Mail::to($contact->email)->send(
            new ContactReplyMail(
                $contact->name ?? 'Pengguna',
                $messageBody,
                $subject
            )
        );

        return true;
    }

    // Get contact by ID and mark as read
    public function getAndMarkAsRead(string $id): ?Contact
    {
        $contact = $this->contactRepository->getById($id);

        if (!$contact) {
            throw new \Exception("Kontak tidak ditemukan");
        }

        if ($contact->status == 0) {
            $contact->update(['status' => 1]);
        }

        return $contact->refresh();
    }
}
