<?php

namespace App\Contracts\Interfaces;

use App\Models\Faq;

interface FaqInterface
{
    public function getAll();
    public function paginate(int $perPage = 10);
    public function getById(string $id): ?Faq;
    public function create(array $data): Faq;
   public function update(string $section_id, string $id, array $data): ?Faq;
    public function delete(string $id): bool;
    public function getBySlug(string $slug): ?Faq;
     public function getBySectionAndId(string $section_id, string $id);
}
