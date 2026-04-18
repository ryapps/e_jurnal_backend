<?php
namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\ClassroomInterface;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;
use App\Models\Assignment;

class ClassroomRepository extends BaseRepository implements ClassroomInterface
{
    public function __construct(Classroom $model)
    {
        $this->model = $model;
    }
    
    /**
     * Get all classrooms
     */
    public function getClassroomByUser(mixed $profileId): mixed
    {
        return $this->model->with('background')
            ->withCount(['students','lessons'])
            ->where('profile_id', $profileId)
            ->orderBy('name', 'ASC')
            ->get();
    }

    public function getClass()
    {
        $classrooms = $this->model->with([
            'profile:id,name',
        ]) ->withCount([
                'students',
                'assignments',
                'journals',
            ])->get();

        return response()->json($classrooms);
    }

    /**
     * Get all the assignments by classroom id
     */
    public function getAssignmentByClassroom(mixed $id): mixed
    {
        return $this->model->with('assignments')->where('id', $id)->first();
    }

    /**
     * Get a specific classroom
     */
    public function show(mixed $id): mixed
    {
        return $this->model->withCount('students')->where('id', $id)->first();
    }

    /**
     * Store a new classroom
     */
    public function store(array $data): mixed
    {
        return $this->model->create($data);
    }

    /**
     * Update a specific classroom
     */
    public function update(mixed $id, array $data): mixed
    {
        return $this->model->find($id)->update($data);
    }

    /**
     * Delete a specific classroom
     */
    public function delete(mixed $id): mixed
    {
        try {
            $this->model->find($id)->delete();

            return true;
        } catch (\Throwable $th) {
            return false;
        }
    }

    /**
     * Generate code
     */
    public function generateCode(String $code, mixed $id): mixed
    {
        return $this->model->find($id)->update(['code' => $code]);
    }

    /**
     * Change Background Classroom
     */
    public function changeBackground(mixed $id, mixed $background): mixed
    {
        return $this->model->find($id)->update(['background_id' => $background]);
    }

    public function getClassSchool(array $ids): mixed
    {
        return $this->model->query()
            ->with('profile', 'assignments')
            ->withCount('students', 'assignments')
            ->whereIn('profile_id', $ids)
            ->get();
    }

