<?php

namespace App\Contracts\Interfaces;

use App\Models\Benefit;

interface BenefitInterface
{
    public function getAll();
    public function paginate(int $perPage = 10);
    public function getById(string $id): ?Benefit;
    public function create(array $data): Benefit;
    public function update(string $id, array $data): ?Benefit;
    public function delete(string $id): bool;
    public function getBySlug(string $slug): ?Benefit;
    public function getBySection(string $sectionId);
}
