<?php

namespace App\Http\Resources\Team;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class TeamPaginateResource extends ResourceCollection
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
            'data'     => TeamResource::collection($this->collection),
            'paginate' => $this->paginate,
        ];
    }
}
