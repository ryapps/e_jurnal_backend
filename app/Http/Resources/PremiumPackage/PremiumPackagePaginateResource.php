<?php

namespace App\Http\Resources\PremiumPackage;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class PremiumPackagePaginateResource extends ResourceCollection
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
            'data'     => PremiumPackageResource::collection($this->collection),
        ];
    }
}
