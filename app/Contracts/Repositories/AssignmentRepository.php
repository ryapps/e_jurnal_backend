<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\AssignmentInterface;
use App\Models\Assignment;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AssignmentRepository extends BaseRepository implements AssignmentInterface
{
    public function __construct(Assignment $model)
    {
        $this->model = $model;
    }

    /**
     * Get all the assignments by lesson id
     * @param mixed $id
     * @return mixed
     */
    public function get(mixed $id): mixed
    {
        return $this->model->where('lesson_id', $id)->get();
    }

    public function getByUserId(mixed $id): mixed
    {

        $columns = \Schema::getColumnListing($this->model->getTable()); // Ambil semua kolom
        $columns = array_diff($columns, ['description']); // Hapus kolom 'description'

        return $this->model->whereRelation('lessonStudent', 'profile_id', $id)->select($columns)->get();

    }

    //Mengambil data assignment berdasarkan id
    public function getById(string $id)
    {
        return $this->model->find($id);
    }

    public function getByLessonIds(array $id): mixed
    {
        $columns = \Schema::getColumnListing($this->model->getTable()); // Ambil semua kolom
        $columns = array_diff($columns, ['description']); // Hapus kolom 'description'

        return $this->model
            ->whereIn('lesson_id', $id)
            ->select($columns)
            ->get();
    }

    /**
     * Store a newly created resource in storage.
     * @param array $data
     * @return mixed
     */
    public function store(array $data): mixed
    {
        return $this->model->create($data);
    }

    /**
     * Display the specified resource.
     * @param mixed $id
     * @return mixed
     */
    public function show(mixed $id): mixed
    {
        return $this->model->find($id);
    }

    /**
     * Update the specified resource in storage.
     * @param mixed $id
     * @param array $data
     * @return mixed
     */
    public function update(mixed $id, array $data): mixed
    {
        return $this->model->where('id', $id)->update($data);
    }

    /**
     * Update the status of the assignment
     * @param mixed $id
     * @param string $data
     * @return mixed
     */
    public function updateStatus(mixed $id, string $data): mixed
    {
        return $this->model->where('id', $id)->update(['is_completed' => $data]);
    }

    /**
     * Remove the specified resource from storage.
     * @param mixed $id
     * @return mixed
     */
    public function delete(mixed $id): mixed
    {
        $news = $this->model->findOrFail($id);
        return $news->delete();
    }

    /**
     * Export marks
     * @param mixed $assignmentId
     * @return mixed
     */
    public function exportMarks(mixed $assignmentId): mixed
    {
        return $this->model
            ->with('marks.classroomStudent.student', 'lesson.classroom')
            ->where('id', $assignmentId)
            ->first();
    }

    /**
     * Delete export marks
     * @param string $path
     * @return mixed
     */
    public function deleteExportMarks(string $path): mixed
    {
        if (Storage::exists($path)) {
            Storage::delete($path);
            return true;
        }

        return false;
    }

    public function customQuery(array $ids): mixed
    {
        return $this->model
            ->with('marks', 'lesson')
            ->whereIn('lesson_id', $ids);
    }

    // Get assignment detail dengan filters
    public function getAssignmentDetail(string $assignmentId, ?string $search = null, ?string $startDate = null, ?string $endDate = null)
    {
        // Ambil detail assignment
        $assignment = $this->model
            ->with([
                'lesson',
                'lesson.classroom',
            ])
            ->findOrFail($assignmentId);

        // Query studentAssignments
        $studentAssignments = $assignment->studentAssignments()
            ->with('studentProfile')

        // Search nama atau identity_number
            ->when($search, function ($q) use ($search) {
                $q->whereHas('studentProfile', function ($q2) use ($search) {
                    $q2->where('name', 'like', "%{$search}%")
                        ->orWhere('identity_number', 'like', "%{$search}%");
                });
            })

        // Filter tanggal mulai
            ->when($startDate, function ($q) use ($startDate) {
                $q->whereDate('created_at', '>=', $startDate);
            })

        // Filter tanggal akhir
            ->when($endDate, function ($q) use ($endDate) {
                $q->whereDate('created_at', '<=', $endDate);
            })

            ->paginate(5);

        // Masukkan hasil ke object
        $assignment->studentAssignments = $studentAssignments;

        return $assignment;
    }

    public function customPaginateStudent(string $studentId, Request $request, $pagination = 5)
    {
        return $this->model->query()
            ->whereHas('lesson.classroom.classroomStudents', function ($q) use ($studentId) {
                $q->where('student_id', $studentId);
            })
            ->when($request->search_assignment, function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search_assignment . '%');
            })
            ->paginate($pagination);
    }

    public function getStudentAssignments(string $lessonId, array $filters = [])
    {
        return $this->model->query()
            ->where('lesson_id', $lessonId)
            ->where('type', 'STUDENT')
            ->orderBy($filters['sort_by'] ?? 'created_at',
                $filters['sort_direction'] ?? 'desc')
            ->get();
    }

    public function getPrivateAssignments(string $lessonId, array $filters = [])
    {
        return $this->model->query()
            ->where('lesson_id', $lessonId)
            ->where('type', 'PRIVATE')
            ->orderBy($filters['sort_by'] ?? 'created_at',
                $filters['sort_direction'] ?? 'desc')
            ->get();
    }

    // Filter tugas berdasarkan deadline dalam beberapa hari ke depan
    public function deadlineInDays(int $days)
    {
        $query = $this->model->query();
        $startOfTargetDay = Carbon::now()->addDays($days)->startOfDay();
        $endOfTargetDay = Carbon::now()->addDays($days)->endOfDay();

        return $query->whereBetween('due_date', [$startOfTargetDay, $endOfTargetDay])->get();
    }
}
