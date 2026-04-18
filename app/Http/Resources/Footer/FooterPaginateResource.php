<?php

namespace App\Http\Resources\Footer;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class FooterPaginateResource extends ResourceCollection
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
            'data' => FooterResource::collection($this->collection),
            'paginate' => $this->paginate,
        ];
    }
}
