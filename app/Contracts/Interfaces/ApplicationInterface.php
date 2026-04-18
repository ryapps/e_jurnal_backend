<?php

namespace App\Contracts\Interfaces;

use App\Models\Application;
use Illuminate\Pagination\LengthAwarePaginator;

interface ApplicationInterface
{
    public function getAll();
    public function paginate(int $perPage = 10, ?string $search = null): LengthAwarePaginator;
    public function getById(string $id): ?Application;
    public function getBySlug(string $section_id, string $slug): ?Application;
    public function getBySectionAndId(string $section_id, string $id): ?Application;
    public function create(array $data): Application;
    public function update(string $section_id, string $id, array $data): ?Application;
    public function delete(string $id): bool;
    public function search(?string $keyword, int $perPage = 10): LengthAwarePaginator;
    public function paginateBySection(string $section_id, int $perPage = 10, ?string $search = null): LengthAwarePaginator;
}
