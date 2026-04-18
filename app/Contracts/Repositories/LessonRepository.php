<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\LessonInterface;
use App\Models\Lesson;

class LessonRepository extends BaseRepository implements LessonInterface
{
    public function __construct(Lesson $model)
    {
        $this->model = $model;
    }

    /**
     * Get all lessons
     */
    public function get(mixed $classroom_id): mixed
    {
        return $this->model
            ->where('classroom_id', $classroom_id)
            ->with('classroom')
            ->withCount([
                'lessonStudents as students_count',
                'assignments as assignments_count',
            ])->get();
    }

    /**
     * Get lesson by classroom
     */
    public function getLessonByUser(mixed $profileId): mixed
    {
        return $this->model
            ->whereRelation('classroom', 'profile_id', $profileId)
            ->get();
    }

    /**
     * Get lesson by classroom
     */
    public function getLessonByStudentProfileId(mixed $profileId): mixed
    {
        return $this->model
            ->whereRelation('lessonStudents', 'profile_id', $profileId)
            ->get();
    }

    /**
     * Get lesson by id
     */
    public function show($id): mixed
    {
        return $this->model->with('LessonStudents', 'classroom')->find($id);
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
    public function update($id, $data): ?Lesson
    {
        $lesson = $this->model->findOrFail($id);
        $lesson->update($data);

        return $lesson;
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


    public function getLessonByCode(mixed $code): mixed
    {
        return $this->model->query()
            ->withCount('students')
            ->where('code', $code)
            ->first();
    }

    // Get Tugas Untuk Siswa
    public function getStudentAssignments(string $lessonId)
    {
        $lesson = $this->model->with([
            'assignments' => fn($q) =>
            $q->where('type', 'STUDENT'),
        ])->findOrFail($lessonId);

        return $lesson->assignments;
    }

    // Get Tugas Untuk Catatan Guru
    public function getPrivateAssignments(string $lessonId)
    {
        $lesson = $this->model->with([
            'assignments' => fn($q) =>
            $q->where('type', 'PRIVATE'),
        ])->findOrFail($lessonId);

        return $lesson->assignments;
    }

    // get assignment by id lesson
    public function getAssignmentByIdLesson($id)
    {
        return $this->model->with('lessonStudents', 'classroom', 'assignments')->find($id);
    }

}
