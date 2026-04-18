<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Requests\OtpRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Services\OtpService;
use Illuminate\Http\JsonResponse;

class OtpController extends Controller
{
    protected OtpService $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    // KIRIM OTP
    public function sendOtp(OtpRequest $request): JsonResponse
    {
        try {
            $result = $this->otpService->sendOtp($request->phone_number);

            return ResponseHelper::success(null, $result['message']);
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengirim OTP: ' . $th->getMessage());
        }
    }

    // VERIFIKASI OTP LOGIN atau RESET PASSWORD
    public function verifyOtp(OtpRequest $request): JsonResponse
    {
        try {
            $mode = $request->input('mode', 'login'); // default login

            if ($mode === 'reset') {
                // verifikasi OTP untuk reset password
                $result = $this->otpService->verifyResetOtp(
                    $request->phone_number,
                    $request->otp
                );

                return ResponseHelper::success($result, $result['message']);
            }

            // default: verifikasi untuk login / verifikasi nomor
            $result = $this->otpService->verifyLoginOtp(
                $request->phone_number,
                $request->otp
            );

            return ResponseHelper::success(null, $result['message']);

        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal verifikasi OTP: ' . $th->getMessage());
        }
    }

    // RESET PASSWORD
    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        try {
            $this->otpService->resetPassword(
                $request->token,
                $request->new_password,
            );

            return ResponseHelper::success(null, 'Password berhasil direset.');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal reset password: ' . $th->getMessage());
        }
    }
}
