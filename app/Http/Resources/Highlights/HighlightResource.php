<?php

namespace App\Http\Resources\Highlights;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Section\SectionResource;

class HighlightResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'section'           => new SectionResource($this->whenLoaded('section')),
            'is_main'           => (bool) $this->is_main,
            'title'             => $this->title,
            'slug'              => $this->slug,
            'description'       => $this->description,
            'icon'              => $this->icon ? asset('storage/' . $this->icon) : null,
            'point_title'       => $this->point_title,
            'point_description' => $this->point_description,
            'is_active'         => (bool) $this->is_active,
            'created_at'        => $this->created_at?->toDateTimeString(),
            'updated_at'        => $this->updated_at?->toDateTimeString(),
        ];
    }
}
