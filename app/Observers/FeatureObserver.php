<?php

namespace App\Observers;

use App\Models\Feature;
use Illuminate\Support\Str;

class FeatureObserver
{
    public function creating(Feature $feature)
    {
        if (empty($feature->slug)) {
            $feature->slug = Str::slug($feature->name);
        }
    }

    public function updating(Feature $feature)
    {
        if ($feature->isDirty('name')) {
            $feature->slug = Str::slug($feature->name);
        }
    }
}
