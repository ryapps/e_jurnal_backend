<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentAssignmentListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'status' => $this->status,
            'mark'   => $this->mark,

            'assignment' => [
                'id'    => $this->assignment->id,
                'name' => $this->assignment->name,
                'description'  => $this->assignment->description,
            ],

            'lesson' => [
                'id'   => $this->assignment->lesson->id,
                'name' => $this->assignment->lesson->name,
            ],

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
