<?php
namespace App\Contracts\Interfaces;

use App\Contracts\Interfaces\Eloquent\DeleteInterface;
use App\Contracts\Interfaces\Eloquent\ShowInterface;
use App\Contracts\Interfaces\Eloquent\StoreInterface;
use App\Contracts\Interfaces\Eloquent\UpdateInterface;

interface StudentAssignmentInterface extends ShowInterface, StoreInterface, UpdateInterface, DeleteInterface
{
    public function createLink(array $data , string $studentAssignmentId);
    public function showWithLinks($id);
    public function getAssignment($assignmentId);
    public function Assignment();
    public function getStudentsWithFcmToken(string $assignmentId);
}
