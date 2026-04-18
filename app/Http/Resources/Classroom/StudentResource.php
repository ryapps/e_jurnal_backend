<?php

namespace App\Http\Resources\Classroom;

use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'    => $this->profile->user->id,
            'name'  => $this->profile?->name,
            'nisn'  => $this->profile?->identity_number,
            'photo' => $this->profile?->photo
                ? asset('storage/'.$this->profile->photo)
                : null,
        ];
    }
}
