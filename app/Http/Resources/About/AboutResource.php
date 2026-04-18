<?php

namespace App\Http\Resources\About;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Section\SectionResource;

class AboutResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                      => $this->id,
            'section'                 => new SectionResource($this->whenLoaded('section')),
            'description_about_us'    => $this->description_about_us,
            'image_about_us'          => $this->image_about_us ? asset('storage/' . $this->image_about_us) : null,
            'description_story_us'    => $this->description_story_us,
            'image_story_us'          => $this->image_story_us ? asset('storage/' . $this->image_story_us) : null,
            'description_achievement' => $this->description_achievement,
            'created_at'              => $this->created_at?->toDateTimeString(),
            'updated_at'              => $this->updated_at?->toDateTimeString(),
        ];
    }
}
