<?php

namespace App\Contracts\Interfaces;

use App\Contracts\Interfaces\Assignment\ExportMarkInterface;
use App\Contracts\Interfaces\Assignment\GetByClassroomInterface;
use App\Contracts\Interfaces\Assignment\GetByLessonInterface;
use App\Contracts\Interfaces\Eloquent\DeleteInterface;
use App\Contracts\Interfaces\Eloquent\ShowInterface;
use App\Contracts\Interfaces\Eloquent\StoreInterface;
use App\Contracts\Interfaces\Eloquent\UpdateInterface;
use App\Contracts\Interfaces\Assignment\UpdateStatusInterface;

interface AssignmentInterface extends GetByLessonInterface, StoreInterface, ShowInterface, UpdateInterface, DeleteInterface, ExportMarkInterface, UpdateStatusInterface
{
    public function customQuery(array $ids): mixed;
    public function getById(string $id);
    public function getStudentAssignments(string $lessonId, array $filters = []);
    public function getPrivateAssignments(string $lessonId, array $filters = []);
    public function deadlineInDays(int $days);
}
