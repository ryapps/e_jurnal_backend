<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\AttendanceInterface;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceRepository extends BaseRepository implements AttendanceInterface
{
    public function __construct(Attendance $model)
    {
        $this->model = $model;
    }

    /**
     * Delete attendance by student
     * @param mixed $studentId
     * @param mixed $classroomId
     *
     * @return mixed
     */
    public function deleteAttendanceByStudent(mixed $studentId, mixed $classroomId): mixed
    {
        return $this->model->where('profile_id', $studentId)
            ->whereRelation('journal', 'classroom_id', $classroomId)
            ->delete();
    }

    public function searchAttendanceStudent(string $studentProfileId, Request $request, $pagination = 7)
    {
        return $this->model->query()
            ->where('profile_id', $studentProfileId)

            //filter status
            ->when($request->status, function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->paginate($pagination);
    }
}
