<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class Mark extends Model
{
    use HasFactory;

    protected $fillable = [
        'assignment_id',
        'lesson_student_id',
        'score',
    ];

    /**
     * Get the assignment that owns the mark.
     */
    public function LessonStudent(): BelongsTo
    {
        return $this->belongsTo(LessonStudent::class, 'lesson_student_id');
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }
    // relasi dengan profile siswa melalui classroomStudent
    public function studentProfile() {
        return $this->belongsTo(Profile::class, 'profile_id', 'id');
    }
}
