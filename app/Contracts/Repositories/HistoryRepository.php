<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\HistoryInterface;
use App\Models\History;

class HistoryRepository implements HistoryInterface
{
    protected $model;

    public function __construct(History $history)
    {
        $this->model = $history;
    }

    public function getAll()
    {
        return $this->model->with('section')->get();
    }

    public function paginate(int $perPage = 10)
    {
        return $this->model->with('section')->paginate($perPage);
    }

    public function getById(string $id): ?History
    {
        return $this->model->with('section')->find($id);
    }

    public function create(array $data): History
    {
        return $this->model->create($data);
    }

    public function update(string $section_id, string $id, array $data): ?History
    {
        $history = $this->model
            ->where('section_id', $section_id)
            ->where('id', $id)
            ->first();

        if (!$history) {
            return null;
        }

        $history->fill($data);
        $history->save();

        return $history->refresh();
    }

    public function delete(string $id): bool
    {
        $history = $this->model->find($id);

        if (!$history) {
            return false;
        }

        return $history->delete();
    }

    public function getBySectionAndId(string $section_id, string $id): ?History
    {
        return $this->model
            ->where('section_id', $section_id)
            ->where('id', $id)
            ->first();
    }
}
