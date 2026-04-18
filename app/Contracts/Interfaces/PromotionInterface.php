<?php

namespace App\Contracts\Interfaces;

use App\Models\Promotion;

interface PromotionInterface
{
    public function getAll();
    public function paginate(int $perPage = 10);
    public function getById(string $id): ?Promotion;
    public function create(array $data): Promotion;
    public function update(string $id, array $data): ?Promotion;
    public function delete(string $id): bool;
    public function getBySlug(string $slug): ?Promotion;
    public function getBySection(string $sectionId);
}
