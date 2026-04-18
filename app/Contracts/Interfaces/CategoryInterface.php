<?php

namespace App\Contracts\Interfaces;

use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Category;

interface CategoryInterface
{
    public function getAll();
    public function paginate(int $perPage = 10, ?string $search = null): LengthAwarePaginator;
    public function getById(string $id): ?Category;
    public function create(array $data): Category;
    public function update(string $id, array $data): ?Category;
    public function delete(string $id): bool;
}
