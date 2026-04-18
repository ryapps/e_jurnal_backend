<?php

namespace App\Contracts\Interfaces;

use App\Models\Section;

interface SectionInterface
{
    public function getAll();
    public function paginate(int $perPage = 10);
    public function getById(string $id): ?Section;
    public function create(array $data): Section;
    public function update(string $id, array $data): ?Section;
    public function delete(string $id): bool;
    public function getBySlug(string $slug): ?Section;
}
