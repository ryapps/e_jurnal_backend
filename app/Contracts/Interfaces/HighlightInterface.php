<?php

namespace App\Contracts\Interfaces;

use App\Models\Highlight;

interface HighlightInterface
{
    public function getAll();
    public function paginate(int $perPage = 10);
    public function getById(string $id): ?Highlight;
    public function create(array $data): Highlight;
    public function update(string $id, array $data): ?Highlight;
    public function delete(string $id): bool;
    public function getBySlug(string $slug): ?Highlight;
    public function getBySection(string $sectionId);
    public function getHeader(string $sectionId): ?Highlight;
    public function getPoints(string $sectionId);
    public function toggleActive(string $id): ?Highlight;
}
