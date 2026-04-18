<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Section extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'name',
        'slug',
        'title',
        'description',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function scopeBySlug($query, string $slug)
    {
        return $query->where('slug', $slug);
    }

    public function banners()
    {
        return $this->hasMany(Banner::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function highlights()
    {
        return $this->hasMany(Highlight::class);
    }

    public function faqs()
    {
        return $this->hasMany(Faq::class);
    }

    public function testimonials()
    {
        return $this->hasMany(Testimonial::class, 'section_id');
    }

    public function promotions()
    {
        return $this->hasMany(Promotion::class, 'section_id');
    }

    public function footers()
    {
        return $this->hasMany(Footer::class, 'section_id');
    }

    public function abouts()
    {
        return $this->hasMany(About::class, 'section_id');
    }
}
