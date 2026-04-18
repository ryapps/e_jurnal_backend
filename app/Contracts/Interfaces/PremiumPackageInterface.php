<?php
namespace App\Contracts\Interfaces;

use App\Models\PremiumPackage;
use Illuminate\Pagination\LengthAwarePaginator;

interface PremiumPackageInterface
{
    public function getAll();
    public function paginate(int $perPage = 10, ?string $search = null): LengthAwarePaginator;
    public function find(string $id): ?PremiumPackage;
    public function create(array $data): PremiumPackage;
    public function update(string $id, array $data): ?PremiumPackage;
    public function delete(string $id): bool;
    public function search(?string $search, int $perPage = 10): LengthAwarePaginator;
    public function getByStudent(int $perPage = 10, ?string $search = null): LengthAwarePaginator;
    public function getByTeacher(int $perPage = 10, ?string $search = null): LengthAwarePaginator;
}
