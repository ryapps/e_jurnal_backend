<?php

namespace App\Http\Resources\Classroom;

use Illuminate\Http\Resources\Json\ResourceCollection;

class AssignmentCollection extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'data' => AssignmentResource::collection($this->collection),

            'pagination' => [
                'current_page' => $this->currentPage(),
                'last_page'    => $this->lastPage(),
                'per_page'     => $this->perPage(),
                'total'        => $this->total(),
            ],
        ];
    }
}
