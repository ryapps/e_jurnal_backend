<?php

namespace App\Services;

use App\Contracts\Interfaces\OtpInterface;
use App\Contracts\Interfaces\User\UserInterface;
use App\Services\WhatsappService;
use Illuminate\Support\Str;
use Carbon\Carbon;

class OtpService
{
    protected OtpInterface $otpRepository;
    protected UserInterface $userRepository;

    public function __construct(
        OtpInterface $otpRepository,
        UserInterface $userRepository
    ) {
        $this->otpRepository = $otpRepository;
        $this->userRepository = $userRepository;
    }

    //send otp via whatsapp
    public function sendOtp(string $phoneNumber): array
    {
        $user = $this->userRepository->findByPhone($phoneNumber);
        if (!$user) {
            return ['success' => false, 'message' => 'Nomor tidak ditemukan'];
        }

        $otp = rand(100000, 999999);

        // clear otp sebelumnya
        $this->otpRepository->deleteOldOtp($user->id);

        // simpan otp baru
        $this->otpRepository->createOtp($user->id, $otp, 5);

        // kirim via WA
        $target = preg_replace('/^0/', '62', $phoneNumber);
        $message = "Kode OTP kamu adalah *{$otp}*. Berlaku selama 5 menit.";

        app(WhatsappService::class)->sendMessage($target, $message);

        return ['success' => true, 'message' => 'OTP berhasil dikirim ke WhatsApp'];
    }

    // VERIFY OTP UNTUK LOGIN / VERIFIKASI NOMOR
    public function verifyLoginOtp(string $phoneNumber, string $otp): array
    {
        $user = $this->userRepository->findByPhone($phoneNumber);
        if (!$user) {
            return ['success' => false, 'message' => 'Nomor tidak ditemukan'];
        }

        $record = $this->otpRepository->getOtpRecord($user->id, $otp);
        if (!$record) {
            return ['success' => false, 'message' => 'OTP salah'];
        }

        if (Carbon::now()->greaterThan($record->expired_at)) {
            $this->otpRepository->deleteOldOtp($user->id);
            return ['success' => false, 'message' => 'OTP kadaluarsa'];
        }

        // tandai user sudah verifikasi nomor
        $this->userRepository->markPhoneAsVerified($user->id);

        // hapus otp setelah digunakan
        $this->otpRepository->deleteOldOtp($user->id);

        return [
            'success' => true,
            'message' => 'OTP berhasil diverifikasi.',
        ];
    }

    // VERIFY OTP UNTUK RESET PASSWORD
    public function verifyResetOtp(string $phoneNumber, string $otp): array
    {
        $user = $this->userRepository->findByPhone($phoneNumber);
        if (!$user) {
            return ['success' => false, 'message' => 'Nomor tidak ditemukan'];
        }

        $record = $this->otpRepository->getOtpRecord($user->id, $otp);
        if (!$record) {
            return ['success' => false, 'message' => 'OTP salah'];
        }

        if (Carbon::now()->greaterThan($record->expired_at)) {
            $this->otpRepository->deleteOldOtp($user->id);
            return ['success' => false, 'message' => 'OTP kadaluarsa'];
        }

        // generate token reset password
        $resetToken = Str::random(64);

        // update token OTP token reset password
        $this->otpRepository->updateToken($user->id, $resetToken, 10);

        return [
            'success'   => true,
            'message'   => 'OTP valid, lanjutkan reset password.',
            'reset_token' => $resetToken,
        ];
    }

    // RESET PASSWORD
    public function resetPassword(string $token, string $newPassword): array
    {
        $record = $this->otpRepository->findByToken($token);

        if (!$record) {
            return ['success' => false, 'message' => 'Token tidak valid'];
        }

        $user = $this->userRepository->findByIdOrPhone($record->user_id);

        if (!$user) {
            return ['success' => false, 'message' => 'User tidak ditemukan'];
        }

        $data = $this->userRepository->updatePasswordbyPhone(
            $user->phone_number,
            $newPassword
        );

        return ['success' => true, 'message' => 'Password berhasil direset!!!', "data" => $data];
    }
}
