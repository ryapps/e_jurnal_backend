<?php

namespace App\Models;

use App\Traits\HasFormattedTimestamps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Lesson extends Model
{
    use HasFactory, HasUuids, HasFormattedTimestamps;

    public $incrementing = false;
    protected $keyType = 'string';
    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'code',
        'limit',
        'classroom_id',
        'background_id',
    ];

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }


    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class, 'lesson_id', 'id');
    }

    public function lessonStudents(): HasMany
    {
        return $this->hasMany(LessonStudent::class, 'lesson_id', 'id');
    }

        public function students(): mixed
    {
        return $this->hasMany(LessonStudent::class, 'lesson_id');
    }
    public function background(): BelongsTo
    {
        return $this->belongsTo(Background::class);
    }
}
