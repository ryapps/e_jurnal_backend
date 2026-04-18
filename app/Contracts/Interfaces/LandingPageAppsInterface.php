<?php

namespace App\Contracts\Interfaces;

use App\Models\LandingPageApp;

interface LandingPageAppsInterface
{
    public function getAll();
    public function paginate(int $perPage = 10);
    public function getById(string $id): ?LandingPageApp;
    public function create(array $data);
    public function update(array $data, string $id): ?LandingPageApp;
    public function delete(string $id): bool;
}
