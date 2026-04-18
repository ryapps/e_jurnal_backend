<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\AuthInterface;
use App\Helpers\GenerateCodeHelper;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\Auth\ProfileResource;
use App\Http\Resources\Auth\UserResource;
use App\Http\Resources\DefaultResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use App\Helpers\ResponseHelper;
use App\Http\Requests\Auth\LoginAdminRequest;
use Illuminate\Support\Facades\Hash;

class AuthRepository extends BaseRepository implements AuthInterface
{
    public function __construct(User $model)
    {
        $this->model = $model;
    }

    /**
     * Handle a login request to the application.
     *
     * @param \App\Http\Requests\Auth\LoginRequest $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function loginTeacher(LoginRequest $request): JsonResponse
    {
        $credentials = $request->validated();

        // ubah dari pencarian email ke phone_number
        $user = $this->model->with('roles', 'profile')
            ->where('phone_number', $credentials['phone_number'])
            ->first();

        if (!$user) {
            // ubah pesan error
            return ResponseHelper::error(null, 'Nomor telepon tidak terdaftar', 404);
        }

        $roles = $user->roles->pluck('name')->toArray();
        if (!in_array('teacher', $roles) && !in_array('school', $roles) && !in_array('admin', $roles)) {
            return ResponseHelper::error(null, 'Akun tidak memiliki akses', 403);
        }

        // cek apakah user sudah verifikasi nomor telepon
        if (!$user->is_phone_verified) {
            return ResponseHelper::error(['otp_required' => true], 'Anda harus verifikasi OTP terlebih dahulu', 403);
        }

        // ubah attempt agar pakai phone_number
        if (!Hash::check($credentials['password'], $user->password)) {
            return ResponseHelper::error(null, 'Password salah', 401);
        }

        auth()->login($user);

        $token = $user->createToken('authToken')->plainTextToken;
        $user->token = $token;

        return ResponseHelper::success(
            new UserResource($user),
            'Login berhasil',
            200
        );
    }

    public function loginStudent(LoginRequest $request): JsonResponse
    {
        $credentials = $request->validated();

        // ubah pencarian email ke phone_number
        $user = $this->model->with('roles', 'profile')
            ->where('phone_number', $credentials['phone_number'])
            ->first();

        if (!$user) {
            // ubah pesan error
            return ResponseHelper::error(null, 'Nomor telepon tidak terdaftar', 404);
        }

        if (!$user->roles->pluck('name')->contains('student')) {
            return ResponseHelper::error(null, 'Akun tidak memiliki akses', 403);
        }

        // cek apakah user sudah verifikasi nomor telepon
        if (!$user->is_phone_verified) {
            return ResponseHelper::error(['otp_required' => true], 'Anda harus verifikasi OTP terlebih dahulu', 403);
        }

        // attempt pakai phone_number
        if (!auth()->attempt($credentials)) {
            return ResponseHelper::error(null, 'Password salah', 401);
        }

        $token = $user->createToken('authToken')->plainTextToken;
        $user->load('profile');
        $user->token = $token;

        return ResponseHelper::success(
            new UserResource($user),
            'Login berhasil',
            200
        );
    }

    public function loginWeb(LoginAdminRequest $request): JsonResponse
    {
        $credentials = $request->validated();

        $user = $this->model->with('roles', 'profile')->where('email', $credentials['email'])->first();

        if (!$user) {
            return ResponseHelper::error(null, 'Email tidak terdaftar', 404);
        }

        if (!$user->roles->pluck('name')->contains('admin')) {
            return ResponseHelper::error(null, 'Akun tidak memiliki akses', 403);
        }

        if (!auth()->attempt($credentials)) {
            return ResponseHelper::error(null, 'Password salah', 401);
        }

        $token = $user->createToken('authToken')->plainTextToken;
        $user->token = $token;

        return ResponseHelper::success(
            new UserResource($user),
            'Login berhasil',
            200
        );
    }

    /**
     * Handle a profile request to the application.
     *
     * @param \App\Http\Requests\Auth\RegisterRequest $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
        public function registerSchool(RegisterRequest $request): mixed
    {
        $data = $request->validated();
        $data['is_register'] = 1;
        
            $user = $this->model->create([
                // menambahkan phone_number
                'email' => $data['email'] ?? null,
                'phone_number' => $data['phone_number'],
                'password' => bcrypt($data['password']),
            ]);

            unset($data["email"], $data["password"], $data["confirm_password"], $data["phone_number"]);
            $data['user_id'] = $user->id;
            $data['code'] = GenerateCodeHelper::generateCode(5);;
            $data['identity_number'] = $data['identity_number'] ?? '0';

            $user->profile()->create($data);

            $user->assignRole('school');
            return $user;
    }

    /**
     * Handle a profile request to the application.
     *
     * @param \App\Http\Requests\Auth\RegisterRequest $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function registerTeacher(RegisterRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['is_register'] = 1;

        // menambahkan phone_number saat create user
        $user = $this->model->create([
            'email' => $data['email'] ?? null,
            'phone_number' => $data['phone_number'],
            'password' => bcrypt($data['password']),
        ]);

        unset($data["email"], $data["password"], $data["confirm_password"], $data["phone_number"]);
        $data['user_id'] = $user->id;
        $data['identity_number'] = $data['identity_number'] ?? '0';

        $profile = $user->profile()->create($data);
        $user->assignRole('teacher');

        return (DefaultResource::make([
            'code' => 200,
            'message' => 'Berhasil mendaftarkan pengguna',
            'profile' => $profile
        ]))->response()->setStatusCode(200);
    }

    public function registerStudent(RegisterRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['is_register'] = 1;

        // menambahkan phone_number saat create user
        $user = $this->model->create([
            'email' => $data['email'] ?? null,
            'phone_number' => $data['phone_number'],
            'password' => bcrypt($data['password']),
        ]);

        unset($data["email"], $data["password"], $data["confirm_password"], $data["phone_number"]);
        $data['user_id'] = $user->id;
        $data['identity_number'] = $data['identity_number'] ?? '0';

        $profile = $user->profile()->create($data);
        $user->assignRole('student');

        return (DefaultResource::make([
            'code' => 200,
            'message' => 'Berhasil mendaftarkan pengguna',
            'profile' => $profile
        ]))->response()->setStatusCode(200);
    }

    /**
     * Handle a profile request to the application.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout(): JsonResponse
    {
        auth()->user()->tokens()->delete();

        return (DefaultResource::make(['code' => 200, 'message' => 'Successfully logged out']))
            ->response()->setStatusCode(200);
    }

    /**
     * Handle a profile request to the application.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getUser(): JsonResponse
    {
        $profile = auth()->user()->profile;
        // menambahkan phone_number ke response profile
        $profile['email'] = auth()->user()->email;
        $profile['phone_number'] = auth()->user()->phone_number;

        return (ProfileResource::make($profile)->response())->setStatusCode(200);
    }

    private function generateCode($length = 6)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $randomString = '';

        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, strlen($characters) - 1)];
        }

        return $randomString;
    }

    public function checkEmail(string $email): mixed
    {
        return $this->model->with('profile')->where('email', $email)->first();
    }

    // Logout for web
    public function webLogout(): bool
    {
        auth()->user()->currentAccessToken()->delete();
        return true;
    }

    // Get reset password token request to the application
    public function getResetPasswordToken(string $token)
    {
        return DB::table('password_resets')
            ->where('token', $token)
            ->where('expired_at', '>', now())
            ->first();
    }

    //Login school with email
    public function loginSchoolWithEmail(array $credentials)
    {
        $user = $this->model->with('roles', 'profile')
            ->where('email', $credentials['email'])
            ->first();

        if (!$user) {
            throw new \Exception('Email tidak terdaftar', 404);
        }

        if (!$user->roles->pluck('name')->contains('school')) {
            throw new \Exception('Akun tidak memiliki akses', 403);
        }

        if (!auth()->attempt($credentials)) {
            throw new \Exception('Password salah', 401);
        }

        $token = $user->createToken('authToken')->plainTextToken;
        $user->token = $token;

        return $user;
    }

    //Cek apakah nomor telepon terdaftar (untuk forgot password)
    public function checkPhoneExists(string $phone): bool
    {
        return $this->model->where('phone_number', $phone)->exists();
    }

    // Mendapatkan user berdasarkan nomor telepon
    public function getUserByPhone(string $phone): ?User
    {
        return $this->model->where('phone_number', $phone)->first();
    }

    // Update password menggunakan nomor telepon (forgot password)
    public function resetPasswordByPhone(string $phone, string $newPassword): bool
    {
        return $this->model
            ->where('phone_number', $phone)
            ->update([
                'password' => bcrypt($newPassword)
            ]);
    }
}
