<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DashboardTeacherResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        return [
            'total_class' => $this->classrooms_count ?? $this->classrooms->count(),
            'total_assignments' => $this->assignments_count ?? $this->assignments->count(),
            'total_reminders' => $this->reminders_count ?? $this->reminders->count(),
            'total_notes' => $this->notes_count ?? $this->notes->count(),
        ];
    }
}
