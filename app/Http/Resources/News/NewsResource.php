<?php

namespace App\Http\Resources\News;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\Category\CategoryResource;

class NewsResource extends JsonResource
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
            'category_id'  => $this->category_id,
            'category'     => new CategoryResource($this->whenLoaded('category')),
            'title'        => $this->title,
            'slug'         => $this->slug,
            'thumbnail'    => $this->thumbnail ? asset('storage/' . $this->thumbnail) : null,
            'hashtags'     => $this->hashtags,
            'content'      => $this->content,
            'is_published' => $this->is_published,
            'views'        => $this->views,
            'created_at'   => $this->created_at?->toDateTimeString(),
            'updated_at'   => $this->updated_at?->toDateTimeString(),
        ];
    }
}
