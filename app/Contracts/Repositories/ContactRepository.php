<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\ContactInterface;
use App\Models\Contact;
use Illuminate\Pagination\LengthAwarePaginator;

class ContactRepository implements ContactInterface
{
    protected Contact $model;

    public function __construct(Contact $contact)
    {
        $this->model = $contact;
    }

    // Get all contacts
    public function getAll()
    {
        return $this->model->all();
    }

    // Paginate contacts with optional search
    public function paginate(int $perPage = 10, ?string $search = null): LengthAwarePaginator
    {
        $query = $this->model->query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }

        return $query->latest()->paginate($perPage);
    }

    // Get contact by ID
    public function getById(string $id): ?Contact
    {
        return $this->model->find($id);
    }

    // Get contacts by email
    public function getByEmail(string $email)
    {
        return $this->model->byEmail($email)->get();
    }

    // Get contacts by name
    public function getByName(string $name)
    {
        return $this->model->byName($name)->get();
    }

    // Create a new contact
    public function create(array $data): Contact
    {
        return $this->model->create($data);
    }

    // Update an existing contact
    public function update(string $id, array $data): ?Contact
    {
        $contact = $this->model->find($id);

        if (!$contact) {
            return null;
        }

        $contact->fill($data);
        $contact->save();

        return $contact->refresh();
    }

    // Delete a contact
    public function delete(string $id): bool
    {
        $contact = $this->model->find($id);
        return $contact ? (bool) $contact->delete() : false;
    }

    // Search contacts with filters, sorting, and pagination
    public function search(?string $search = null,?bool $status = null,int $perPage = 10,string $sortBy = 'created_at',string $direction = 'desc'): LengthAwarePaginator
    {
        $direction = strtolower($direction) === 'desc' ? 'desc' : 'asc';

        return $this->model->query()
            ->when($search, function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
                });
            })
            ->when(!is_null($status), fn($q) => $q->where('status', $status))
            ->orderBy($sortBy, $direction)
            ->paginate($perPage);
    }

    // Reply to a contact
    public function reply(string $id, array $data): ?Contact
    {
        $contact = $this->model->find($id);

        if (!$contact) {
            return null;
        }

        $contact->update($data);

        return $contact->refresh();
    }
}
