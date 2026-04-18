<?php

namespace App\Rules;

use App\Models\Lesson;
use App\Models\LessonStudent;
use Illuminate\Contracts\Validation\Rule;

class LessonExistsInEitherTable implements Rule
{
    public function passes($attribute, $value)
    {
        // Check if lesson_id exists in either 'lessons' or 'lesson_students'
        $existsInLessons = Lesson::where('id', $value)->exists();
        $existsInLessonStudents = LessonStudent::where('id', $value)->exists();

        return $existsInLessons || $existsInLessonStudents;
    }

    public function message()
    {
        return 'Materi tidak ditemukan';
        // return 'The selected lesson ID must exist in either lessons or lesson_students table.';
    }
}
