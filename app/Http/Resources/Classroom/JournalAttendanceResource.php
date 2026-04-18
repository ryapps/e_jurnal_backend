<?php

namespace App\Http\Resources\Classroom;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JournalAttendanceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'student' => [
                'id' => $this->studentProfile?->id,
                'name' => $this->studentProfile?->name,
                'identity_number' => $this->studentProfile?->identity_number,
            ],
            'status' => $this->status ?? 'present',
        ];
    }
}
