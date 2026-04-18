<?php
namespace App\Http\Resources\UserRole;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserRoleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'      => $this->id,
            'name'    => $this->profile?->name,
            'email'   => $this->email,
            'role'    => $this->roles->pluck('name'),
            'profile' => [
                'indentity_number' => $this->profile?->identity_number,
                'birth_date'=> $this->profile?->birthdate,
                'gender' => $this->profile?->gender,
                'address'=> $this->profile?->address,
                'premium_expired_at'=> $this->profile?->premium_expired_at,
                'is_premium'=> $this->profile?->is_premium,
                'create_at' => $this->profile?->created_at,
                'update_at' => $this->profile?->updated_at
            ],
        ];
    }
}
