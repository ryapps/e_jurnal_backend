<?php

namespace App\Http\Controllers\Api\Classrooms;

use App\Contracts\Interfaces\ClassroomInterface;
use App\Contracts\Interfaces\User\ProfileInterface;
use App\Contracts\Interfaces\User\UserInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Classroom\ChangeBackgroundRequest;
use App\Http\Requests\Classroom\StoreRequest;
use App\Http\Requests\Classroom\UpdateRequest;
use App\Http\Resources\Classroom\ClassroomResource;
use App\Http\Resources\DefaultResource;
use App\Services\ClassroomService;
use Illuminate\Http\Request;
use App\Helpers\PaginateHelper;
use App\Http\Resources\Classroom\ClassroomPaginateResource;
use App\Helpers\ResponseHelper;
use App\Http\Resources\Classroom\ClassroomDetailResource;
use App\Http\Resources\Classroom\StudentCollection;
use App\Http\Resources\Classroom\JournalCollection;
use App\Http\Resources\Classroom\AssignmentCollection;

class ClassroomController extends Controller
{
    private ClassroomInterface $classroom;
    private ClassroomService $service;
    private UserInterface $user;
    private ProfileInterface $profile;

    public function __construct(
        ClassroomInterface $classroom,
        ClassroomService $service,
        UserInterface $user,
        ProfileInterface $profile
    ) {
        $this->classroom = $classroom;
        $this->service = $service;
        $this->user = $user;
        $this->profile = $profile;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $classrooms = $this->classroom->getClassroomByUser(auth()->user()->profile->id);

        return ClassroomResource::collection($classrooms)
            ->response()
            ->setStatusCode(200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        $data = $request->validated();
        $classrooms = $this->classroom->getClassroomByUser(auth()->user()->profile->id);
        $maxClass = env('MAX_CLASS', 5);

        if ($classrooms->count() >= $maxClass && auth()->user()->profile->is_premium == 0) {
            return DefaultResource::make([
                'code' => 400,
                'errors' => ['Anda sudah mencapai batas maksimal kelas']
            ])->response()->setStatusCode(400);
        }

        $this->classroom->store($data);

        return DefaultResource::make([
            'code' => 201,
            'message' => 'Berhasil menambahkan kelas'
        ])->response()->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $classroom = $this->classroom->show($id);

        return DefaultResource::make($classroom)
            ->response()
            ->setStatusCode(200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, string $id)
    {
        $data = $request->validated();
        $this->classroom->update($id, $data);

        return DefaultResource::make([
            'code' => 200,
            'message' => 'Berhasil mengedit kelas'
        ])->response()->setStatusCode(200);
    }

    /**
     * Remove the specified resource.
     */
    public function destroy(string $id)
    {
        $delete = $this->classroom->delete($id);

        if (!$delete) {
            return DefaultResource::make([
                'code' => 500,
                'message' => 'Gagal menghapus kelas'
            ])->response()->setStatusCode(500);
        }

        return DefaultResource::make([
            'code' => 200,
            'message' => 'Berhasil menghapus kelas'
        ])->response()->setStatusCode(200);
    }

    /**
     * Generate classroom code.
     */
    public function generateCode(mixed $id)
    {
        $code = $this->service->generateCode();
        $this->classroom->generateCode($code, $id);
        $classroom = $this->classroom->show($id);

        return ClassroomResource::make($classroom)
            ->response()
            ->setStatusCode(200);
    }

    /**
     * Change background classroom.
     */
    public function changeBackground(ChangeBackgroundRequest $request, mixed $id)
    {
        $data = $request->validated();
        $this->classroom->changeBackground($id, $data['background_id']);

        return DefaultResource::make([
            'code' => 200,
            'message' => 'Berhasil mengubah background kelas'
        ])->response()->setStatusCode(200);
    }

    /**
     * Get classrooms for school with pagination.
     */
    public function classSchool(Request $request)
    {
        if (!$request->user_id) {
            return DefaultResource::make([
                'code' => 400,
                'message' => 'Field "user_id" harus di isi',
                'data' => null
            ])->response()->setStatusCode(400);
        }

        $user = $this->user->show($request->user_id);

        $query = ['related_code' => $user?->profile?->code];
        if ($request->teacher_id) {
            $query["id"] = $request->teacher_id;
        }

        $userSchool = $this->profile->getWhereData($query);
        $selectedIds = $userSchool->pluck('id')->toArray();

        $payload = [
            "page" => $request->page ?? 1,
            "per_page" => $request->per_page ?? 10
        ];

        if ($request->search) {
            $payload["search"] = $request->search;
        }

        $classrooms = $this->classroom->getClassSchoolPaginate($selectedIds, $payload);

        return DefaultResource::make([
            "code" => 200,
            "message" => "Berhasil mengambil data kelas",
            "data" => ClassroomResource::collection($classrooms)
        ])->response()->setStatusCode(200);
    }

    /**
     * Get classrooms for school without pagination.
     */
    public function classSchoolNoPaginate(Request $request)
    {
        if (!$request->user_id) {
            return DefaultResource::make([
                'code' => 400,
                'message' => 'Field "user_id" harus di isi',
                'data' => null
            ])->response()->setStatusCode(400);
        }

        $user = $this->user->show($request->user_id);

        $query = ['related_code' => $user?->profile?->code];
        if ($request->teacher_id) {
            $query["id"] = $request->teacher_id;
        }

        $userSchool = $this->profile->getWhereData($query);
        $selectedIds = $userSchool->pluck('id')->toArray();

        $payload = [];
        if ($request->search) {
            $payload["search"] = $request->search;
        }

        $classrooms = $this->classroom->getClassSchoolNoPaginate($selectedIds, $payload);

        return DefaultResource::make([
            "code" => 200,
            "message" => "Berhasil mengambil data kelas",
            "data" => ClassroomResource::collection($classrooms)
        ])->response()->setStatusCode(200);
    }

    /**
     * Get detail classroom.
     */
    public function detailClassroom(mixed $id)
    {
        $classroom = $this->classroom->detailClass($id);

        return DefaultResource::make([
            'code' => 200,
            'message' => 'Berhasil mengambil detail kelas',
            'data' => $classroom
        ])->response()->setStatusCode(200);
    }

    // get all classroom
    public function getClassrooms(): \Illuminate\Http\JsonResponse
    {
        try {
            $perPage    = (int) request()->get('per_page', 9);
            $search     = request()->get('search');
            $teacherId  = request()->get('teacher_id');

            $classrooms = $this->classroom->paginate(
                perPage: $perPage,
                search: $search,
                teacherId: $teacherId
            );

            return ResponseHelper::success(
                ClassroomPaginateResource::make(
                    $classrooms,
                    PaginateHelper::getPaginate($classrooms)
                ),
                'Daftar kelas berhasil diambil',
                pagination: true
            );

        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil data kelas: ' . $th->getMessage(), 400);
        }
    }

    //get classroom by id
    public function getClassroomById($id): \Illuminate\Http\JsonResponse
    {
        try {
            $classroom = $this->classroom->findById($id);

            // Ambil filter spesifik untuk masing-masing resource
            $studentFilters = [
                'search_student' => request('search_student'),
            ];

            $journalFilters = [
                'search_journal' => request('search_journal'),
                'start_journal'  => request('start_journal'),
                'end_journal'    => request('end_journal'),
            ];

            $assignmentFilters = [
                'search_assignment' => request('search_assignment'),
                'start_assignment'  => request('start_assignment'),
                'end_assignment'    => request('end_assignment'),
            ];

            $students = $this->classroom->getStudentsPaginate($id, 10, $studentFilters);
            $journals = $this->classroom->getJournalsPaginate($id, 10, $journalFilters);
            $assignments = $this->classroom->getAssignmentsPaginate($id, 10, $assignmentFilters);
            
            return ResponseHelper::success([
                'classroom'   => new ClassroomDetailResource($classroom),
                'students'    => new StudentCollection($students),
                'journals'    => new JournalCollection($journals),
                'assignments' => new AssignmentCollection($assignments),
            ], 'Detail kelas berhasil diambil');

        } catch (\Throwable $th) {
            return ResponseHelper::error(
                'Gagal mengambil detail kelas: ' . $th->getMessage(),
                400
            );
        }
    }
}
