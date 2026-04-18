<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\NoteInterface;
use App\Models\Note;

class NoteRepository extends BaseRepository implements NoteInterface
{
    public function __construct(Note $model)
    {
        $this->model = $model;
    }

    /**
     * Get all lessons
     */

    public function getNoteByUser(mixed $profileId): mixed
    {
        return $this->model->where('profile_id', $profileId)->get();
    }

    /**
     * Get lesson by id
     */
    public function show($id): mixed
    {
        return $this->model->find($id);
    }

    /**
     * Insert lesson
     */
    public function store($data): mixed
    {
        return $this->model->create($data);
    }

    /**
     * Update lesson
     */
    public function update($id, $data): mixed
    {
        return $this->model->find($id)->update($data);
    }

    /**
     * Delete lesson
     */
    public function delete($id): mixed
    {
        try {
            $this->model->find($id)->delete();
            return true;
        } catch (\Throwable $th) {
            return false;
        }
    }
}
