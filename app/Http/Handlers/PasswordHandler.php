<?php

namespace App\Http\Handlers;

use Illuminate\Support\Facades\Hash;
use App\Contracts\Repositories\User\UserRepository;

class PasswordHandler
{
    protected $repository;

    public function __construct(UserRepository $repository)
    {
        $this->repository = $repository;
    }

    public function handleUpdatePassword(array $data)
    {
        $user = auth()->user(); 

        if (! Hash::check($data['password'], $user->password)) {
            throw new \Exception("Password lama salah");
        }

        return $this->repository->update($user->id, [
            'password' => Hash::make($data['new_password']),
        ]);
    }
}
