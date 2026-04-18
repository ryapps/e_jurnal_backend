<?php

namespace App\Http\Resources\Sponsor;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Section\SectionResource;

class SponsorResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'section'    => new SectionResource($this->whenLoaded('section')),
            'description'=> $this->description,

            'image'       => $this->whenLoaded('sponsorImage', function () {
                return $this->sponsorImage->map(function ($item) {
                    return [
                        'id'       => $item->id,
                        'image'    => $item->image ? asset('storage/' . $item->image) : null,
                    ];
                });
            }),
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}


