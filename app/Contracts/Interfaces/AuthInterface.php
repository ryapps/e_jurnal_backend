<?php

namespace App\Contracts\Interfaces;

use App\Contracts\Interfaces\Auth\GetuserInterface;
use App\Contracts\Interfaces\Auth\LoginInterface;
use App\Contracts\Interfaces\Auth\LogoutInterface;
use App\Contracts\Interfaces\Auth\RegisterInterface;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\Auth\LoginAdminRequest;

interface AuthInterface extends LogoutInterface, GetuserInterface
{
    public function loginTeacher(LoginRequest $request): JsonResponse;
    public function loginWeb(LoginAdminRequest $request);
    public function registerTeacher(RegisterRequest $request): JsonResponse;
    public function registerStudent(RegisterRequest $request): JsonResponse;
    public function registerSchool(RegisterRequest $request): mixed;
    public function checkEmail(string $email): mixed;
    public function loginStudent(LoginRequest $request): JsonResponse;
    public function webLogout(): bool;
    public function getResetPasswordToken(string $token);
    public function loginSchoolWithEmail(array $credentials);
}
