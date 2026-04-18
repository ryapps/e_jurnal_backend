<?php
namespace App\Http\Resources\Team;

use App\Http\Resources\Section\SectionResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeamResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'section'     => new SectionResource($this->whenLoaded('section')),
            'title'       => $this->title,
            'description' => $this->description,
            'items'       => $this->whenLoaded('teamPhotos', function () {
                return $this->teamPhotos->map(function ($item) {
                    return [
                        'id'       => $item->id,
                        'photo'    => $item->photo ? asset('storage/' . $item->photo) : null,
                        'position' => $item->position,
                    ];
                });
            }),
            'created_at'  => $this->created_at,
            'updated_at'  => $this->updated_at,
        ];
    }
}
