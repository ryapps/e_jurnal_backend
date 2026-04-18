<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\AboutInterface;
use App\Models\About;

class AboutRepository implements AboutInterface
{
    protected $model;

    public function __construct(About $about)
    {
        $this->model = $about;
    }

    public function getAll()
    {
        return $this->model->with('section')->get();
    }

    public function paginate(int $perPage = 10)
    {
        return $this->model->with('section')->paginate($perPage);
    }

    public function getById(string $id): ?About
    {
        return $this->model->with('section')->find($id);
    }

    public function create(array $data): About
    {
        return $this->model->create($data);
    }

    public function update(string $section_id, string $id, array $data): ?About
    {
        $about = $this->model->where('section_id', $section_id)->where('id', $id)->first();
        if (!$about) {
            return null;
        }

        $about->fill($data);
        $about->save();

        return $about->refresh();
    }

    public function delete(string $id): bool
    {
        $about = $this->model->find($id);
        if (!$about) return false;

        return $about->delete();
    }

    public function getBySectionAndId(string $section_id, string $id): ?About
    {
        return $this->model->where('section_id', $section_id)->where('id', $id)->first();
    }
}
