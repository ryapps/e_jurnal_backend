<?php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeacherResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'name'              => $this->profile?->name,
            'role'              => $this->roles?->pluck('name') ?? [],
            'birthdate'         => $this->profile?->birthdate,
            'gender'            => $this->profile?->gender,
            'address'           => $this->profile?->address,
            'identity_number'   => $this->profile?->identity_number,
            'email'             => $this->email,
            'premium_expired_at'=> $this->profile?->premium_expired_at,

            'total_class'       => $this->profile?->classrooms_count ?? 0,
            'total_assignments' => $this->profile?->assignments_student_count ?? 0,
            'total_jurnal'      => $this->profile?->journals_count ?? 0,

            'total_students'    => $this->total_students ?? 0,
        ];
    }
}

