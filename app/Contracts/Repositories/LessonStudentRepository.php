<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\LessonStudentInterface;
use App\Helpers\QueryFilterHelper;
use App\Models\LessonStudent;

class LessonStudentRepository extends BaseRepository implements LessonStudentInterface
{
    public function __construct(LessonStudent $model)
    {
        $this->model = $model;
    }

    /**
     * Get all lessons
     */

    public function getLessonStudentByUser(mixed $profileId): mixed
    {
        return $this->model->where('profile_id', $profileId)->with('assignments')->get();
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

    // siswa yang mengikuti mapel
    public function getStudentsByLesson($lessonId, $filters = [])
    {
        $query = $this->model->with('student.user')
            ->where('lesson_id', $lessonId);

        $searchColumns = [
            'student.name',
        ];

        QueryFilterHelper::applyFilters($query, $filters, $searchColumns);
        QueryFilterHelper::applySorting($query, $filters);

        return $query->get();
    }

    // detail siswa yang mengikuti mapel
    public function LessonStudentDetail($lessonStudentId)
    {
        return $this->model->with('student.user')->find($lessonStudentId);
    }
}
