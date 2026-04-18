<?php

namespace App\Http\Resources\LandingPageApps;

use Illuminate\Http\Resources\Json\ResourceCollection;

class LandingPageAppsPaginateResource extends ResourceCollection
{
    protected array $paginate;

    public function __construct($resource, array $paginate)
    {
        parent::__construct($resource);
        $this->paginate = $paginate;
    }

    public function toArray($request): array
    {
        return [
            'paginate' => $this->paginate,
            'data'     => $this->collection,
        ];
    }
}
