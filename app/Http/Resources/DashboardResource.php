<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DashboardResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        return [
            'total_lessons' => $this->lessons_count ?? 0,
            'total_assignments' => $this->assignments_count ?? 0,
            'total_reminders' => $this->reminders_count ?? 0,
            'total_notes' => $this->notes_count ?? 0,
        ];
    }
}
