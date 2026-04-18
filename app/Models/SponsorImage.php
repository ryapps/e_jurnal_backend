<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasFormattedTimestamps;

class SponsorImage extends Model
{
    use HasFactory, HasUuids, HasFormattedTimestamps, SoftDeletes;

    public $incrementing = false;
    protected $keyType = 'string';
    
    protected $fillable = [
        'sponsor_id',
        'image',
    ];

    public function sponsor()
    {
        return $this->belongsTo(Sponsor::class);
    }
}
