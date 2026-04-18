<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentAssignmentResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'         => $this->id,
            'mark'       => $this->mark,
            'status'     => $this->status,
            'created_at' => $this->created_at,

            'student' => [
                'profile_id' => $this->studentProfile?->id,
                'name'       => $this->studentProfile?->name,
                'email'      => $this->studentProfile?->user?->email,
            ],

            'links' => StudentAssignmentLinkResource::collection(
                $this->whenLoaded('links')
            ),
        ];
    }
}