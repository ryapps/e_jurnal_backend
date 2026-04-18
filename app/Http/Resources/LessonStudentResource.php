<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LessonStudentResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'student'           => [
                'profile_id' => $this->student->id,
                'name'       => $this->student->name,
                'email'      => $this->student->user?->email,
            ],
        ];
    }
}
