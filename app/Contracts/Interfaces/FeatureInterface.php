<?php

namespace App\Contracts\Interfaces;

use App\Models\Feature;

interface FeatureInterface
{
    public function getAll();
    public function paginate(int $perPage = 10);
    public function getById(string $id): ?Feature;
    public function getBySlug(string $slug): ?Feature;
    public function create(array $data): Feature;
    public function update(string $id, array $data): ?Feature;
    public function delete(string $id): bool;
    public function getByApplicationId(string $application_id);
    public function getByApplicationSlug(string $slug);
}
