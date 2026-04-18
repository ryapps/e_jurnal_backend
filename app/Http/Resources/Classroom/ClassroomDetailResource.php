<?php

namespace App\Http\Resources\Classroom;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Classroom\StudentResource;
use App\Http\Resources\Classroom\AssignmentResource;
use App\Http\Resources\Classroom\JournalResource;

class ClassroomDetailResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'   => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'limit' => $this->limit,
            'is_locked' => $this->is_locked,

            'total_students' => $this->students_count ?? $this->students->count(),
            'total_assignments' => $this->assignments_count ?? $this->assignments->count(),
            'total_journals' => $this->journals_count ?? $this->journals->count(),

            'background' => [
                'id' => $this->background?->id,
                'name' => $this->background?->name,
                'image' => $this->background?->image,
            ],

            'teacher' => [
                'id' => $this->profile?->id,
                'name' => $this->profile?->name,
            ],

            // data paginate tab
            'students' => StudentResource::collection($this->whenLoaded('students')),
            'assignments' => AssignmentResource::collection($this->whenLoaded('assignments')),
            'journals' => JournalResource::collection($this->whenLoaded('journals')),

            'created_at' => (string) $this->created_at,
            'updated_at' => (string) $this->updated_at,
        ];
    }
}
