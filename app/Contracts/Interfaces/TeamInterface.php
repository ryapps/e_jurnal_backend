<?php

namespace App\Contracts\Interfaces;

use App\Models\Team;

interface TeamInterface
{
    public function getAll();
    public function paginate(int $perPage = 10);
    public function getById(string $id): ?Team;
    public function create(array $data): Team;
    public function update(string $section_id, string $id, array $data): ?Team;
    public function delete(string $id): bool;
    public function getBySectionAndId(string $section_id, string $id): ?Team;
}
