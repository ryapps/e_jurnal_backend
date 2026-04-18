<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DashboardSchoolResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'summary' => $this['summary'],
            'charts' => [
                'students'     => $this['chart_students'],
                'teachers'     => $this['chart_teachers'],
                'transactions' => $this['chart_transactions'],
            ],
            'latest_teachers' => $this['latest_teachers'],
        ];
    }
}
