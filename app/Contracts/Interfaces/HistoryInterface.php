<?php

namespace App\Contracts\Interfaces;

use App\Models\History;

interface HistoryInterface
{
    public function getAll();
    public function paginate(int $perPage = 10);
    public function getById(string $id): ?History;
    public function create(array $data): History;
    public function update(string $section_id, string $id, array $data): ?History;
    public function delete(string $id): bool;
    public function getBySectionAndId(string $section_id, string $id): ?History;
}
