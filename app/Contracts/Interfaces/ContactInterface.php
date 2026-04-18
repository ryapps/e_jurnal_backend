<?php

namespace App\Contracts\Interfaces;

use App\Models\Contact;
use Illuminate\Pagination\LengthAwarePaginator;

interface ContactInterface
{
    public function getAll();
    public function paginate(int $perPage = 10, ?string $search = null): LengthAwarePaginator;
    public function getById(string $id): ?Contact;
    public function getByEmail(string $email);
    public function getByName(string $name);
    public function create(array $data): Contact;
    public function update(string $id, array $data): ?Contact;
    public function delete(string $id): bool;
    public function search(?string $search = null, ?bool $status = null, int $perPage = 10, string $sortBy = 'created_at', string $direction = 'desc'): LengthAwarePaginator;
    public function reply(string $id, array $data): ?Contact;
}
