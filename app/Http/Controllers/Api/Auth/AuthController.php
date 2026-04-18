<?php

namespace App\Http\Controllers\Api\Auth;

use App\Contracts\Interfaces\AuthInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\User\ForgotPasswordRequest;
use App\Http\Resources\DefaultResource;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\Auth\LoginAdminRequest;
use App\Helpers\ResponseHelper;

class AuthController extends Controller
{
    private AuthInterface $auth;
    private UserService $userService;

    public function __construct(AuthInterface $auth, UserService $userService)
    {
        $this->auth = $auth;
        $this->userService = $userService;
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
        return $this->auth->loginTeacher($request);
    }

    /**
     * Handle a login request to the application.
     *
     * @param \App\Http\Requests\Auth\LoginRequest $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function loginStudent(LoginRequest $request): JsonResponse
    {
        return $this->auth->loginStudent($request);
    }

    /**
     * Handle a login request to the application.
     *
     * @param \App\Http\Requests\Auth\LoginRequest $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function loginWeb(LoginAdminRequest $request)
    {
        return $this->auth->loginWeb($request);
    }

    /**
     * Handle a register request to the application.
     *
     * @param \App\Http\Requests\Auth\RegisterRequest $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function registerTeacher(RegisterRequest $request): JsonResponse|RedirectResponse
    {
        if ($request->type == "school") {
            return $this->auth->registerSchool($request);
        } else return $this->auth->registerTeacher($request);
    }

    public function registerStudent(RegisterRequest $request): JsonResponse|RedirectResponse
    {
        return $this->auth->registerStudent($request);
    }

     public function registerSchool(RegisterRequest $request)
    {
        DB::beginTransaction();
        try {
            $user = $this->auth->registerSchool($request);
            DB::commit();
            return ResponseHelper::success($user, 'Register Berhasil', 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(null, $th->getMessage(), 400);
        }
    }

    /**
     * Handle a profile request to the application.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function profile(): JsonResponse
    {
        return $this->auth->getUser();
    }

    /**
     * Handle a logout request to the application.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout(): JsonResponse
    {
        try {
            $this->auth->webLogout();
            return ResponseHelper::success(null, 'Berhasil logout');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal logout: ' . $th->getMessage(), 400);
        }
    }

    /**
     * Handle a forgot password request to the application mobile.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function forgotPasswordMobile(ForgotPasswordRequest $request): JsonResponse
    {
        $check_email = $this->auth->checkEmail($request->email);
        if (!$check_email) {
            return (DefaultResource::make(['code' => 404, 'message' => 'Email tidak terdaftar, silahkan check ulang!']))->response()->setStatusCode(404);
        }

        return $this->userService->handleSendEmail($check_email, 'mobile');
    }
    /**
     * Handle a forgot password request to the application.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function forgotPasswordWeb(Request $request): RedirectResponse
    {
        if (!$request->email) return redirect()->back()->with('error', 'Email harus diisi!');

        $check_email = $this->auth->checkEmail($request->email);
        if (!$check_email) {
            return redirect()->back()->with('error', 'Email tidak terdaftar, silahkan check ulang!');
        }

        return $this->userService->handleSendEmail($check_email);
    }

    // Handle a get reset password token request to the application
    public function viewForgotPassword(string $token): JsonResponse
    {
        try {
            $check = $this->auth->getResetPasswordToken($token);

            if (!$check) {
                return ResponseHelper::error('Token tidak valid atau kadaluarsa', 404);
            }

            return ResponseHelper::success($check, 'Token valid');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal memproses token: ' . $th->getMessage(), 400);
        }
    }

    //login school with email
    public function loginSchoolEmail(LoginAdminRequest $request)
    {
        try {
            $user = $this->auth->loginSchoolWithEmail($request->validated());

            return ResponseHelper::success(
                $user,
                'Login berhasil',
                200
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(
                null,
                $th->getMessage(), 400
            );
        }
    }
}
