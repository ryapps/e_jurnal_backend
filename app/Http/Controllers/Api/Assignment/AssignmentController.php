<?php

namespace App\Http\Controllers\Api\Assignment;

use App\Contracts\Interfaces\AssignmentInterface;
use App\Contracts\Interfaces\Assignment\MarkAssignmentInterface;
use App\Contracts\Interfaces\LessonInterface;
use App\Contracts\Interfaces\StudentInterface;
use App\Contracts\Interfaces\User\ProfileInterface;
use App\Exports\MarkExport;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Handlers\AssignmentHandler;
use App\Http\Requests\AssignmentRequest;
use App\Http\Requests\Assignment\StatusAssignmentRequest;
use App\Http\Requests\Assignment\StoreRequest;
use App\Http\Requests\Assignment\UpdateRequest;
use App\Http\Resources\AssignmentResource;
use App\Http\Resources\Classroom\DetailAssignmentResource;
use App\Http\Resources\DefaultResource;
use App\Http\Resources\LessonResource;
use App\Models\Lesson;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Excel as ExcelExcel;
use Maatwebsite\Excel\Facades\Excel;

class AssignmentController extends Controller
{
    private $assignment;
    private $markAssignment;
    private $student;
    private $profile;
    private $lesson;
    private $handler;

    public function __construct(
        AssignmentInterface $assignment,
        MarkAssignmentInterface $markAssignment,
        StudentInterface $student,
        ProfileInterface $profile,
        AssignmentHandler $handler,
        LessonInterface $lesson
    ) {
        $this->assignment     = $assignment;
        $this->markAssignment = $markAssignment;
        $this->student        = $student;
        $this->profile        = $profile;
        $this->handler        = $handler;
        $this->lesson         = $lesson;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(String $lessonId)
    {
        try {
            $filters = request()->only('sort_direction', 'sort_by');

            $assignments = $this->lesson->getAssignmentByIdLesson($lessonId, $filters);
            return ResponseHelper::success([
                'lesson'      => new LessonResource($assignments),
                'assignments' => [
                    'student' => $this->assignment->getStudentAssignments($lessonId, $filters),
                    'private' => $this->assignment->getPrivateAssignments($lessonId, $filters),
                ],
            ], 'Berhasil Mengambil Mapel', 200);

        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal Mengambil Mapel: ' . $th->getMessage(), 400);
        }
    }

    public function getByUser()
    {
        $profile = $this->profile->show(auth()->user()->profile->id);

        $assignmentsByUserId    = ($profile->assignmentsStudent)->toArray();
        $assignmentsByLessonIds = $this->assignment->getByLessonIds($profile->lessonClassroomStudent->pluck('id')->toArray())->toArray();

        // Merge arrays and collect them back into a unique collection
        $assignments = collect(array_merge($assignmentsByLessonIds, $assignmentsByUserId))->unique('id');

        return AssignmentResource::make($assignments)->response()->setStatusCode(200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AssignmentRequest $request)
    {
        $data = $request->validated();
        DB::beginTransaction();
        try {
            $assignment = $this->handler->handleCreate($data);
            DB::commit();
            return ResponseHelper::success(new DefaultResource($assignment), 'Tugas berhasil dibuat', 201);
        } catch (\Exception $th) {
            DB::rollBack();
            return ResponseHelper::error('Gagal membuat tugas: ' . $th->getMessage(), 400);
        }
    }

    //Lihat data detail untuk student assignment
    public function show(string $id)
    {
        try {
            $data = $this->handler->handleShow($id);

            return ResponseHelper::success(new AssignmentResource($data), 'Berhasil Mengambil data assignment', 200);
        } catch (\Throwable $th) {
            return ResponseHelper::error(null, 'Gagal mengambil data assignment'. $th->getMessage(),  400);
        }
    }

/**
 * Update the specified resource in storage.
 */
    public function update(UpdateRequest $request, string $id)
    {
        $data = $request->validated();

        $this->assignment->update($id, $data);

        return DefaultResource::make(['code' => 200, 'message' => 'Berhasil memperbarui tugas'])->response()->setStatusCode(200);
    }

    public function statusAssignment(StatusAssignmentRequest $request)
    {
        $data = $request->validated();

        $id = $data['id'];

        $this->assignment->updateStatus($id, $data['is_completed']);

        return DefaultResource::make(['code' => 200, 'message' => 'Berhasil mengubah status tugas'])->response()->setStatusCode(200);
    }

/**
 * Remove the specified resource from storage.
 */
    public function destroy(string $id): JsonResponse
    {
        try {
            $deleted = $this->assignment->delete($id);

            if (! $deleted) {
                return ResponseHelper::error(
                    'Assignment tidak ditemukan',
                    404
                );
            }

            return ResponseHelper::success(
                null,
                'Assignment berhasil dihapus'
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(
                'Gagal menghapus Assignment: ' . $th->getMessage(),
                400
            );
        }
    }

/**
 * Export marks
 */
    public function exportMarks(string $assignmentId): JsonResponse
    {
        $marks = $this->assignment->exportMarks($assignmentId);

        $path = 'marks/' . date('His') . '-nilai' . '.xlsx';
        $url  = Excel::store(new MarkExport($marks), $path, null, ExcelExcel::XLSX);

        return DefaultResource::make(['code' => 200, 'message' => 'Berhasil mengekspor nilai', 'path' => $path])->response()->setStatusCode(200);
    }

/**
 * Delete export marks
 */
    public function deleteExportMarks(Request $request): JsonResponse
    {
        $delete = $this->assignment->deleteExportMarks($request->path);

        if ($delete) {
            return DefaultResource::make(['code' => 200, 'message' => 'Berhasil menghapus file'])->response()->setStatusCode(200);
        }

        return DefaultResource::make(['code' => 500, 'message' => 'Gagal menghapus file'])->response()->setStatusCode(500);
    }

    public function studentAssignment(StoreRequest $request): JsonResponse
    {
        $data = $request->validated();
        $this->assignment->store($data);
        return DefaultResource::make(['code' => 200, 'message' => 'Berhasil menambahkan tugas'])->response()->setStatusCode(200);

    }

// Mendapatkan detail assignment beserta student assignment
    public function getAssignmentDetail(Request $request, string $assignmentId)
    {
        try {
            $search    = $request->query('search');
            $startDate = $request->query('start_date');
            $endDate   = $request->query('end_date');

            $assignment = $this->assignment->getAssignmentDetail($assignmentId, $search, $startDate, $endDate);

            return ResponseHelper::success(
                new DetailAssignmentResource($assignment),
                'Detail tugas berhasil diambil'
            );

        } catch (\Throwable $th) {
            return ResponseHelper::error(
                'Gagal mengambil detail tugas: ' . $th->getMessage(),
                400
            );
        }
    }

}
