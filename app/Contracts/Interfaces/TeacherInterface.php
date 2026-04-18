<?php

namespace App\Contracts\Interfaces;

interface TeacherInterface 
{
    public function getTeacher(int $perPage = 10, array $filters = []);
}