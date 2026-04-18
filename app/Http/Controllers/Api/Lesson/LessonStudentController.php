<?php

namespace App\Http\Controllers\Api\Lesson;

use App\Contracts\Interfaces\AssignmentInterface;
use App\Contracts\Interfaces\LessonInterface;
use App\Contracts\Interfaces\LessonStudentInterface;
use App\Helpers\BaseDatatable;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Lesson\StoreStudentRequest;
use App\Http\Requests\Lesson\UpdateRequest;
use App\Http\Resources\DefaultResource;
use App\Http\Resources\LessonResource;
use App\Http\Resources\LessonsResource;
use App\Http\Resources\LessonStudentDetailResource;
use App\Http\Resources\LessonStudentResource;
use Illuminate\Http\Request;

class LessonStudentController extends Controller
{

    private $lesson;
    private $lessonStudent;
    private $assignment;

    public function __construct(
        LessonStudentInterface $lessonStudent,
        LessonInterface $lesson,
        AssignmentInterface $assignment
    )
    {
        $this->lesson = $lesson;
        $this->lessonStudent = $lessonStudent;
        $this->assignment = $assignment;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $profileId = auth()->user()->profile->id;
            $lessons = $this->lesson->getLessonByStudentProfileId($profileId);

            return ResponseHelper::success(LessonsResource::collection($lessons), 'Mapel Berhasil Di Ambil', 200);
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal Mengambil Mapel: ' . $th->getMessage(), 400);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStudentRequest $request)
    {
        $data = $request->validated();
        $data['profile_id'] = auth()->user()->profile->id;

        $this->lessonStudent->store($data);
        return DefaultResource::make(['code' => 201, 'message' => 'Data berhasil disimpan'])->response()->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $profileId = auth()->user()->profile->id;

        // Mengambil data berdasarkan ID
        $lessonStudent = $this->lessonStudent->show($id);
        $lesson = $this->lesson->show($id);

        // Jika kedua data null, kembalikan respons dengan pesan khusus
        if (is_null($lessonStudent) && is_null($lesson)) {
            return response()->json([
                'message' => 'No data found for the given ID.',
                'data' => []
            ], 404); // Gunakan kode status 404 untuk menunjukkan data tidak ditemukan
        }

        // Mengubah data lesson menjadi array jika ada
        $dataLesson = !is_null($lesson) ? [
            'id' => $lesson->id,
            'profile_id' => $profileId,
            'name' => $lesson->name,
            'class_id' => optional($lesson->classroom)->id,
            'class_name' => optional($lesson->classroom)->name,
            'total_student' => $lesson->classroomStudent->count(),
            'limit_student' => optional($lesson->classroom)->limit,
            'created_at' => $lesson->created_at,
            'updated_at' => $lesson->updated_at,
        ] : null;

        // Mengubah data lessonStudent menjadi array jika ada
        $dataLessonStudent = !is_null($lessonStudent) ? [
            'id' => $lessonStudent->id,
            'profile_id' => $profileId,
            'name' => $lessonStudent->name,
            'class_id' => null,
            'class_name' => null,
            'total_student' => null,
            'limit_student' => null,
            'created_at' => $lessonStudent->created_at,
            'updated_at' => $lessonStudent->updated_at,
        ] : null;

        // Gabungkan data yang ada menggunakan array_filter untuk menghindari nilai null
        $data = collect(array_filter([$dataLessonStudent, $dataLesson]));

        // Mengembalikan data dalam format resource
        return LessonResource::collection($data)->response()->setStatusCode(200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, string $id)
    {
        $data = $request->validated();
        $this->lessonStudent->update($id, $data);
        return DefaultResource::make(['code' => 200, 'message' => 'Data berhasil diubah'])->response()->setStatusCode(200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $delete = $this->lessonStudent->delete($id);
        if ($delete) {
            return DefaultResource::make(['code' => 200, 'message' => 'Data berhasil dihapus'])->response()->setStatusCode(200);
        }
        return DefaultResource::make(['code' => 500, 'message' => 'Data gagal dihapus'])->response()->setStatusCode(500);
    }

    public function tableLessonInClassroom(Request $request)
    {
        $lessonStudent = $this->lessonStudent->get($request->classroom_id ?? '-');
        $selectedIds = $lessonStudent->pluck('id')->toArray();

        $data = $this->assignment->customQuery($selectedIds);

        return BaseDatatable::Table($data);
    }

    // Mengambil data siswa yang mengikuti mapel
    public function studentByLesson($lessonId)
    {
        try {
            $filters = request()->only([
                'search',
            ]);

            $lesson  = $this->lesson->show($lessonId);
            $student = $this->lessonStudent->getStudentsBylesson($lessonId, $filters);

            return ResponseHelper::success([
                'lesson'   => new LessonResource($lesson),
                'students' => LessonStudentResource::collection($student),
            ], 'Data berhasil diambil', 200);
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal Mengambil Data: ' . $th->getMessage(), 400);
        }
    }

    //Detail Student
    public function detailLessonStudent($lessonStudentId)
    {
        try {
            $data = $this->lessonStudent->LessonStudentDetail($lessonStudentId);

            return ResponseHelper::success(LessonStudentDetailResource::make($data), 'Data berhasil diambil', 200);
        } catch (\Exception $th) {
            return ResponseHelper::error('Gagal Mengambil Data: ' . $th->getMessage(), 400);
        }

    }
}
