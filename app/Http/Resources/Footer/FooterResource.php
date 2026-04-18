<?php

namespace App\Http\Resources\Footer;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Section\SectionResource;

class FooterResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'section'     => new SectionResource($this->whenLoaded('section')),
            'logo'        => $this->logo ? asset('storage/' . $this->logo) : null,
            'description' => $this->description,
            'address'     => $this->address,
            'email'       => $this->email,
            'phone'       => $this->phone,
            'youtube'     => $this->youtube,
            'facebook'    => $this->facebook,
            'twitter'     => $this->twitter,
            'instagram'   => $this->instagram,
            'linkedln'    => $this->linkedln,
            'created_at'  => $this->created_at?->toDateTimeString(),
            'updated_at'  => $this->updated_at?->toDateTimeString(),
        ];
    }
}
