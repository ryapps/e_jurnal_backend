<?php
namespace App\Http\Resources\StudentRole;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentRoleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'      => $this->id,
            'name'    => $this->profile?->name,
            'role'    => $this->roles->pluck('name'),
            'profile' => [
                'premium_expired_at'=> $this->profile?->premium_expired_at,
                'is_premium'=> $this->profile?->is_premium,
                'create_at' => $this->profile?->created_at,
                'update_at' => $this->profile?->updated_at
            ],
        ];
    }
}
