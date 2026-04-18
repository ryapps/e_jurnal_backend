<?php
namespace App\Http\Controllers;

use App\Contracts\Interfaces\User\AssignTeacherToSchoolInterface;
use App\Contracts\Interfaces\User\UserInterface;
use App\Contracts\Repositories\User\ProfileRepository;
use App\Contracts\Repositories\User\UserRepository;
use App\Helpers\PaginateHelper;
use App\Helpers\ResponseHelper;
use App\Http\Handlers\ProfileHandler;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\ProfileRequest;
use App\Http\Requests\User\UpdatePasswordRequest;
use App\Http\Resources\Auth\ProfileResource;
use App\Http\Resources\ClassResource;
use App\Http\Resources\StudentResource;
use App\Http\Resources\DetailResource;
use App\Http\Resources\StudentRole\StudentRolePaginateResource;
use App\Http\Resources\TeacherResource;
use App\Http\Resources\TeacherRole\TeacherRolePaginateResource;
use App\Http\Resources\UserRole\UserRolePaginateResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Traits\PaginationTrait;
use App\Contracts\Repositories\ClassroomRepository;
use App\Http\Resources\ClassroomResource;
use App\Contracts\Repositories\AssignmentRepository;
use App\Http\Resources\AssignmentResource;
use App\Http\Resources\AttandanceResource;
use App\Contracts\Repositories\AttendanceRepository;
use App\Http\Requests\FCMTokenRequest;

class UserController extends Controller
{
    use PaginationTrait;
    private UserInterface $user;
    private AssignTeacherToSchoolInterface $assignTeacher;
    private ProfileRepository $profileRepository;
    private UserRepository $userRepository;
    private ProfileHandler $handler;
    private ClassroomRepository $classroomRepo;
    private AssignmentRepository $assignmentRepo;

    public function __construct(
        UserInterface $user,
        AssignTeacherToSchoolInterface $assignTeacher,
        ProfileRepository $profileRepository,
        UserRepository $userRepository,
        ProfileHandler $handler, ClassroomRepository $classroomRepo,
        AssignmentRepository $assignmentRepo,
        AttendanceRepository $attendanceRepo)
    {
        $this->user              = $user;
        $this->assignTeacher     = $assignTeacher;
        $this->profileRepository = $profileRepository;
        $this->userRepository    = $userRepository;
        $this->handler           = $handler;
        $this->classroomRepo     = $classroomRepo;
        $this->assignmentRepo    = $assignmentRepo;
        $this->attendanceRepo    = $attendanceRepo;
    }

