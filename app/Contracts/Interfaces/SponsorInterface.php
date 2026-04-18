<?php

namespace App\Contracts\Interfaces;

use App\Models\Sponsor;

interface SponsorInterface
{
    public function getAll();
    public function paginate(int $perPage = 10);
    public function getById(string $id): ?Sponsor;
    public function create(array $data): Sponsor;
    public function update(string $section_id, string $id, array $data): ?Sponsor;
    public function delete(string $id): bool;
    public function getBySectionAndId(string $section_id, string $id): ?Sponsor;
}
