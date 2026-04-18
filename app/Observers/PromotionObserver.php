<?php

namespace App\Observers;

use App\Models\Promotion;
use Illuminate\Support\Str;

class PromotionObserver
{

    public function creating(Promotion $promotion)
    {
        if (empty($promotion->slug)) {
            $promotion->slug = Str::slug($promotion->title);
        }
    }

    public function updating(Promotion $promotion)
    {
        if ($promotion->isDirty('title')) {
            $promotion->slug = Str::slug($promotion->title);
        }
    }
}
