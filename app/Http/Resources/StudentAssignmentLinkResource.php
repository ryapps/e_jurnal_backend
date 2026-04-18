<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;


class StudentAssignmentLinkResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'          => $this->id,
            'link'        => $this->link,
            'image'       => $this->preview_image,
            'title'       => $this->preview_title,
            'description' => $this->preview_description,
        ];
    }
}
