<?php

namespace App\Observers;

use App\Models\News;
use Illuminate\Support\Str;

class NewsObserver
{
    public function creating(News $news)
    {
        if (empty($news->slug)) {
            $news->slug = Str::slug($news->title);
        }
    }

    public function updating(News $news)
    {
        if ($news->isDirty('title')) {
            $news->slug = Str::slug($news->title);
        }
    }
}
