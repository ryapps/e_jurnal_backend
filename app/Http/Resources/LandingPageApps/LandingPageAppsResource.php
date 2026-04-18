<?php

namespace App\Http\Resources\LandingPageApps;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Application\ApplicationResource;
use App\Http\Resources\Section\SectionResource;

class LandingPageAppsResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'section'   => new SectionResource($this->whenLoaded('sections')),
            'application'   => new ApplicationResource($this->whenLoaded('application')),
            'lead_in_text'  => $this->lead_in_text,
            'created_at'    => $this->created_at?->toDateTimeString(),
            'updated_at'    => $this->updated_at?->toDateTimeString(),
        ];
    }
}
