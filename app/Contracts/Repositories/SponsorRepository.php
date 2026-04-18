<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\SponsorInterface;
use App\Models\Sponsor;

class SponsorRepository implements SponsorInterface
{
    protected $model;

    public function __construct(Sponsor $sponsor)
    {
        $this->model = $sponsor;
    }

    public function getAll()
    {
        return $this->model->with('section','sponsorImage')->get();
    }

    public function paginate(int $perPage = 10)
    {
        return $this->model->with('section','sponsorImage')->paginate($perPage);
    }

    public function getById(string $id): ?Sponsor
    {
        return $this->model->with('section','sponsorImage')->find($id);
    }

    public function create(array $data): Sponsor
    {
        return $this->model->create($data);
    }

    public function update(string $section_id, string $id, array $data): ?Sponsor
    {
        $sponsor = $this->model
            ->where('section_id', $section_id)
            ->where('id', $id)
            ->first();

        if (!$sponsor) {
            return null;
        }

        $sponsor->fill($data);
        $sponsor->save();

        return $sponsor->refresh();
    }

    public function delete(string $id): bool
    {
        $sponsor = $this->model->find($id);
        if (!$sponsor) return false;

        return $sponsor->delete();
    }

    public function getBySectionAndId(string $section_id, string $id): ?Sponsor
    {
        return $this->model
            ->where('section_id', $section_id)
            ->where('id', $id)
            ->first();
    }
}
