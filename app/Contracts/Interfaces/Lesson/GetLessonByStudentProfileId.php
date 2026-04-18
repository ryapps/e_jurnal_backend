<?php

namespace App\Contracts\Interfaces\Lesson;

interface GetLessonByStudentProfileId
{
    public function getLessonByStudentProfileId(mixed $profileId): mixed;
}
