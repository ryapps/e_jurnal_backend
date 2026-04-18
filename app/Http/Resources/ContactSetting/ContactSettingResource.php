<?php

namespace App\Http\Resources\ContactSetting;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContactSettingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'email'             => $this->email ?? null,
            'phone_number'      => $this->phone_number ?? null,
            'office_address'    => $this->office_address ?? null,
            'google_maps_link'  => $this->google_maps_link ?? null,
            'created_at'        => $this->created_at?->toDateTimeString(),
            'updated_at'        => $this->updated_at?->toDateTimeString(),
        ];
    }
}
