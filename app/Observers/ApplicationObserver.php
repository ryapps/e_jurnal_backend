<?php

namespace App\Observers;

use App\Models\Application;
use Illuminate\Support\Str;

class ApplicationObserver
{
    public function creating(Application $application)
    {
        $application->slug = $this->generateUniqueSlug($application->name);
    }

    public function updating(Application $application)
    {
        if ($application->isDirty('name')) {
            $application->slug = $this->generateUniqueSlug(
                $application->name,
                $application->id
            );
        }
    }

    private function generateUniqueSlug(string $name, ?string $ignoreId = null): string
    {
        $slug         = Str::slug($name);
        $originalSlug = $slug;
        $counter      = 1;

        while (
            Application::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
