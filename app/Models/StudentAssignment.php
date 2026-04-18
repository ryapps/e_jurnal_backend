<?php

namespace App\Models;

use App\Traits\HasFormattedTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class StudentAssignment extends Model
{
    use HasFactory, HasUuids, HasFormattedTimestamps;
    public $incrementing = false;
    public $keyType = 'string';
    protected $fillable = [
        'profile_id',
        'assignment_id',
        'status',
        'mark',
    ];

    // relasi dengan attachment
    public function attachments()
    {
        return $this->hasMany(StudentAssignmentAttachment::class, 'student_assignment_id');
    }

    // relasi dengan profile siswa
    public function studentProfile()
    {
        return $this->belongsTo(Profile::class, 'profile_id');
    }

    // relasi dengan assignment
    public function assignment()
    {
        return $this->belongsTo(Assignment::class, 'assignment_id');
    }

    public function links()
    {
        return $this->hasMany(StudentAssignmentLink::class, 'student_assignment_id');
    }
}