    public function getClassSchoolPaginate(array $ids, ?array $payload): mixed
    {
        $page     = 1;
        $per_page = 10;
        $search   = null;
        try {
            $page     = $payload["page"];
            $per_page = $payload["per_page"];
            $search   = $payload["search"];
        } catch (\Throwable $th) {}

        return $this->model->query()
            ->with('profile', 'assignments', 'background')
            ->withCount('students', 'assignments', 'journals')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query2) use ($search) {
                    $query2->where('name', 'like', '%' . $search . '%')
                        ->orWhere('code', 'like', '%' . $search . '%')
                        ->orWhereRelation('profile', 'name', 'like', '%' . $search . '%');
                });
            })
            ->whereIn('profile_id', $ids)
            ->paginate($per_page, ['*'], 'page', $page);
    }

    public function getClassSchoolNoPaginate(array $ids, ?array $payload): mixed
    {
        $search = null;
        try {
            $search = $payload["search"];
        } catch (\Throwable $th) {}

        return $this->model->query()
            ->with('profile', 'assignments', 'background')
            ->withCount('students', 'assignments', 'journals')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query2) use ($search) {
                    $query2->where('name', 'like', '%' . $search . '%')
                        ->orWhere('code', 'like', '%' . $search . '%')
                        ->orWhereRelation('profile', 'name', 'like', '%' . $search . '%');
                });
            })
            ->whereIn('profile_id', $ids)
            ->get();
    }

    public function getStudentByClass(Request $request): mixed
    {
        return $this->model->query()
            ->with(['profile', 'students'])
            ->when($request->classroom_id, function ($query) use ($request) {
                $query->where('id', $request->classroom_id);
            })
            ->when($request->code, function ($query) use ($request) {
                $query->whereRelation('profile', 'related_code', $request->code);
            })
            ->get();
    }

    public function detailClass(mixed $id): mixed
    {
        return $this->model->query()
            ->with('profile', 'journals')
            ->withCount('assignments', 'journals')
            ->find($id);
    }

    public function getClassroomByCode(mixed $code): mixed
    {
        return $this->model->query()
            ->withCount('students')
            ->where('code', $code)
            ->first();
    }

    // Paginate classrooms with filters
    public function paginate(
        int $perPage = 10,
        ?string $search = null,
        ?string $teacherId = null
    ) {
        $query = $this->model
            ->with([
                'students',
                'assignments',
                'background',
                'profile',
            ])
            ->withCount(['journals', 'students', 'assignments']);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($teacherId) {
            $query->where('profile_id', $teacherId);
        }

        return $query->latest()->paginate($perPage);
    }

    // Find classroom by ID with relations and counts
    public function findById(string $id): mixed
    {
        return $this->model->query()
            ->with(['background', 'profile'])
            ->withCount(['students', 'assignments', 'journals'])
            ->findOrFail($id);
    }

    // Paginate students in a classroom with optional filters
    public function getStudentsPaginate(string $id, int $perPage = 10, ?array $filters = null)
    {
        $query = $this->model->findOrFail($id)
            ->classroomStudents()
            ->with('profile');

        if (!empty($filters['search_student'])) {
            $query->whereHas('profile', function ($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['search_student']}%")
                ->orWhere('identity_number', 'like', "%{$filters['search_student']}%");
            });
        }

        return $query->paginate($perPage)->withQueryString();
    }

    // Paginate journals in a classroom with optional filters
    public function getJournalsPaginate(string $id, int $perPage = 10, ?array $filters = null)
    {
        $query = $this->model->findOrFail($id)
            ->journals()
            ->with(['profile', 'lesson']);

        if (!empty($filters['search_journal'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('title', 'like', "%{$filters['search_journal']}%")
                ->orWhere('description', 'like', "%{$filters['search_journal']}%");
            });
        }

        if (!empty($filters['start_journal'])) {
            $query->whereDate('created_at', '>=', Carbon::parse($filters['start_journal']));
        }

        if (!empty($filters['end_journal'])) {
            $query->whereDate('created_at', '<=', Carbon::parse($filters['end_journal']));
        }

        return $query->paginate($perPage)->withQueryString();
    }

    // Paginate assignments in a classroom with optional filters
    public function getAssignmentsPaginate(string $id, int $perPage = 10, ?array $filters = null)
    {
        $assignmentsIds = $this->model->findOrFail($id)
            ->lessons()
            ->with('assignments')
            ->get()
            ->pluck('assignments')
            ->flatten()
            ->unique('id')
            ->pluck('id');

        $query = Assignment::whereIn('id', $assignmentsIds);

        if (!empty($filters['search_assignment'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['search_assignment']}%")
                ->orWhere('description', 'like', "%{$filters['search_assignment']}%");
            });
        }

        if (!empty($filters['start_assignment'])) {
            $query->whereDate('created_at', '>=', Carbon::parse($filters['start_assignment']));
        }

        if (!empty($filters['end_assignment'])) {
            $query->whereDate('created_at', '<=', Carbon::parse($filters['end_assignment']));
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function customPaginate(string $id, Request $request, $pagination = 10 )
    {
        return $this->model->query()->where('profile_id', $id)
        ->when($request->search, function ($query) use ($request) {
            $query->where('name', 'like', '%' . $request->search . '%');
        })
        ->when($request->start_date && $request->end_date, function ($query) use ($request) {
            $query->whereBetween('created_at', [Carbon::parse($request->start_date), Carbon::parse($request->end_date)]);
        })
        ->when($request->start_date && !$request->end_date, function ($query) use ($request) {
            $query->whereDate('created_at', '>=', Carbon::parse($request->start_date));
        })
        ->when(!$request->start_date && $request->end_date, function ($query) use ($request) {
            $query->whereDate('created_at', '<=', Carbon::parse($request->end_date));
        })
        ->paginate($pagination);
    }

    public function customPaginateStudent(string $studentId, Request $request, $pagination = 5)
    {
        return $this->model->query()
            ->whereHas('classroomStudents', function ($q) use ($studentId) {
                $q->where('student_id', $studentId);
            })
            ->when($request->search_class, function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search_class . '%');
            })
            ->when($request->start_date && $request->end_date, function ($query) use ($request) {
                $query->whereBetween('created_at', [
                    Carbon::parse($request->start_date),
                    Carbon::parse($request->end_date)
                ]);
            })
            ->when($request->start_date && !$request->end_date, function ($query) use ($request) {
                $query->whereDate('created_at', '>=', Carbon::parse($request->start_date));
            })
            ->when(!$request->start_date && $request->end_date, function ($query) use ($request) {
                $query->whereDate('created_at', '<=', Carbon::parse($request->end_date));
            })
            ->paginate($pagination);
    }
}
