<?php

namespace App\Http\Resources\Classroom;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class DetailAssignmentResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'          => $this->id,
            'title'       => $this->name,
            'description' => $this->description,
            'created_at'  => $this->created_at ? Carbon::parse($this->created_at)->format('d F Y'): null,
            'students' => $this->studentAssignments->getCollection()->map(function ($studentAssignment) {
                return [
                    'id_profile'      => $studentAssignment->studentProfile?->id,
                    'id'              => $studentAssignment->id,
                    'name'            => $studentAssignment->studentProfile?->name,
                    'identity_number' => $studentAssignment->studentProfile?->identity_number,
                    'submitted_at'    => $studentAssignment->updated_at? Carbon::parse($studentAssignment->updated_at)->format('d F Y') : null,
                    'score'           => $studentAssignment->mark,
                    'status'          => $studentAssignment->status,
                    'email' => $studentAssignment->studentProfile?->user?->email,
                ];
            }),

            // Tambahkan meta pagination
            'pagination' => [
                'current_page' => $this->studentAssignments->currentPage(),
                'last_page'    => $this->studentAssignments->lastPage(),
                'per_page'     => $this->studentAssignments->perPage(),
                'total'        => $this->studentAssignments->total(),
            ],
        ];
    }
}
