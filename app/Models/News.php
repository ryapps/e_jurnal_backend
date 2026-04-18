<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class News extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';
    protected $table = 'news';

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'thumbnail',
        'hashtags',
        'content',
        'is_published',
        'views',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'views'        => 'integer',
        'hashtags'     => 'array',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeBySlug($query, string $slug)
    {
        return $query->where('slug', $slug);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

}
