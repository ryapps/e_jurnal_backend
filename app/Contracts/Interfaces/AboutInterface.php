<?php

namespace App\Contracts\Interfaces;

use App\Models\About;

interface AboutInterface
{
    public function getAll();
    public function paginate(int $perPage = 10);
    public function getById(string $id): ?About;
    public function create(array $data): About;
    public function update(string $section_id, string $id, array $data): ?About;
    public function delete(string $id): bool;
    public function getBySectionAndId(string $section_id, string $id): ?About;
}
