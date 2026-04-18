<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClassroomResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'name'              => $this->name,
            'background_id'     => $this->background_id,
            'profile_id'        => $this->profile_id,
            'code'              => $this->code,
            'limit'             => $this->limit,
            'total_assignments' => $this->total_assignments ?? 0,
            'total_students'     => $this->total_students ?? 0,
            'created_at'        => $this->created_at,
            'updated_at'        => $this->updated_at,
        ];
        return parent::toArray($request);
    }
}
