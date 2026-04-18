<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LessonStudentDetailResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'      => $this->id,
            'student' => [
                'profile_id' => $this->student->id,
                'name'       => $this->student->name,
                'email'      => $this->student->user?->email,
                'gender'     => $this->student->gender,
                'address'    => $this->student->address,
            ],
        ];
    }
}
