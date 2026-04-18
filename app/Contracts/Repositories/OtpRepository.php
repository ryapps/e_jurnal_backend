<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\OtpInterface;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OtpRepository implements OtpInterface
{
    //menghapus otp yang ada/yang lama
    public function deleteOldOtp(string $userId): void
    {
        DB::table('password_resets')->where('user_id', $userId)->delete();
    }

    //membuat otp baru, disimpan di tabel password_resets
    public function createOtp(string $userId, string $otp, int $minutes): void
    {
        DB::table('password_resets')->insert([
            'user_id' => $userId,
            'token' => $otp,
            'expired_at' => Carbon::now()->addMinutes($minutes),
            'created_at' => Carbon::now(),
        ]);
    }

    // mengambil data otp dari tabel password_resets
    public function getOtpRecord(string $userId, string $otp): ?\stdClass
    {
        return DB::table('password_resets')
            ->where('user_id', $userId)
            ->where('token', $otp)
            ->where('expired_at', '>', Carbon::now())
            ->first();
    }

    // memperbarui token otp menjadi token reset password
    public function updateToken(string $userId, string $token, int $minutes): void
    {
        DB::table('password_resets')
            ->where('user_id', $userId)
            ->update([
                'token' => $token,
                'expired_at' => Carbon::now()->addMinutes($minutes),
            ]);
    }

    // mencari data berdasarkan token
    public function findByToken(string $token): ?\stdClass
    {
        return DB::table('password_resets')
            ->where('token', $token)
            ->first();
    }
}
