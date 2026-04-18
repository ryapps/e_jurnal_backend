<?php

namespace App\Http\Resources\Classroom;

use Illuminate\Http\Resources\Json\JsonResource;

class ClassroomResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'                => $this->id,
            'name'              => $this->name,
            'limit'             => $this->limit,
            'is_locked'         => $this->is_locked,
            'total_students'    => $this->students_count ?? $this->students->count(),
            'total_assignments' => $this->assignments_count ?? $this->assignments->count(),
            'total_journals'    => $this->journals_count ?? $this->journals->count(),
            'total_lessons'    => $this->lessons_count ?? $this->lessons->count(),

            'background' => $this->whenLoaded('background', function () {
                return [
                    'id'    => $this->background?->id,
                    'name'  => $this->background?->name,
                    'image' => $this->background?->image ? asset('storage/' . $this->background?->image) : null,
                ];
            }),

            'teacher' => $this->whenLoaded('profile', function () {
                return [
                    'id'   => $this->profile?->id,
                    'name' => $this->profile?->name,
                ];
            }),

            'created_at' => (string) $this->created_at,
            'updated_at' => (string) $this->updated_at,
        ];
    }
}
