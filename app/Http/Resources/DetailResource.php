<?php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                 => $this->id,
            'name'               => $this->profile?->name,
            'email'              => $this->email,
            'roles'              => $this->roles?->pluck('name') ?? [],
            'birthdate'          => $this->profile?->birthdate,
            'gender'             => $this->profile?->gender,
            'address'            => $this->profile?->address,
            'identity_number'    => $this->profile?->identity_number,
            'premium_expired_at' => $this->profile?->premium_expired_at,
        ];
    }
}
