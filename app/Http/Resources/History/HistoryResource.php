<?php

namespace App\Http\Resources\History;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Section\SectionResource;

class HistoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                           => $this->id,
            'section'                      => new SectionResource($this->whenLoaded('section')),
            'history_title'                => $this->history_title,
            'history_description'          => $this->history_description,
            'presentation_description'     => $this->presentation_description,
            'presentation_value'           => $this->presentation_value,
            'commitment_short_description' => $this->commitment_short_description,
            'commitment_long_description'  => $this->commitment_long_description,
            'created_at'                   => $this->created_at?->toDateTimeString(),
            'updated_at'                   => $this->updated_at?->toDateTimeString(),
        ];
    }
}
