<?php

namespace App\Models;

use App\Enums\TypeEnum;
use App\Traits\HasFormattedTimestamps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Assignment extends Model
{
    use HasFactory, HasUuids, HasFormattedTimestamps, SoftDeletes;

    public $incrementing = false;
    protected $keyType = 'string';
    protected $primaryKey = 'id';

    protected $casts = [
        'due_date' => 'datetime',
    ];

    protected $fillable = [
        'lesson_id',
        'name',
        'description',
        'due_date',
        'is_completed',
        'grade',
        'type',
    ];

    /**
     * Get the lesson that owns the assignment.
     */
    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class, 'lesson_id');
    }

    /**
     * Get the lesson that owns the assignment.
     */
    // public function lessonStudent(): BelongsTo
    // {
    //     return $this->belongsTo(LessonStudent::class, 'lesson_id');
    // }

    // public function lessons(): HasManyThrough
    // {
    //     return $this->hasManyThrough(Lesson::class, Classroom::class, 'profile_id', 'classroom_id', 'id', 'id');
    // }

    /**
     * Get the marks for the assignment.
     */
    public function marks(): HasMany
    {
        return $this->hasMany(Mark::class, 'assignment_id');
    }

    // relasi dengan student assignment
    public function studentAssignments(): HasMany
    {
        return $this->hasMany(StudentAssignment::class, 'assignment_id');
    }
}
