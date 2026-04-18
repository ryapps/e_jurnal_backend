<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasFormattedTimestamps;

class TeamPhoto extends Model
{
    use HasFactory, HasUuids, HasFormattedTimestamps, SoftDeletes;

    public $incrementing = false;
    protected $keyType = 'string';
    
    protected $fillable = [
        'team_id',
        'photo',
        'position',
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}
