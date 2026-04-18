<?php

namespace App\Contracts\Interfaces;

use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\News;

interface NewsInterface
{
    public function getAll();
    public function paginate(int $perPage = 10, ?string $search = null, ?string $categoryId = null): LengthAwarePaginator;
    public function getById(string $id): ?News;
    public function getBySlug(string $slug): ?News;
    public function incrementViews(string $id): void;
    public function incrementViewsBySlug(string $slug): void;
    public function create(array $data): News;
    public function update(string $id, array $data): ?News;
    public function delete(string $id): bool;
    public function search(?string $search, int $perPage = 10): LengthAwarePaginator;
}
