<?php

namespace App\Services;

use App\Http\Requests\User\UpdateProfileRequest;
use App\Http\Resources\DefaultResource;
use App\Mail\SendingEmail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class UserService
{
    public function handleUpdateProfileWithPhoto(UpdateProfileRequest $request): array
    {
        $data = $request->validated();

        // Check if a new photo is uploaded
        if ($request->hasFile('photo')) {
            $newPhotoPath = $request->file('photo')->store('photo');

            // Delete the old photo if it exists
            $oldPhoto = optional(auth()->user()->profile)->photo;
            if ($oldPhoto && Storage::exists($oldPhoto)) {
                Storage::delete($oldPhoto);
            }

            // Update the photo path in data
            $data['photo'] = $newPhotoPath;
        }

        return $data;
    }

    public function handleSendEmail(mixed $data, ?string $type = 'web')
    {
        $token = $this->generateCode(32);

        DB::table('password_resets')->insert([
            "email" => $data?->email,
            "token" => $token,
            "user_id" => $data?->id,
            "expired_at" => Carbon::now()->addMinutes(15)
        ]);

        $url = route('reset-password', ['token' => $token]);

        try {
            Mail::to($data?->email)->send(new SendingEmail($data?->profile?->name ?? '', $url));
        } catch (\Exception $e) {
            \Log::error('Gagal mengirim link reset password ke email : ' . $e->getMessage());
            return (DefaultResource::make(['code' => 500, 'message' => 'Gagal mengirimkan email. Coba lagi nanti']));
        }

        if ($type == 'web') {
            return redirect()->route('login')->with('success', 'Berhasil mengirimkan link untuk reset password. Silahkan check di email anda');
        } else {
            return (DefaultResource::make(['code' => 200, 'message' => 'Berhasil mengirimkan link untuk reset password. Silahkan check di email anda']))->response()->setStatusCode(200);
        }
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
}
