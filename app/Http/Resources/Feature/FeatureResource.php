<?php

namespace App\Http\Resources\Feature;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Application\ApplicationResource;

class FeatureResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                    => $this->id,
            'application'           => new ApplicationResource($this->whenLoaded('application')),
            'name'                  => $this->name,
            'slug'                  => $this->slug,
            'description'           => $this->description,
            'feature_image'         => $this->feature_image ? asset('storage/' . $this->feature_image) : null,
            'icon_image'            => $this->icon_image ? asset('storage/' . $this->icon_image) : null,
            'color_gradient_start'  => $this->color_gradient_start,
            'color_gradient_end'    => $this->color_gradient_end,
            'created_at'            => $this->created_at?->toDateTimeString(),
            'updated_at'            => $this->updated_at?->toDateTimeString(),
            'deleted_at'            => $this->deleted_at?->toDateTimeString(),
        ];
    }
}
