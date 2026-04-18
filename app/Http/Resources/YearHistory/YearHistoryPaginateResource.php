<?php

namespace App\Http\Resources\YearHistory;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class YearHistoryPaginateResource extends ResourceCollection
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
            'data' => YearHistoryResource::collection($this->collection),
            'paginate' => $this->paginate,
        ];
    }
}
