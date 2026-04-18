<?php

namespace App\Contracts\Interfaces\Classrooms;

interface GetClassromByCodeInterface
{
    /**
     * Get a specific classroom
     */
    public function getClassroomByCode(mixed $code): mixed;
}