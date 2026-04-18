<?php
namespace App\Http\Controllers\Api\Student;

use App\Contracts\Interfaces\Assignment\MarkAssignmentInterface;
use App\Contracts\Interfaces\AttendanceInterface;
use App\Contracts\Interfaces\ClassroomInterface;
use App\Contracts\Interfaces\ClassroomStudentInterface;
use App\Contracts\Interfaces\JournalInterface;
use App\Contracts\Interfaces\LessonInterface;
use App\Contracts\Interfaces\LessonStudentInterface;
use App\Contracts\Interfaces\StudentInterface;
use App\Contracts\Interfaces\User\ProfileInterface;
use App\Contracts\Interfaces\User\UserInterface;
use App\Contracts\Repositories\StudentRepository;
use App\Exports\AttendanceExport;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Handlers\StudentHandler;
use App\Http\Requests\Student\JoinRequest;
use App\Http\Requests\Student\StoreRequest;
use App\Http\Resources\DefaultResource;
use App\Http\Resources\StudentResource;
use App\Models\ClassroomStudent;
use App\Services\StudentService;
// use Maatwebsite\Excel\Facades\Excel;
// use Maatwebsite\Excel\Excel as ExcelExcel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\Response;

class StudentController extends Controller
{
    private StudentInterface $student;
    private UserInterface $user;
    private ProfileInterface $profile;
    private AttendanceInterface $attendance;
    private JournalInterface $journal;
    private ClassroomInterface $classroom;
    private StudentService $studentService;
    private MarkAssignmentInterface $markAssignment;
    private ClassroomStudentInterface $classroomStudent;
    private StudentRepository $studentRepository;
    private StudentHandler $handler;

    public function __construct(StudentInterface $student, UserInterface $user, ProfileInterface $profile, AttendanceInterface $attendance, JournalInterface $journal, ClassroomInterface $classroom, StudentService $studentService, MarkAssignmentInterface $markAssignment, ClassroomStudentInterface $classroomStudent, StudentRepository $studentRepository, StudentHandler $handler)
    {
        $this->student = $student;
        $this->user = $user;
        $this->profile = $profile;
        $this->attendance = $attendance;
        $this->journal = $journal;
        $this->classroom = $classroom;
        $this->studentService = $studentService;
        $this->markAssignment = $markAssignment;
        $this->classroomStudent = $classroomStudent;
        $this->studentRepository = $studentRepository;
        $this->handler           = $handler;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(mixed $id)
    {
        $students = $this->student->getStudentByClassroom($id);

        return StudentResource::make($students)->response()->setStatusCode(200);
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        $data = $request->validated();
        $classroomStudent = 0;

        $check_email = $this->user->getWhere(["email" => $data["email"]]);
        DB::beginTransaction();
        try{
            if ($check_email) {
                $profile = $check_email->profile;

                if(!$profile) {
                    $data['user_id'] = $check_email->id;
                    unset($data['email']);
                    $classroom_id = $data["classroom_id"];
                    unset($data["classroom_id"]);

                    $profile = $this->profile->store($data);
                    $data["classroom_id"] = $classroom_id;
                }

                $classroomStudent = $this->student->store([
                    'student_id' => $profile->id,
                    'classroom_id' => $data['classroom_id'],
                ]);
            } else {
                $user = $this->user->store([
                    'email' => $data['email'],
                    'password' => bcrypt('password'),
                ]);
                $user->assignRole('student');

                $data['user_id'] = $user->id->serialize();
                unset($data['email']);
                $classroom_id = $data["classroom_id"];
                unset($data["classroom_id"]);

                $profile = $this->profile->store($data);
                $data["classroom_id"] = $classroom_id;

                $classroomStudent = $this->student->store([
                    'student_id' => $profile->id->serialize(),
                    'classroom_id' => $data['classroom_id'],
                ]);
            }

            $assignments = $this->classroom->getAssignmentByClassroom($data['classroom_id']);
            $this->studentService->createMarkNewStudent($classroomStudent->id, $assignments->assignments);

            DB::commit();
            return DefaultResource::make(['code' => 201, 'message' => 'Berhasil menambahkan siswa'])->response()->setStatusCode(201);
        }catch(\Throwable $th){
            DB::rollBack();
            return DefaultResource::make(['code' => 500, 'message' => $th->getMessage()])->response()->setStatusCode(500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ClassroomStudent $student)
    {
        $delete = $this->student->delete($student->id);

        if ($delete) {
            $this->attendance->deleteAttendanceByStudent($student->student_id, $student->classroom_id);
            $this->markAssignment->deleteMarkByStudent($student->id);

            return DefaultResource::make(['code' => 200, 'message' => 'Berhasil menghapus siswa'])->response()->setStatusCode(200);
        }

        return DefaultResource::make(['code' => 500, 'message' => 'Gagal menghapus siswa'])->response()->setStatusCode(500);
    }

    /**
     * Export attendance
     */
    // public function exportAttendance(mixed $classroom_id)
    // {
    //     $students = $this->student->exportAttendance($classroom_id);
    //     $journals = $this->journal->getJournalByClassroom($classroom_id);

    //     $path = 'attendances/' . date('His') . '-absensi' . '.xlsx';
    //     $url =  Excel::store(new AttendanceExport($students, $journals), $path, null, ExcelExcel::XLSX);

    //     return DefaultResource::make(['code' => 200, 'message' => 'Berhasil mengekspor absensi', 'url' => $path])->response()->setStatusCode(200);
    // }

    public function exportAttendance($classroomId)
    {
        $filename = 'attendance-classroom-' . $classroomId . '-' . now()->format('Ymd_His') . '.xlsx';
        return Excel::download(new AttendanceExport($classroomId), $filename);
    }



    /**
     * Delete exported attendance
     */
    public function deleteExportedAttendance(Request $request)
    {
        $delete = $this->student->deleteExportedAttendance($request->path);

        if ($delete) {
            return DefaultResource::make(['code' => 200, 'message' => 'Berhasil menghapus data'])->response()->setStatusCode(200);
        }

        return DefaultResource::make(['code' => 500, 'message' => 'Gagal menghapus data'])->response()->setStatusCode(500);
    }

    public function joinClassroom(JoinRequest $request)
    {
        $data = $request->validated();

        DB::beginTransaction();
        try {
            $classroom = $this->classroom->getClassroomByCode($data['code']);

            if ($classroom->students_count >= $classroom->limit) {
                return DefaultResource::make(['code' => 400, 'message' => 'Kelas sudah penuh, silahkan update limit kelas'])->response()->setStatusCode(400);
            }

            $this->classroomStudent->store([
                'student_id' => auth()->user()->profile->id,
                'classroom_id' => $classroom->id,
            ]);

            DB::commit();
            return DefaultResource::make(['code' => 200, 'message' => 'Berhasil bergabung ke kelas'])->response()->setStatusCode(200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return DefaultResource::make(['code' => 500, 'message' => $th->getMessage()])->response()->setStatusCode(500);
        }
    }
    
    //Bergabung Ke Mapel
    public function joinLesson(JoinRequest $request)
    {
        $data = $request->validated();

        DB::beginTransaction();
        try {
            $join = $this->handler->join($data);
            DB::commit();
            return ResponseHelper::success($join, 'Berhasil bergabung ke mapel', 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error('gagal bergabung ke mapel', $th->getMessage(), 400);
        }
    }
}
