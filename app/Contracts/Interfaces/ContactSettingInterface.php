<?php

namespace App\Contracts\Interfaces;

use App\Models\ContactSetting;

interface ContactSettingInterface
{
    public function getAll();
    public function paginate(int $perPage = 10);
    public function getById(string $id): ?ContactSetting;
    public function create(array $data): ContactSetting;
    public function update(string $id, array $data): ?ContactSetting;
    public function delete(string $id): bool;
}
