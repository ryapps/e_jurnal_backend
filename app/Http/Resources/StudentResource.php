<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->profile?->id,
            'name'              => $this->profile?->name,
            'role' => $this->roles?->pluck('name') ?? [],
            'birthdate'         => $this->profile?->birthdate,
            'gender'            => $this->profile?->gender,
            'address'           => $this->profile?->address,
            'identity_number'   => $this->profile?->identity_number,
            'email'             => $this->email,
            'premium_expired_at'=> $this->profile?->premium_expired_at,
            'total_lessons'     => $this->profile?->lessonStudent_count ?? 0,
            'total_assignments' => $this->profile?->assignmentsStudent_count ?? 0,
        ];
    }
}
