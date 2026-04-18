<?php

namespace App\Http\Resources\News;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class NewsPaginateResource extends ResourceCollection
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
            'paginate' => $this->paginate,
            'data'     => NewsResource::collection($this->collection),
        ];
    }
}
