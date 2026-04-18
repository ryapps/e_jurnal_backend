<?php
namespace App\Contracts\Repositories\User;

use App\Contracts\Interfaces\User\UserInterface;
use App\Contracts\Repositories\BaseRepository;
use App\Helpers\QueryFilterHelper;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserRepository extends BaseRepository implements UserInterface
{
    public function __construct(User $user)
    {
        $this->model = $user;
    }

    public function getUser()
    {
        return User::with('profile')
            ->findOrFail(auth()->id());
    }

    // Get All User
    public function getAll(int $perPage = 10, $filters = [])
    {
        $query = $this->model->with(['roles', 'profile']);

        if (isset($filters['role'])) {
            $query->whereHas('roles', function ($q) use ($filters) {
                $q->where('name', $filters['role']);
            });
        }
   if (isset($filters['status'])) {
            $premium = $filters['status'] == 'premium' ? 1 : 0;
            $query->whereHas('profile', fn($q) =>
                $q->where('is_premium', $premium)
            );
        }

        $searchColumns = [
            'profile.name',
        ];
        QueryFilterHelper::applyFilters($query, $filters, $searchColumns);
        QueryFilterHelper::applySorting($query, $filters);

        return $query->paginate($perPage);
    }

    // get all student role school
    public function getStudent(int $perPage = 10, array $filters = [])
    {
        $query = $this->model->with(['roles', 'profile'])
            ->whereHas('roles', function ($q) {
                $q->where('name', 'student');
            });

        if (! empty($filters['status'])) {
            $premium = $filters['status'] == 'premium' ? 1 : 0;
            $query->whereHas('profile', fn($q) =>
                $q->where('is_premium', $premium)
            );
        }

        $searchColumn = ['profile.name'];

        QueryFilterHelper::applyFilters($query, $filters, $searchColumn);
        QueryFilterHelper::applySorting($query, $filters);

        return $query->paginate($perPage);
    }

    // get all teacher role school
    public function getTeacher(int $perPage = 10, array $filters = [])
    {

        $query = $this->model->with(['roles', 'profile'])
            ->whereHas('roles', function ($q) {
                $q->where('name', 'teacher');
            });

        if (! empty($filters['status'])) {
            $premium = $filters['status'] == 'premium' ? 1 : 0;
            $query->whereHas('profile', fn($q) =>
                $q->where('is_premium', $premium)
            );
        }
        $searchColumn = ['profile.name'];

        QueryFilterHelper::applyFilters($query, $filters, $searchColumn);
        QueryFilterHelper::applySorting($query, $filters);

        return $query->paginate($perPage);
    }

    //Detail Student Role Admin
    public function getStudentById($id)
    {
        return $this->model->query()
            ->with([
                'roles',
                'profile' => function ($q) {
                    $q->withCount([
                        'lessonStudent',
                        'assignmentsStudent',
                    ]);
                },
            ])
            ->findOrFail($id);
    }

    // Detail Teacher Role Admin
    public function getTeacherById($id)
    {
        $teacher = $this->model->with([
            'profile' => function ($q) {
                $q->withCount([
                    'journals',
                    'classrooms',
                    'assignmentsStudent',
                ]);
            },
            'profile.classrooms.students',
        ])->findOrFail($id);

        $teacher->total_students = $teacher->profile->classrooms
            ->flatMap(fn($class) => $class->students)
            ->unique('student_id')
            ->count();

        return $teacher;
    }

    // detailTeacher role school
    public function detailTeacher(string $id)
    {
        return $this->model->findOrFail($id);
    }

    // detailStudent role school
    public function detailStudents(string $id)
    {
        return $this->model->findOrFail($id);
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
     * Update user
     *
     * @param mixed $id
     * @param array $data
     * @return mixed
     */
    public function updatePassword(mixed $id, array $data): mixed
    {
        return $this->model->find($id)->update(['password' => bcrypt($data['new_password'])]);
    }

    /**
     * Update user
     *
     * @param mixed $id
     * @param array $data
     * @return mixed
     */
    public function update(mixed $id, array $data): mixed
    {
        return $this->model->find($id)->update($data);
    }

    /**
     * Delete user
     *
     * @param mixed $id
     * @return mixed
     */
    public function delete(mixed $id): mixed
    {
        return $this->model->find($id)->delete();
    }

    /**
     * get detail user
     *
     * @param mixed $id
     * @return mixed
     */
    public function show(mixed $id): mixed
    {
        return $this->model->with('profile')->find($id);
    }

    public function customQuery(Request $request): mixed
    {
        return $this->model->query()
            ->with(["profile" => function ($query) {
                $query->with('classrooms', 'lessons');
            }, "roles"])
            ->selectRaw('
            users.*,
            IF(profiles.is_premium = 1 AND profiles.premium_expired_at > NOW(), true, false) AS user_premium,
            profiles.name
        ')
            ->leftJoin('profiles', 'users.id', '=', 'profiles.user_id')
            ->when(count($request->all()) > 0, function ($query) use ($request) {
                $count_role = 0;
                try {
                    $count_role = count($request->role);
                } catch (\Throwable $th) {
                    $check_role = ['admin', 'teacher', 'school', 'student'];
                    if (in_array($request->role, $check_role)) {
                        $request->merge(["role" => [$request->role]]);
                        $count_role = 1;
                    }
                }

                if ($count_role > 0) {
                    $query->whereHas("roles", function ($q) use ($request) {
                        $q->whereIn("name", $request->role);
                    });
                }

                if ($request->code) {
                    $query->whereHas('profile', function ($q) use ($request) {
                        $q->where('related_code', $request->code);
                    });
                }

                if ($request->classrrom_id) {
                    $query->whereRelation('profile.classroom', 'id', $request->classroom_id);
                }

                if ($request->teacher_id) {
                    $query->whereRelation('profile', 'id', $request->teacher_id);
                }
            });
    }

    public function getWhere(array $data): mixed
    {
        return $this->model->query()
            ->with('profile')
            ->when(count($data) > 0, function ($query) use ($data) {
                foreach ($data as $index => $value) {
                    $query->where($index, $value);
                }
            })
            ->first();
    }

    public function getWhereData(array $data): mixed
    {
        return $this->model->query()
            ->when(count($data) > 0, function ($query) use ($data) {
                foreach ($data as $index => $value) {
                    $query->where($index, $value);
                }
            })
            ->get();
    }

    // mencari user berdasarkan phone_number
    public function findByPhone(string $phone): ?User
    {
        return User::where('phone_number', $phone)->first();
    }

    public function verifyAndDelete(string $password): bool
    {
        $user = Auth::user();

        if (! $user) {
            return false;
        }

        if (! Hash::check($password, $user->password)) {
            return false;
        }

        return $user->delete();
    }

    // menandai bahwa user sudah verifikasi nomor telepon
    public function markPhoneAsVerified(string $userId): bool
    {
        return $this->model->where('id', $userId)
            ->update(['is_phone_verified' => true]);
    }

    //Cek apakah nomor telepon ada (untuk forgot password)
    public function checkPhoneExists(string $phone): bool
    {
        return $this->model->where('phone_number', $phone)->exists();
    }

    // Cari user berdasarkan ID atau nomor telepon
    public function findByIdOrPhone(string $value): ?User
    {
        return $this->model
            ->where('id', $value)
            ->orWhere('phone_number', $value)
            ->first();
    }

    // Update password berdasarkan nomor telepon (forgot password)
    public function updatePasswordByPhone(?string $phone, string $newPassword): bool
    {
        return $this->model
            ->where('phone_number', $phone)
            ->update([
                'password' => bcrypt($newPassword),
            ]);
    }

}
