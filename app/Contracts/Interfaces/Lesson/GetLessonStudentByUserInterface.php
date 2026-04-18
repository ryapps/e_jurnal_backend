<?php

namespace App\Contracts\Interfaces\Lesson;

interface GetLessonStudentByUserInterface
{
    public function getLessonStudentByUser(mixed $profileId): mixed;
}
