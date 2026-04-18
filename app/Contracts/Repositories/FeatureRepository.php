<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\FeatureInterface;
use App\Models\Feature;

class FeatureRepository implements FeatureInterface
{
    protected $model;

    public function __construct(Feature $feature)
    {
        $this->model = $feature;
    }

    public function getAll()
    {
        return $this->model->with('application')->latest()->get();
    }

    public function paginate(int $perPage = 10)
    {
        return $this->model->with('application')->latest()->paginate($perPage);
    }

    public function getById(string $id): ?Feature
    {
        return $this->model->with('application')->find($id);
    }

    public function getBySlug(string $slug): ?Feature
    {
        return $this->model->with('application')->where('slug', $slug)->first();
    }

    public function create(array $data): Feature
    {
        return $this->model->create($data);
    }

    public function update(string $id, array $data): ?Feature
    {
        $feature = $this->model->find($id);

        if (!$feature) {
            return null;
        }

        $feature->fill($data);
        $feature->save();

        return $feature->refresh();
    }

    public function delete(string $id): bool
    {
        $feature = $this->model->find($id);
        if (!$feature) return false;

        return (bool) $feature->delete();
    }

    public function getByApplicationId(string $application_id)
    {
        return $this->model
            ->with('application')
            ->where('application_id', $application_id)
            ->latest()
            ->get();
    }

    public function getByApplicationSlug(string $slug)
    {
        return $this->model
            ->with('application')
            ->whereHas('application', function ($q) use ($slug) {
                $q->where('slug', $slug);
            })
            ->latest()
            ->get();
    }
}
