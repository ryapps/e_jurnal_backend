<?php

namespace App\Models;

use App\Traits\HasFormattedTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Team extends Model
{
    use HasFactory, SoftDeletes, HasUuids, HasFormattedTimestamps;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'section_id',
        'title',
        'description',
        'photo',
        'position',
    ];

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function teamPhotos()
    {
        return $this->hasMany(TeamPhoto::class);
    }
}
