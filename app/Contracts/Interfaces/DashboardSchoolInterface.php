<?php

namespace App\Contracts\Interfaces;

interface DashboardSchoolInterface
{
    public function getSummary(): array;
    public function getStudentsPerLesson();
    public function getTeacherCountsByYear(int $start = 2019): array;
    public function getTransactionCountsByYear(int $start = 2020): array;
    public function getLatestTeachers(int $limit = 5);
}
