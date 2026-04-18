<?php

namespace App\Models;

use App\Traits\HasFormattedTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory, HasFormattedTimestamps;

    protected $fillable = [
        'profile_id',
        'journal_id',
        'status',
    ];

    /**
     * Get the profile that owns the attendance.
     */
    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }

    /**
     * Get the journal that owns the attendance.
     */
    public function journal()
    {
        return $this->belongsTo(Journal::class);
    }
}
