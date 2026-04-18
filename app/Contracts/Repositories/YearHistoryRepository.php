<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\YearHistoryInterface;
use App\Models\YearHistory;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;

class YearHistoryRepository implements YearHistoryInterface
{
    protected $model;

    public function __construct(YearHistory $yearHistory)
    {
        $this->model = $yearHistory;
    }

    public function getAll(): EloquentCollection
    {
        return $this->model->with('section')->get();
    }

    public function paginate(int $perPage = 10)
    {
        return $this->model->with('section')->paginate($perPage);
    }

    public function getById(string $id): ?YearHistory
    {
        return $this->model->with('section')->find($id);
    }

    public function create(array $data): EloquentCollection
    {
        $createdRecords = new EloquentCollection();

        foreach ($data as $item) {
            $createdRecords->push(
                $this->model->create([
                    'section_id' => $item['section_id'] ?? null,
                    'year'       => $item['year'],
                    'description'=> $item['description'] ?? null,
                ])
            );
        }

        return $createdRecords;
    }

    public function update(string $section_id, string $id, array $data): ?YearHistory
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

    public function getBySectionAndId(string $section_id, string $id): ?YearHistory
    {
        return $this->model
            ->where('section_id', $section_id)
            ->where('id', $id)
            ->first();
    }
}
