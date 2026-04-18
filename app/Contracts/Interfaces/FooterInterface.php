<?php

namespace App\Contracts\Interfaces;

use App\Models\Footer;

interface FooterInterface
{
    public function getAll();
    public function paginate(int $perPage = 10);
    public function getById(string $id): ?Footer;
    public function create(array $data): Footer;
    public function update(string $section_id, string $id, array $data): ?Footer;
    public function delete(string $id): bool;
    public function getBySlug(string $section_id, string $slug): ?Footer;
    public function getBySectionAndId(string $section_id, string $id): ?Footer;
}
