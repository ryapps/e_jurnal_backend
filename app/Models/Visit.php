<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasFormattedTimestamps;

class Visit extends Model
{
    use HasFactory, HasUuids, HasFormattedTimestamps;

    protected $keyType   = 'string';
    public $incrementing = false;

    protected $fillable = [
        'ip_address',
        'user_agent',
        'url',
    ];
}
