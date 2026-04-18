<?php

namespace App\Http\Resources\Section;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class SectionPaginateResource extends ResourceCollection
{
    protected array $paginate;

    public function __construct($resource, $paginate)
    {
        parent::__construct($resource);
        $this->paginate = $paginate;
    }

    public function toArray(Request $request)
    {
        return [
            'data' => SectionResource::collection($this->collection),
            'paginate' => $this->paginate,
        ];
    }
}
