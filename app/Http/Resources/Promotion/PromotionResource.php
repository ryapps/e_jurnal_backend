<?php

namespace App\Http\Resources\Promotion;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Section\SectionResource;

class PromotionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'section'       => new SectionResource($this->whenLoaded('section')),
            'title'         => $this->title,
            'slug'          => $this->slug,
            'subtitle'      => $this->subtitle,
            'button_label'  => $this->button_label,
            'button_link'   => $this->button_link,
            'active_users'  => $this->active_users,
            'app_users'     => $this->app_users,
            'app_rating'    => $this->app_rating,
            'created_at'    => $this->created_at?->toDateTimeString(),
            'updated_at'    => $this->updated_at?->toDateTimeString(),
        ];
    }
}
