<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\PremiumPackageInterface;
use App\Models\PremiumPackage;
use Illuminate\Pagination\LengthAwarePaginator;

class PremiumPackageRepository implements PremiumPackageInterface
{
    protected $model;

    public function __construct(PremiumPackage $premiumPackage)
    {
        $this->model = $premiumPackage;
    }

    // Get all
    public function getAll()
    {
        return $this->model->latest()->get();
    }

    //Pagination + search
    public function paginate(int $perPage = 10, ?string $search = null): LengthAwarePaginator
    {
        $query = $this->model->query(); // <- penting, pakai query() untuk membuat query builder

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('benefits', 'like', "%{$search}%");
            });
        }

        return $query->latest()->paginate($perPage);
    }

    //Get by ID
    public function find(string $id): ?PremiumPackage
    {
        return $this->model->find($id);
    }

    // Create package
    public function create(array $data): PremiumPackage
    {
        return $this->model->create($data);
    }


    // Update package
    public function update(string $id, array $data): ?PremiumPackage
    {
        $package = $this->model->find($id);

        if (!$package) {
            return null;
        }

        $package->fill($data);
        $package->save();

        return $package->refresh();
    }

    // Delete
    public function delete(string $id): bool
    {
        $package = $this->model->find($id);

        if (!$package) return false;

        return (bool) $package->delete();
    }

    // Search
    public function search(?string $search, int $perPage = 10): LengthAwarePaginator
    {
        $query = $this->model->when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('benefits', 'like', "%{$search}%");
            });
        });

        return $query->latest()->paginate($perPage);
    }

    //Get By Student
    public function getByStudent(int $perPage = 10, ?string $search = null): LengthAwarePaginator
    {
        $query = $this->model->query()->where('package_type', 'student');

        return $query->latest()->paginate($perPage);
    }

    // Get By Teacher
    public function getByTeacher(int $perPage = 10, ?string $search = null): LengthAwarePaginator
    {
        $query = $this->model->query()->where('package_type', 'private');

        return $query->latest()->paginate($perPage);
    }
}
