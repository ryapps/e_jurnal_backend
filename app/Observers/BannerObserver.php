<?php

namespace App\Observers;

use App\Models\Banner;
use Illuminate\Support\Str;

class BannerObserver
{
    public function creating(Banner $banner)
    {
        $banner->slug = $this->generateUniqueSlug($banner->title);
    }

    public function updating(Banner $banner)
    {
        if ($banner->isDirty('title')) {
            $banner->slug = $this->generateUniqueSlug(
                $banner->title,
                $banner->id
            );
        }
    }

    private function generateUniqueSlug(string $title, ?string $ignoreId = null): string
    {
        $slug         = Str::slug($title);
        $originalSlug = $slug;
        $counter      = 1;

        while (
            Banner::withTrashed()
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
