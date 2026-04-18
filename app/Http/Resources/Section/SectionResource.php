<?php

namespace App\Http\Resources\Section;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Banner\BannerResource;
use App\Http\Resources\Application\ApplicationResource;
use App\Http\Resources\Footer\FooterResource;
use App\Http\Resources\About\AboutResource;
use App\Http\Resources\Team\TeamResource;
use App\Http\Resources\Sponsor\SponsorResource;
use App\Http\Resources\Faq\FaqResource;
use App\Http\Resources\Testimonial\TestimonialResource;

class SectionResource extends JsonResource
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
            'name'        => $this->name,
            'title'       => $this->title,
            'description' => $this->description,
            'slug'        => $this->slug,
            'created_at'  => $this->created_at?->toDateTimeString(),
            'updated_at'  => $this->updated_at?->toDateTimeString(),
            'banners'     => BannerResource::collection($this->whenLoaded('banners')),
            'applications'=> ApplicationResource::collection($this->whenLoaded('applications')),
            'footers'     => FooterResource::collection($this->whenLoaded('footers')),
            'abouts'      => AboutResource::collection($this->whenLoaded('abouts')),
            'sponsors'    => SponsorResource::collection($this->whenLoaded('sponsors')),
            'teams'       => TeamResource::collection($this->whenLoaded('teams')),
            'faqs'          => FaqResource::collection($this->whenLoaded('faqs')),
            'testimonials'  => TestimonialResource::collection($this->whenLoaded('testimonials')),
        ];
    }
}
