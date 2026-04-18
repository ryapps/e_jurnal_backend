<?php
namespace App\Contracts\Repositories\User;

use App\Contracts\Interfaces\User\ProfileInterface;
use App\Contracts\Repositories\BaseRepository;
use App\Helpers\QueryFilterHelper;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;

class ProfileRepository extends BaseRepository implements ProfileInterface
{
    public function __construct(Profile $user)
    {
        $this->model = $user;
    }

    public function getByid(string $id)
    {
        return $this->model->find($id);
    }
    /**
     * Get user info
     *
     * @param mixed $profileId
     * @return mixed
     */
    public function getUserInfo(mixed $profileId): mixed
    {
        return $this->model
            ->with('user', 'getSchoolRelated')
            ->withCount('classrooms', 'lessons', 'reminders', 'journals')
            ->where('id', $profileId)->first();
    }

    public function showById(string $id)
    {
        $query = $this->model->with([
            'user.roles',
            'classrooms' => function ($q) {
                $q->withCount([
                    'assignments as total_assignments',
                    'students as total_students',
                ]);
            },
        ])->where('id', $id);

        $searchColumns = ['classrooms.name'];
        QueryFilterHelper::applyFilters($query, $searchColumns);

        $student                 = $query->firstOrFail();
        $student->total_students = $student->classrooms->sum('total_students');

        return $student;
    }

    public function show(mixed $id): mixed
    {
        return $this->model->query()->findOrFail($id);
    }


    /**
     * Store a new user
     *
     * @param array $data
     * @return mixed
     */
    public function store(array $data): mixed
    {
        return $this->model->create($data);
    }

    /**
     * check available student by email
     *
     * @param mixed $data
     * @return mixed
     */
public function update(mixed $id, array $data): mixed
{
    $model = $this->model->find($id);

    $model->update($data);
    return $model;
}
    public function checkAvailableStudent(mixed $data): mixed
    {
        $student = $this->model
            ->whereRelation('user', 'email', $data)
            ->count();

        if ($student > 0) {
            return true;
        }

        return false;
    }

    /**
     * Display the specified resource.
     *
     * @param mixed $id
     * @return mixed
     */
    public function getProfileByEmail(mixed $email): mixed
    {
        return $this->model->whereRelation('user', 'email', $email)->first();
    }
    /**
     * Update user
     *
     * @param mixed $id
     * @param array $data
     * @return mixed
     */

    public function getWhereData(array $data): mixed
    {
        return $this->model->query()
            ->with('classrooms')
            ->when(count($data) > 0, function ($query) use ($data) {
                foreach ($data as $index => $value) {
                    $query->where($index, $value);
                }
            })
            ->get();
    }

    public function getDataStudent(Request $request): mixed
    {
        return $this->model->query()
            ->with(['oneStudent.classroom.profile', 'user', 'sick', 'permit', 'alpha'])
            ->whereHas('oneStudent')
            ->when($request->classroom_id, function ($query) use ($request) {
                $query->whereRelation('oneStudent', 'classroom_id', $request->classroom_id);
            })
            ->when($request->code, function ($query) use ($request) {
                $query->whereRelation('oneStudent.classroom.profile', 'related_code', $request->code);
            });
    }

    public function detailStudent(mixed $id): mixed
    {
        return $this->model->query()
            ->with(['attendances', 'student' => function ($query) {
                $query->with(['classroom' => function ($query2) {
                    $query2->withCount('assignments');
                }]);
            }])
            ->withCount('permit', 'sick', 'alpha')
            ->find($id);
    }

    public function getDataHasExpiredPremium(): mixed
    {
        return $this->model->query()
            ->with(['classrooms' => function ($query) {
                $query->orderBy('created_at', 'asc');
            }])
            ->whereNotNull('premium_expired_at')
            ->where('premium_expired_at', '<', now())
            ->get();
    }

    public function getClassCount($id): mixed
    {
        return $this->model
            ->whereHas('student', function ($query) use ($id) {
                $query->where('student_id', $id);
            })
            ->withCount('student')
            ->get()
            ->sum('student_count');
    }

    public function getLessonCount($id): mixed
    {
        return $this->model
            ->whereHas('lessonClassroomStudent', function ($query) use ($id) {
                $query->where('student_id', $id);
            })
            ->orWhereHas('lessonStudent', function ($query) use ($id) {
                $query->where('profile_id', $id);
            })
            ->withCount(['lessonClassroomStudent as total_lesson_classroom' => function ($query) use ($id) {
                $query->where('student_id', $id);
            }, 'lessonStudent as total_lesson_student' => function ($query) use ($id) {
                $query->where('profile_id', $id);
            }])
            ->get()
            ->sum(function ($item) {
                return $item->total_lesson_classroom + $item->total_lesson_student;
            });
    }

    public function getAssignmentCount($id): mixed
    {
        return $this->model->withCount('assignmentsStudent as total_assignment')->whereHas('assignmentsStudent', function ($query) use ($id) {
            $query->where('profile_id', $id);
        })->get()->sum('total_assignment');
    }

    public function getNoteCount($id): mixed
    {
        return $this->model->withCount('notes as total_count')->whereHas('notes', function ($query) use ($id) {
            $query->where('profile_id', $id);
        })->get()->sum('total_count');
    }
}