    /**
     * Show the form for deleting the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function deleteAccount()
    {
        try {
            $user = auth()->user();

            if (! $user) {
                return ResponseHelper::error(message: 'User tidak ditemukan', code: 404);
            }

            $this->user->delete($user->id);
            return ResponseHelper::success(message: 'Berhasil Menghapus Akun.');

        } catch (\Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    public function FCMToken(FCMTokenRequest $request)
    {
        $data = $request->validated();
        try {
        $user = auth()->user()->id;
            $profile = $this->userRepository->update($user, $data);
            return ResponseHelper::success($profile, 'FCM Token berhasil diperbarui', 200);
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memperbarui FCM Token: ' . $th->getMessage(), 400);
        }
    }

    // Update Password Profile
    public function updatePassword(UpdatePasswordRequest $request)
    {
        $data = $request->validated();
        DB::beginTransaction();
        try {
            $user = $this->handler->handleUpdatePassword($data);
            DB::commit();
            return ResponseHelper::success($user,
                'Password berhasil diperbarui',
                200
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error('Gagal memperbarui password: ' . $th->getMessage(), 400);
        }
    }

    // Update Profile Admin
    public function updateProfile(ProfileRequest $request)
    {
        $data = $request->validated();
        DB::beginTransaction();
        try {
            $user = $this->handler->handleUpdate($data);
            DB::commit();
            return ResponseHelper::success(
                new ProfileResource($user),
                'Berhasil mengambil data Pengguna'
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error('Gagal memperbarui update Pengguna: ' . $th->getMessage(), 400);
        }
    }

    // Get Profile Admin
    public function getUserInfo()
    {
        try {
            $user = $this->userRepository->getUser();
            return ResponseHelper::success(
                new ProfileResource($user->profile),
                'Berhasil mengambil data Pengguna'
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil Pengguna: ' . $th->getMessage(), 400);
        }
    }

    // Get All User
    public function getUserRole(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $filters = $request->only(
            'search',
            'date_from',
            'date_to',
            'sort_direction',
            'role',
            'status'
        );
        try {
            $data = $this->userRepository->getAll($perPage, $filters);

            return ResponseHelper::success(new UserRolePaginateResource($data->items(), PaginateHelper::getPaginate($data)),
                'Data Pengguna berhasil diambil',
                pagination: true
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memuat data Pengguna: ' . $th->getMessage(), 400);
        }
    }

    // Detail Student Role Admin
    public function getByIdStudent($id)
    {
        try {
            $student = $this->userRepository->getStudentByid($id);
            return ResponseHelper::success(
                new StudentResource($student),
                'Berhasil mengambil data siswa'
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil detail siswa: ' . $th->getMessage(), 400);
        }
    }

    // Detail Teacher Role Admin
    public function getByIdTeacher($id)
    {
        try {
            $teacher = $this->userRepository->getTeacherById($id);
            return ResponseHelper::success(
                new TeacherResource($teacher),
                'Berhasil mengambil data Guru'
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil Guru: ' . $th->getMessage(), 400);
        }
    }

    // Get All Student Role School
    public function getStudent(Request $request)
    {
        $filters = $request->only(
            'search',
            'date_from',
            'date_to',
            'status',
        );
        $perPage = $request->get('per_page', 10);
        try {
            $data = $this->userRepository->getStudent($perPage, $filters);

            return ResponseHelper::success(new StudentRolePaginateResource($data->items(), PaginateHelper::getPaginate($data)),
                'Data Siswa berhasil diambil',
                pagination: true
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memuat data Siswa: ' . $th->getMessage(), 400);
        }
    }

    // Get All Teacher Role School
    public function getTeacher(Request $request)
    {
        $filters = $request->only(
            'search',
            'date_from',
            'date_to',
            'status'
        );
        $perPage = $request->get('per_page', 10);
        try {
            $data = $this->userRepository->getTeacher($perPage, $filters);

            return ResponseHelper::success(new TeacherRolePaginateResource($data->items(), PaginateHelper::getPaginate($data)),
                'Data Guru berhasil diambil',
                pagination: true
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memuat data Guru: ' . $th->getMessage(), 400);
        }
    }

    // Detail Teacher Role School
    public function DetailTeacher(Request $request, string $id)
    {
        try {
            $teacher = $this->userRepository->detailTeacher($id);

            $classrooms = $this->classroomRepo->customPaginate($teacher->profile->id, $request);

            return ResponseHelper::success([
                'teacher'   => new TeacherResource($teacher),
                'classroom' => ClassroomResource::collection($classrooms),
                'paginate'  => [
                    'current_page' => $classrooms->currentPage(),
                    'last_page'    => $classrooms->lastPage(),
                    'per_page'     => $classrooms->perPage(),
                    'total'        => $classrooms->total(),
                ]
            ], 'Berhasil mengambil data Guru');

        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil Guru: ' . $th->getMessage(), 400);
        }
    }

    // Detail Student Role School
    public function DetailStudents(Request $request, string $id)
    {
        try {
            $student = $this->userRepository->detailStudents($id);

            if (!$student->profile) {
                return ResponseHelper::error('Student profile not found', 404);
            }

            $studentId = $student->profile->id;
            $classrooms  = $this->classroomRepo->customPaginateStudent($studentId, $request);
            $assignments = $this->assignmentRepo->customPaginateStudent($studentId, $request);
            $attendance  = $this->attendanceRepo->searchAttendanceStudent($studentId, $request);

            return ResponseHelper::success([
                'student' => new DetailResource($student),
                // CLASSROOM
                'classroom' => [
                    'data'       => ClassroomResource::collection($classrooms),
                    'pagination' => PaginateHelper::getPaginate($classrooms),
                ],
                // ASSIGNMENT
                'assignment' => [
                    'data'       => AssignmentResource::collection($assignments),
                    'pagination' => PaginateHelper::getPaginate($assignments),
                ],
                // ATTENDANCE
                'attendance' => [
                    'data'       => AttandanceResource::collection($attendance),
                    'pagination' => PaginateHelper::getPaginate($attendance),
                ],

            ], 'Berhasil mengambil data Siswa');

        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil Siswa: ' . $th->getMessage(), 400);
        }
    }

    /**
     * Process the delete account request.
     *
     * @param LoginRequest $request
     * @return \Illuminate\Http\Response
     */
    public function processDeleteAccount(LoginRequest $request)
    {
        try {
            $credentials = $request->validated();

            $result = $this->user->verifyAndDelete($credentials['password']);

            if (!$result) {
                return ResponseHelper::error('Password salah.');
            }

            return ResponseHelper::success('Akun berhasil dihapus.');

        } catch (\Throwable $th) {
            return ResponseHelper::error($th->getMessage());
        }
    }
}
