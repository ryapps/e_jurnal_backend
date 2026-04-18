<?php

namespace App\Http\Resources\Classroom;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JournalDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'title'         => $this->title,
            'description'   => $this->description,
            'date'          => $this->date,
            'created_at'    => $this->created_at,

            'lesson' => [
                'id'   => $this->lesson->id ?? null,
                'name' => $this->lesson->name ?? null,
            ],

            'classroom' => [
                'id'   => $this->lesson->classroom->id ?? null,
                'name' => $this->lesson->classroom->name ?? null,
            ],

            'attendance' => [
                'data' => $this->attendances->map(function ($item) {
                    return [
                        'student_id'   => $item->profile->id ?? null,
                        'student_name' => $item->profile->name ?? null,
                        'nisn'         => $item->profile->identity_number ?? '-',
                        'status'       => $item->status,
                    ];
                }),

                'pagination' => [
                    'current_page' => $this->attendances->currentPage(),
                    'last_page'    => $this->attendances->lastPage(),
                    'per_page'     => $this->attendances->perPage(),
                    'total'        => $this->attendances->total(),
                ],
            ],
        ];
    }
}
