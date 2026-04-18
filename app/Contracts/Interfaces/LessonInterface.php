<?php

namespace App\Contracts\Interfaces;

use App\Contracts\Interfaces\Eloquent\DeleteInterface;
use App\Contracts\Interfaces\Eloquent\ShowInterface;
use App\Contracts\Interfaces\Eloquent\StoreInterface;
use App\Contracts\Interfaces\Eloquent\UpdateInterface;
use App\Contracts\Interfaces\Lesson\GetLessonByClassroomInterface;
use App\Contracts\Interfaces\Lesson\GetLessonByUserInterface;
use App\Contracts\Interfaces\Lesson\GetLessonByStudentProfileId;

interface LessonInterface extends GetLessonByClassroomInterface, GetLessonByUserInterface, GetLessonByStudentProfileId, StoreInterface, UpdateInterface, DeleteInterface, ShowInterface
{
    public function getLessonByCode(mixed $code): mixed;
    public function getStudentAssignments(string $lessonId);
    public function getPrivateAssignments(string $lessonId);
     public function getAssignmentByIdLesson($id);
}
