<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\BannerInterface;
use App\Models\Banner;

class BannerRepository implements BannerInterface
{
    protected $model;

    public function __construct(Banner $banner)
    {
        $this->model = $banner;
    }

    public function getAll()
    {
        return $this->model->with('section')->get();
    }

    public function paginate(int $perPage = 10)
    {
        $sectionId = request()->route('section_id'); // Ambil section_id dari URL

        return $this->model
            ->when($sectionId, fn($q) => $q->where('section_id', $sectionId))
            ->with('section')
            ->paginate($perPage);
    }

    public function getById(string $id): ?Banner
    {
        return $this->model->with('section')->find($id);
    }

    public function create(array $data): Banner
    {
        return $this->model->create($data);
    }

    public function update(string $section_id, string $id, array $data): ?Banner
    {
        $banner = $this->model->where('section_id', $section_id)->where('id', $id)->first();
        if (!$banner) {
            return null;
        }
        $banner->fill($data);
        $banner->save();

        return $banner->refresh();
    }

    public function delete(string $id): bool
    {
        $banner = $this->model->find($id);
        if (!$banner) return false;

        return $banner->delete();
    }

    public function getBySlug(string $section_id, string $slug): ?Banner
    {
        return $this->model->where('section_id', $section_id)->where('slug', $slug)->first();
    }

    public function getBySectionAndId(string $section_id, string $id): ?Banner
    {
        return $this->model->where('section_id', $section_id)->where('id', $id)->first();
    }
}
