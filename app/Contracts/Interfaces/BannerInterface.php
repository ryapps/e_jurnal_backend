<?php

namespace App\Contracts\Interfaces;

use App\Models\Banner;

interface BannerInterface
{
    public function getAll();
    public function paginate(int $perPage = 10);
    public function getById(string $id): ?Banner;
    public function create(array $data ): Banner;
    public function update(string $section_id, string $id, array $data): ?Banner;
    public function delete(string $id): bool;
    public function getBySlug(string $section_id, string $slug): ?Banner;
}
