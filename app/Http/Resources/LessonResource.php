<?php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LessonResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $profile = $request->user()->profile;
        return [
            'classroom'         => [
                'id'         => $this->classroom?->id,
                'name'       => $this->classroom?->name,
                'created_at' => $this->classroom?->created_at,
                'updated_at' => $this->classroom?->updated_at,
            ],
            'id'                => $this->id,
            'name'              => $this->name,
            'code'              => $profile?->is_premium
                ? $this->code
                : '******',
            'limit'             => $this->limit,
            'total_students'    => $this->students_count ?? $this->students->count(),
            'total_assignments' => $this->assignments_count ?? $this->assignments->count(),
            'background'        => BackgroundResource::make($this->background),
            'created_at'        => $this->created_at,
            'updated_at'        => $this->updated_at,
        ];
    }
}
