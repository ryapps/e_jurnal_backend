<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\TeamInterface;
use App\Models\Team;

class TeamRepository implements TeamInterface
{
    protected $model;

    public function __construct(Team $team)
    {
        $this->model = $team;
    }

    public function getAll()
    {
        return $this->model->with('section', 'teamPhotos')->get();
    }

    public function paginate(int $perPage = 10)
    {
        return $this->model->with('section', 'teamPhotos')->paginate($perPage);
    }

    public function getById(string $id): ?Team
    {
        return $this->model->with('section', 'teamPhotos')->find($id);
    }

    public function create(array $data): Team
    {
        return $this->model->create($data);
    }

    public function update(string $section_id, string $id, array $data): ?Team
    {
        $team = $this->model
            ->where('section_id', $section_id)
            ->where('id', $id)
            ->first();

        if (!$team) {
            return null;
        }

        $team->fill($data);
        $team->save();

        return $team->refresh();
    }

    public function delete(string $id): bool
    {
        $team = $this->model->find($id);
        if (!$team) return false;

        return $team->delete();
    }

    public function getBySectionAndId(string $section_id, string $id): ?Team
    {
        return $this->model
            ->where('section_id', $section_id)
            ->where('id', $id)
            ->first();
    }
}
