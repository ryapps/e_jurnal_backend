<?php
namespace App\Contracts\Interfaces;

use App\Contracts\Interfaces\Eloquent\DeleteInterface;
use App\Contracts\Interfaces\Eloquent\ShowInterface;
use App\Contracts\Interfaces\Eloquent\StoreInterface;
use App\Contracts\Interfaces\Eloquent\UpdateInterface;
use App\Contracts\Interfaces\Lesson\GetLessonStudentByUserInterface;

interface LessonStudentInterface extends GetLessonStudentByUserInterface, StoreInterface, UpdateInterface, DeleteInterface, ShowInterface
{
    public function getStudentsByLesson($lessonId);
    public function LessonStudentDetail($lessonStudentId);
}
