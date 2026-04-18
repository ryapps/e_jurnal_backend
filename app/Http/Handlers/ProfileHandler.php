<?php
namespace App\Http\Handlers;

use App\Contracts\Repositories\User\ProfileRepository;
use App\Contracts\Repositories\User\UserRepository;
use App\Helpers\UploadHelper;
use App\Models\Profile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;

class ProfileHandler
{
    protected ProfileRepository $profileRepository;
    protected UserRepository $userRepository;

    public function __construct(ProfileRepository $profileRepository, UserRepository $userRepository)
    {
        $this->profileRepository = $profileRepository;
        $this->userRepository    = $userRepository;
    }

    public function handleUpdate(array $data): Profile
    {

        $user    = auth()->user();
        $profile = $user->profile;

        if (array_key_exists('photo', $data) && empty($data['photo'])) {
            UploadHelper::deleteFile($profile->photo);
            $data['photo'] = null; 
        }

        $userData = [];

        if (isset($data['email'])) {
            $userData['email'] = $data['email'];
        }

        if (isset($data['phone_number'])) {
            $userData['phone_number'] = $data['phone_number'];
        }

        if (! empty($userData)) {
            $user->update($userData);
        }

        unset($data['email'], $data['phone_number'], $data['role']);

        if (isset($data['photo']) && $data['photo'] instanceof UploadedFile) {
            UploadHelper::deleteFile($profile->photo);
            $data['photo'] = UploadHelper::uploadImage($data['photo'], 'profiles');
        }

        $this->profileRepository->update($profile->id, $data);

        return $profile->fresh(['user', 'user.roles']);
    }
    

    public function handleUpdatePassword(array $data)
    {
        $user = auth()->user();

        if (! Hash::check($data['password'], $user->password)) {
            throw new \Exception("Password lama salah");
        }

        return $this->userRepository->update($user->id, [
            'password' => Hash::make($data['new_password']),
        ]);
    }
}
