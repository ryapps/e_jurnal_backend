<?php

namespace App\Contracts\Interfaces;

interface OtpInterface
{
    public function deleteOldOtp(string $userId): void;
    public function createOtp(string $userId, string $otp, int $minutes): void;
    public function getOtpRecord(string $userId, string $otp): ?\stdClass;
    public function updateToken(string $userId, string $token, int $minutes): void;
}
