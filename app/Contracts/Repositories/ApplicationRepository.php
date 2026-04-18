<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\ApplicationInterface;
use App\Models\Application;
use Illuminate\Pagination\LengthAwarePaginator;

class ApplicationRepository implements ApplicationInterface
{
    protected $model;

    public function __construct(Application $application)
    {
        $this->model = $application;
    }

    public function getAll()
    {
        return $this->model->with('section')->get();
    }

    public function getAllWithRelations($filters = [])
    {
        return $this->model
            ->with([
                'section',
                'section.banners',
                'section.faqs',
                'section.testimonials',
                'features',
            ])->when(! empty($filters['search']), function ($query) use ($filters) {
            $search = $filters['search'];

            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%");
            });
        })->get();
    }

    public function paginate(int $perPage = 10, ?string $search = null): LengthAwarePaginator
    {
        $query = $this->model->with('section');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return $query->paginate($perPage);
    }

    public function getById(string $id): ?Application
    {
        return $this->model->with('section')->find($id);
    }

    public function getBySlug(string $section_id, string $slug): ?Application
    {
        return $this->model
            ->where('section_id', $section_id)
            ->where('slug', $slug)
            ->with(['features', 'section.banners'])
            ->first();
    }

    public function getBySectionAndId(string $section_id, string $id): ?Application
    {
        return $this->model
            ->where('section_id', $section_id)
            ->where('id', $id)
            ->with(['features', 'section.banners'])
            ->first();
    }

    public function create(array $data): Application
    {
        return $this->model->create($data);
    }

    public function update(string $section_id, string $id, array $data): ?Application
    {
        $application = $this->model
            ->where('section_id', $section_id)
            ->where('id', $id)
            ->first();

        if (!$application) {
            return null;
        }

        $application->fill($data);
        $application->save();

        return $application->refresh();
    }

    public function delete(string $id): bool
    {
        $application = $this->model->find($id);
        if (!$application) return false;

        return (bool) $application->delete();
    }

    public function search(?string $search, int $perPage = 10): LengthAwarePaginator
    {
        $query = $this->model
            ->with('section')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            });

        return $query->latest()->paginate($perPage);
    }

    public function paginateBySection(string $section_id, int $perPage = 10, ?string $search = null): LengthAwarePaginator
    {
        $query = $this->model
            ->with(['section.banners', 'features'])
            ->where('section_id', $section_id);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return $query->paginate($perPage);
    }
}
