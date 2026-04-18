<?php

namespace App\Observers;

use App\Models\Highlight;
use Illuminate\Support\Str;

class HighlightObserver
{
    public function creating(Highlight $highlight)
    {
        if (empty($highlight->slug)) {
            if (!empty($highlight->title)) {
                $highlight->slug = Str::slug($highlight->title);
            } else {
                $highlight->slug = null;
            }
        }
    }

    public function updating(Highlight $highlight)
    {
        if ($highlight->isDirty('title')) {
            $highlight->slug = Str::slug($highlight->title);
        }
    }
}
