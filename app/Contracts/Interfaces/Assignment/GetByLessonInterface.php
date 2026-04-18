<?php

namespace App\Contracts\Interfaces\Assignment;

interface GetByLessonInterface
{
    public function get(mixed $lessonId): mixed;

    public function getByUserId(mixed $profileId): mixed;

    public function getByLessonIds(array $id): mixed;
}
