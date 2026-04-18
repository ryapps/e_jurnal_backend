<?php

namespace App\Http\Resources\Testimonial;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Section\SectionResource;

class TestimonialResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'section'       => new SectionResource($this->whenLoaded('section')),
            'lead_in_text'  => $this->lead_in_text,
            'name'          => $this->name,
            'comment'       => $this->comment,
            'application'   => $this->application,
            'photo'         => $this->photo ? asset('storage/' . $this->photo) : null,
            'rating'        => $this->rating,
            'created_at'    => $this->created_at?->toDateTimeString(),
            'updated_at'    => $this->updated_at?->toDateTimeString(),
        ];
    }
}
