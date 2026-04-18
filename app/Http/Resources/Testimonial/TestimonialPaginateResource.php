<?php

namespace App\Http\Resources\Testimonial;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class TestimonialPaginateResource extends ResourceCollection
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
            'data' => TestimonialResource::collection($this->collection),
            'paginate' => $this->paginate,
        ];
    }
}
