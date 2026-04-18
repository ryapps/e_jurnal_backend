<?php
namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\StudentAssignmentInterface;
use App\Models\StudentAssignment;

class StudentAssignmentRepository extends BaseRepository implements StudentAssignmentInterface
{
    public function __construct(StudentAssignment $model)
    {
        $this->model = $model;
    }

    /**
     * Get Assignment by id
     */
    public function show($id): mixed
    {
        return $this->model->find($id);
    }

    /**
     * Insert Assignment
     */
    public function store($data): mixed
    {
        return $this->model->create($data);
    }

    /**
     * Update Assignment
     */
    public function update($id, $data): mixed
    {
        return $this->model->find($id)->update($data);
    }

    /**
     * Delete Assignment
     */
    public function delete($id): mixed
    {
        return $this->model->find($id)->delete();
    }

    // Create Link
    public function createLink(array $data, string $studentAssignmentId)
    {
        $assignment = $this->model->findOrFail($studentAssignmentId);
        return $assignment->links()->create($data);
    }

    //Mengambil data assignment berdasarkan id dan ambil relasi links
    public function showWithLinks($id)
    {
        return $this->model->with('links')->findOrFail($id);
    }

    //Lihat Tugas Siswa Untuk Guru
    public function getAssignment($assignmentId)
    {
        return $this->model->with('links', 'studentProfile')
            ->where('assignment_id', $assignmentId)
            ->get();
    }

    //Lihat Tugas Siswa
    public function Assignment() {
        $id = auth()->user()->profile->id;

        return $this->model
            ->with('assignment.lesson')
            ->where('profile_id', $id)
            ->get();
    }

    public function getStudentsWithFcmToken(string $assignmentId)
    {
        $users = $this->model::with('studentProfile.user')
            ->where('assignment_id', $assignmentId)
            ->where('status', 'NOT_COMPLETED')
            ->whereHas('studentProfile.user', fn($q) =>
                $q->whereNotNull('fcm_token')
            )
            ->get()
            ->pluck('studentProfile.user');

        return $users;
    }
}
