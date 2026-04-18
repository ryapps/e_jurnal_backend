<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Feature extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'application_id',
        'name',
        'slug',
        'description',
        'feature_image',
        'icon_image',
        'color_gradient_start',
        'color_gradient_end',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function scopeBySlug($query, string $slug)
    {
        return $query->where('slug', $slug);
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
