<?php

namespace App\Http\Resources\Application;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Section\SectionResource;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\Banner\BannerResource;
use App\Http\Resources\Feature\FeatureResource;

class ApplicationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'lead_in_text' => $this->lead_in_text,
            'name'         => $this->name,
            'slug'         => $this->slug,
            'description'  => $this->description,
            'image'        => $this->image ? asset('storage/' . $this->image) : null,
            'button_text'  => $this->button_text,
            'button_link'  => $this->button_link,
            'text_color'   => $this->text_color,
            'color_gradient_start' => $this->color_gradient_start,
            'color_gradient_end'   => $this->color_gradient_end,
            'is_active'    => $this->is_active,
            'section'      => new SectionResource($this->whenLoaded('section')),
            'features'     => FeatureResource::collection($this->whenLoaded('features')),
            'created_at'   => $this->created_at?->toDateTimeString(),
            'updated_at'   => $this->updated_at?->toDateTimeString(),
        ];
    }
}
