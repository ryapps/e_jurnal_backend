<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\SectionInterface;
use App\Models\Section;

class SectionRepository implements SectionInterface
{
    public function __construct(Section $section){
        $this->model= $section;
    }

    public function getAll()
    {
        return Section::all();
    }

    public function paginate(int $perPage = 10)
    {
        return Section::paginate($perPage);
    }

    public function getById(string $id): ?Section
    {
        return $this->model->with(['banners', 'applications', 'footers', 'abouts'])->find($id);
    }

    public function create(array $data): Section
    {
        return Section::create($data);
    }

    public function update(string $id, array $data): ?Section
    {
        $section = Section::find($id);
        if (!$section) return null;

        $section->update($data);
        return $section;
    }

    public function delete(string $id): bool
    {
        $section = Section::find($id);
        if (!$section) return false;

        return $section->delete();
    }

    public function getBySlug(string $slug): ?Section
    {
        return $this->model->with(['banners', 'applications', 'footers', 'abouts'])->where('slug', $slug)->first();
    }
}
