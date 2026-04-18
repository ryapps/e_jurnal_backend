<?php

namespace App\Observers;

use App\Models\Benefit;
use Illuminate\Support\Str;

class BenefitObserver
{

    public function creating(Benefit $benefit)
    {
        if (empty($benefit->slug)) {
            if (!empty($benefit->title)) {
                $benefit->slug = Str::slug($benefit->title);
            } else {
                $benefit->slug = null;
            }
        }
    }

    public function updating(Benefit $benefit)
    {
        if ($benefit->isDirty('title')) {
            $benefit->slug = Str::slug($benefit->title);
        }
    }
}
