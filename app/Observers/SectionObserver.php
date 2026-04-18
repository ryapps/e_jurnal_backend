<?php

namespace App\Observers;

use App\Models\Section;
use Illuminate\Support\Str;

class SectionObserver
{
    public function creating(Section $section)
    {
        $section->slug = $this->generateUniqueSlug($section->name);
    }

    public function updating(Section $section)
    {
        if ($section->isDirty('name')) {
            $section->slug = $this->generateUniqueSlug(
                $section->name,
                $section->id
            );
        }
    }

    private function generateUniqueSlug(string $name, ?string $ignoreId = null): string
    {
        $slug         = Str::slug($name);
        $originalSlug = $slug;
        $counter      = 1;

        while (
            Section::withTrashed()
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
