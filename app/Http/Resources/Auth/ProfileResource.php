<?php
namespace App\Http\Resources\Auth;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                    => $this->id,
            'user_id'               => $this->user_id,
            'name'                  => $this->name,
            'identity_number'       => $this->identity_number,
            'address'               => $this->address,
            'gender'               => $this->gender,
            'birthdate'             => $this->birthdate,
            'is_premium'            => $this->is_premium,
            'premium_expired_at'    => $this->premium_expired_at,
            'photo'    => $this->photo ? asset('storage/' . $this->photo) : null,
                'user' => [
                'email' => $this->user->email ?? null,
                'role'  => $this->user->roles->pluck('name')->first() ?? null,
                'phone_number'=> $this->user->phone_number ?? null,
            ],
        ];
    }
}
