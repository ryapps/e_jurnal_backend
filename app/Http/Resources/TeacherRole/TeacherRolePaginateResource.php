<?php

namespace App\Http\Resources\TeacherRole;

use App\Http\Resources\UserRole\UserRoleResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class TeacherRolePaginateResource extends ResourceCollection
{
    protected array $paginate;

    public function __construct($resource, array $paginate)
    {
        parent::__construct($resource);
        $this->paginate = $paginate;
    }

    public function toArray(Request $request): array
    {
        return [
            'data' => TeacherRoleResource::collection($this->collection),
            'paginate' => $this->paginate,
        ];
    }
}
