<?php

namespace App\Contracts\Interfaces;

use App\Models\YearHistory;
use Illuminate\Database\Eloquent\Collection;

interface YearHistoryInterface
{
    public function getAll(): Collection;
    public function paginate(int $perPage = 10);
    public function getById(string $id): ?YearHistory;
    public function create(array $data): Collection;
    public function update(string $section_id, string $id, array $data): ?YearHistory;
    public function delete(string $id): bool;
    public function getBySectionAndId(string $section_id, string $id): ?YearHistory;
}
