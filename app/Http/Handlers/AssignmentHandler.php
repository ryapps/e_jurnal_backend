<?php
namespace App\Http\Handlers;

use App\Contracts\Interfaces\AssignmentInterface;
use App\Contracts\Repositories\LessonRepository;
use App\Contracts\Repositories\MarkRepository;
use App\Contracts\Repositories\StudentAssignmentRepository;
use Illuminate\Auth\Access\AuthorizationException;

class AssignmentHandler
{

    protected $assignment;
    protected $markAssignment;
    protected $lesson;
    protected $studentAssignment;

    public function __construct(AssignmentInterface $assignment, MarkRepository $markAssignment, LessonRepository $lesson, StudentAssignmentRepository $studentAssignment)
    {
        $this->assignment     = $assignment;
        $this->markAssignment = $markAssignment;
        $this->lesson         = $lesson;
        $this->studentAssignment = $studentAssignment;
    }

    public function handleCreate(array $data)
    {
        $profile = auth()->user()->profile;

        // Non-premium tidak boleh buat tugas siswa
        if ($data['type'] === 'student' && ! $profile->is_premium) {
            throw new AuthorizationException(
                'Akun non-premium tidak bisa membuat tugas siswa'
            );
        }

        $assignment = $this->assignment->store($data);

        if ($assignment->type === 'student') {
            $lessonStudents = $assignment->lesson->lessonStudents;

            foreach ($lessonStudents as $lessonStudent) {
                $this->studentAssignment->store([
                    'assignment_id'=> $assignment->id,
                    'profile_id' => $lessonStudent->profile_id,
                    'status'        => 'NOT_COMPLETED',
                ]);
            }
        }

        return $assignment;
    }

   //Lihat data detail dari id untuk student assignment
    public function handleShow(string $id)
    {
        $data = $this->assignment->getById($id);

       if (!$data) {
        throw new NotFountHttpException('Data Assignment Tidak Ditemukan');
       }

       return $data;
    }

}
