<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StatisticAttendanceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'classroom_id' => $this->classroom_id,
            'month'        => $this->month,
            'year'         => $this->year,
            'stats'        => [
                'present' => $this->present,
                'permit'  => $this->permit,
                'sick'    => $this->sick,
                'alpha'   => $this->alpha,
            ],
        ];
    }
}
